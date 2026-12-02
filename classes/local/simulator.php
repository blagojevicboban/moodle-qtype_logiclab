<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Jacobi delta simulator of the LogicLab verifier (mirror of amd/src/engine/simulator.js, see docs/SEMANTICS.md).
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * Simulator over a validated circuit. Values are 0, 1 and circuit::X (2); net 0 is constant 0, net 1 constant X.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class simulator {
    /** @var int Net holding the constant 0 (unconnected optional pins). */
    private const NET_ZERO = 0;
    /** @var int Net holding the constant X (unconnected required pins). */
    private const NET_X = 1;

    /** @var array[] Compiled nodes. */
    private array $nodes = [];
    /** @var int[] Node index by id. */
    private array $byid = [];
    /** @var int Number of nets. */
    private int $netcount;
    /** @var int Delta limit of one settle. */
    private int $limit;
    /** @var int[] Current values by net. */
    private array $vals = [];
    /** @var int[] lastClk by node index. */
    private array $last = [];
    /** @var int[] Widths of the bus inputs by id. */
    private array $businputs = [];

    /**
     * Compile a validated circuit.
     *
     * @param array $circuit circuit that passed circuit::validate()
     */
    public function __construct(array $drawn) {
        $flat = flatten::run($drawn);
        $circuit = $flat['circuit'];
        $this->businputs = $flat['businputs'];
        $nets = 2;
        $outnet = [];
        foreach ($circuit['nodes'] as $node) {
            $pins = circuit::pins_of($node);
            $rec = [
                'id' => $node['id'],
                'type' => $node['type'],
                'init' => $node['props']['init'] ?? null,
                'outs' => [],
                'ins' => [],
                'pinnames' => [],
                'pins' => $pins,
                'value' => empty($node['props']['value']) ? 0 : 1,
            ];
            foreach ($pins ? $pins['outputs'] : [] as $pin) {
                $rec['outs'][] = $nets;
                $outnet[$node['id'] . ':' . $pin] = $nets++;
            }
            $this->byid[$node['id']] = count($this->nodes);
            $this->nodes[] = $rec;
        }
        $source = [];
        foreach ($circuit['wires'] as $wire) {
            $source[$wire['to']] = $outnet[$wire['from']];
        }
        foreach ($this->nodes as &$rec) {
            foreach ($rec['pins'] ? $rec['pins']['inputs'] : [] as $pin) {
                $key = $rec['id'] . ':' . $pin;
                $rec['pinnames'][] = $pin;
                if (isset($source[$key])) {
                    $rec['ins'][] = $source[$key];
                } else {
                    $rec['ins'][] = in_array($pin, circuit::OPTIONAL_PINS, true) ? self::NET_ZERO : self::NET_X;
                }
            }
        }
        unset($rec);
        $this->netcount = $nets;
        $this->limit = max(100, count($this->nodes) + 2);
        $this->power_up();
    }

    /**
     * Back to the power-up state and settle.
     */
    public function power_up(): void {
        $this->vals = array_fill(0, $this->netcount, circuit::X);
        $this->vals[self::NET_ZERO] = 0;
        $this->last = array_fill(0, count($this->nodes), circuit::X);
        foreach ($this->nodes as $rec) {
            if ($rec['type'] === 'INPUT' || $rec['type'] === 'CLOCK') {
                $this->vals[$rec['outs'][0]] = $rec['value'];
            } else if ($rec['type'] === 'CONST_0') {
                $this->vals[$rec['outs'][0]] = 0;
            } else if ($rec['type'] === 'CONST_1') {
                $this->vals[$rec['outs'][0]] = 1;
            } else if (in_array($rec['type'], circuit::SEQUENTIAL, true)) {
                $q = ($rec['init'] === 0 || $rec['init'] === 1) ? $rec['init'] : circuit::X;
                $this->vals[$rec['outs'][0]] = $q;
                $this->vals[$rec['outs'][1]] = self::not($q);
            }
        }
        $this->settle();
    }

    /**
     * Set an INPUT node; the circuit is not settled until settle() is called.
     *
     * @param string $id node id
     * @param int $value 0 or 1
     */
    public function set_input(string $id, int $value): void {
        if (isset($this->businputs[$id])) {
            for ($i = 0; $i < $this->businputs[$id]; $i++) {
                $this->set_input($id . '[' . $i . ']', intdiv($value, 2 ** $i) % 2);
            }
            return;
        }
        $index = $this->byid[$id];
        $this->nodes[$index]['value'] = $value ? 1 : 0;
        $this->vals[$this->nodes[$index]['outs'][0]] = $this->nodes[$index]['value'];
    }

    /**
     * Value seen by an OUTPUT node.
     *
     * @param string $id node id
     * @return int|string 0, 1 or 'X'
     */
    public function output(string $id) {
        $v = $this->vals[$this->nodes[$this->byid[$id]]['ins'][0]];
        if ($v === circuit::X) {
            return 'X';
        }
        return $v === circuit::Z ? 'Z' : $v;
    }

    /**
     * What a gate or flip-flop sees: high impedance reads as unknown.
     *
     * @param int $v 0, 1, X or Z
     * @return int
     */
    private static function seen(int $v): int {
        return $v === circuit::Z ? circuit::X : $v;
    }

    /**
     * Value of a tri-state buffer.
     *
     * @param int $din data value
     * @param int $en enable value
     * @return int
     */
    private static function tristate(int $din, int $en): int {
        if ($en === 0) {
            return circuit::Z;
        }
        return $en === 1 ? self::seen($din) : circuit::X;
    }

    /**
     * Value of a junction: Z drivers are ignored, none gives Z, unknown or different drivers give X.
     *
     * @param int[] $ins driver values
     * @return int
     */
    private static function resolve(array $ins): int {
        $out = circuit::Z;
        foreach ($ins as $v) {
            if ($v === circuit::Z) {
                continue;
            }
            if ($v === circuit::X || ($out !== circuit::Z && $out !== $v)) {
                return circuit::X;
            }
            $out = $v;
        }
        return $out;
    }

    /**
     * Logical NOT of an internal value.
     *
     * @param int $v 0, 1 or X
     * @return int
     */
    private static function not(int $v): int {
        return $v === circuit::X ? circuit::X : 1 - $v;
    }

    /**
     * Three-valued gate function.
     *
     * @param string $type gate type
     * @param int[] $ins input values
     * @return int
     */
    private static function gate(string $type, array $ins): int {
        $x = circuit::X;
        if ($type === 'AND' || $type === 'NAND') {
            $out = in_array(0, $ins, true) ? 0 : (in_array($x, $ins, true) ? $x : 1);
        } else if ($type === 'OR' || $type === 'NOR') {
            $out = in_array(1, $ins, true) ? 1 : (in_array($x, $ins, true) ? $x : 0);
        } else {
            $out = in_array($x, $ins, true) ? $x : (array_sum($ins) % 2);
        }
        return ($type === 'NAND' || $type === 'NOR' || $type === 'XNOR') ? self::not($out) : $out;
    }

    /**
     * Next Q of a flip-flop or latch.
     *
     * @param string $type element type
     * @param array $pins pin values by name
     * @param int $qprev previous Q
     * @param bool $edge true on a rising clock edge
     * @return int
     */
    private static function next_q(string $type, array $pins, int $qprev, bool $edge): int {
        $x = circuit::X;
        if ($type === 'SR_LATCH') {
            $s = $pins['S'];
            $r = $pins['R'];
            if ($s === $x || $r === $x || ($s === 1 && $r === 1)) {
                return $x;
            }
            return $s === 1 ? 1 : ($r === 1 ? 0 : $qprev);
        }
        $set = $pins['SET'];
        $reset = $pins['RESET'];
        if ($set === $x || $reset === $x || ($set === 1 && $reset === 1)) {
            return $x;
        }
        if ($set === 1) {
            return 1;
        }
        if ($reset === 1) {
            return 0;
        }
        if (!$edge) {
            return $qprev;
        }
        if ($type === 'D_FF') {
            return $pins['D'];
        }
        if ($type === 'T_FF') {
            return $pins['T'] === 1 ? self::not($qprev) : ($pins['T'] === 0 ? $qprev : $x);
        }
        $j = $pins['J'];
        $k = $pins['K'];
        if ($j === $x || $k === $x) {
            return $x;
        }
        if ($j === 1 && $k === 1) {
            return self::not($qprev);
        }
        return $j === 1 ? 1 : ($k === 1 ? 0 : $qprev);
    }

    /**
     * Compute one delta from prev values.
     *
     * @param int[] $prev previous values
     * @param int[] $lastprev previous lastClk
     * @return array [next values, next lastClk]
     */
    private function delta(array $prev, array $lastprev): array {
        $next = $prev;
        $lastnext = $lastprev;
        foreach ($this->nodes as $i => $rec) {
            $type = $rec['type'];
            if (in_array($type, circuit::GATES, true)) {
                $ins = [];
                foreach ($rec['ins'] as $net) {
                    $ins[] = self::seen($prev[$net]);
                }
                $next[$rec['outs'][0]] = self::gate($type, $ins);
            } else if ($type === 'TRISTATE') {
                $next[$rec['outs'][0]] = self::tristate($prev[$rec['ins'][0]], self::seen($prev[$rec['ins'][1]]));
            } else if ($type === 'JUNCTION') {
                $drivers = [];
                foreach ($rec['ins'] as $net) {
                    $drivers[] = $prev[$net];
                }
                $next[$rec['outs'][0]] = self::resolve($drivers);
            } else if (in_array($type, circuit::UNARY, true)) {
                $v = self::seen($prev[$rec['ins'][0]]);
                $next[$rec['outs'][0]] = $type === 'NOT' ? self::not($v) : $v;
            } else if (in_array($type, circuit::SEQUENTIAL, true)) {
                $pins = [];
                foreach ($rec['pinnames'] as $k => $name) {
                    $pins[$name] = self::seen($prev[$rec['ins'][$k]]);
                }
                $edge = false;
                if ($type !== 'SR_LATCH') {
                    $edge = $lastprev[$i] === 0 && $pins['CLK'] === 1;
                    $lastnext[$i] = $pins['CLK'];
                }
                $q = self::next_q($type, $pins, $prev[$rec['outs'][0]], $edge);
                $next[$rec['outs'][0]] = $q;
                $next[$rec['outs'][1]] = self::not($q);
            }
        }
        return [$next, $lastnext];
    }

    /**
     * Run deltas until a fixed point or the delta limit.
     *
     * @return bool true when the circuit oscillates
     */
    public function settle(): bool {
        $prev = $this->vals;
        $lastprev = $this->last;
        for ($k = 1; $k <= $this->limit; $k++) {
            [$next, $lastnext] = $this->delta($prev, $lastprev);
            if ($next === $prev && $lastnext === $lastprev) {
                $this->vals = $prev;
                $this->last = $lastprev;
                return false;
            }
            if ($k === $this->limit) {
                foreach ($next as $n => $v) {
                    if ($v !== $prev[$n]) {
                        $next[$n] = circuit::X;
                    }
                }
                $this->vals = $next;
                $this->last = $lastnext;
                return true;
            }
            $prev = $next;
            $lastprev = $lastnext;
        }
        return false;
    }
}
