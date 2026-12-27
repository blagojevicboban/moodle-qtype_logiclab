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
 * Circuit model of the LogicLab verifier: catalogue, validation and structural measures.
 *
 * Mirrors amd/src/engine/gates.js and circuit.js of filter_logiclab; the normative text is docs/SEMANTICS.md
 * of that plugin and both implementations are tested against the same golden corpus.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * Catalogue of components, validation and structural analysis of a circuit.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class circuit {
    /** @var int Internal value of the unknown state. */
    public const X = 2;
    /** @var int Internal value of high impedance; only OUTPUT, TRISTATE and JUNCTION see it, others read X. */
    public const Z = 3;
    /** @var string Schema identifier. */
    public const SCHEMA = 'logiclab-v1';
    /** @var int Maximum number of nodes. */
    public const MAX_NODES = 500;
    /** @var int Maximum number of wires. */
    public const MAX_WIRES = 1000;
    /** @var int Maximum size of the circuit JSON in bytes (256 KB). */
    public const MAX_BYTES = 262144;
    /** @var int Maximum number of test vectors. */
    public const MAX_VECTORS = 256;
    /** @var int Maximum number of steps of a run. */
    public const MAX_STEPS = 10000;

    /** @var string[] Combinational gates with a configurable number of inputs. */
    public const GATES = ['AND', 'OR', 'NAND', 'NOR', 'XOR', 'XNOR'];
    /** @var string[] One-input gates. */
    public const UNARY = ['NOT', 'BUFFER'];
    /** @var string[] Sequential elements. */
    public const SEQUENTIAL = ['D_FF', 'T_FF', 'JK_FF', 'SR_LATCH'];
    /** @var string[] Node types that are not counted as gates. */
    public const NON_GATES = ['INPUT', 'CLOCK', 'OUTPUT', 'SEVEN_SEG', 'CONST_0', 'CONST_1', 'PROBE', 'TUNNEL', 'NOTE', 'JUNCTION',
        'BUS_INPUT', 'BUS_OUTPUT', 'SPLITTER', 'MERGER', 'SUBCIRCUIT', 'ALU', 'RAM', 'ROM'];
    /** @var string[] Input pins that read 0 when unconnected. */
    public const OPTIONAL_PINS = ['SET', 'RESET'];

    /** @var array[] Input pins of the sequential elements. */
    private const SEQ_PINS = [
        'D_FF' => ['D', 'CLK', 'SET', 'RESET'],
        'T_FF' => ['T', 'CLK', 'SET', 'RESET'],
        'JK_FF' => ['J', 'K', 'CLK', 'SET', 'RESET'],
        'SR_LATCH' => ['S', 'R'],
    ];

    /**
     * Number of bits of a bus node (BUS_INPUT, BUS_OUTPUT, SPLITTER, MERGER), 4 when not set.
     *
     * @param array $node circuit node
     * @return int
     */
    public static function bus_width(array $node): int {
        return (int) ($node['props']['width'] ?? 4);
    }

    /**
     * Number of bits carried by a pin: 1 except on the bus side of bus nodes and on integrated circuit pins.
     *
     * @param array $node circuit node
     * @param string $pin pin name
     * @return int
     */
    public static function pin_width(array $node, string $pin): int {
        $type = $node['type'] ?? '';
        if (
            $type === 'BUS_INPUT' || $type === 'BUS_OUTPUT' || ($type === 'SPLITTER' && $pin === 'in')
            || ($type === 'MERGER' && $pin === 'out')
        ) {
            return self::bus_width($node);
        }
        if (in_array($type, macros::TYPES, true)) {
            return (int) (macros::pins($node)['widths'][$pin] ?? 1);
        }
        if ($type === 'SUBCIRCUIT') {
            return (int) ($node['props']['pins']['widths'][$pin] ?? 1);
        }
        return 1;
    }

    /**
     * Pins of a node.
     *
     * @param array $node circuit node
     * @return array|null ['inputs' => string[], 'outputs' => string[]] or null when the type is not simulated
     */
    public static function pins_of(array $node): ?array {
        $type = $node['type'] ?? '';
        if (in_array($type, ['INPUT', 'CLOCK', 'CONST_0', 'CONST_1'], true)) {
            return ['inputs' => [], 'outputs' => ['out']];
        }
        if ($type === 'OUTPUT') {
            return ['inputs' => ['in'], 'outputs' => []];
        }
        if ($type === 'SEVEN_SEG') {
            return ['inputs' => ['a', 'b', 'c', 'd', 'e', 'f', 'g'], 'outputs' => []];
        }
        if (in_array($type, self::GATES, true)) {
            $n = (int) ($node['props']['inputs'] ?? 2);
            $inputs = [];
            for ($i = 0; $i < $n; $i++) {
                $inputs[] = 'in' . $i;
            }
            return ['inputs' => $inputs, 'outputs' => ['out']];
        }
        if (in_array($type, self::UNARY, true)) {
            return ['inputs' => ['in0'], 'outputs' => ['out']];
        }
        if ($type === 'TRISTATE') {
            return ['inputs' => ['in', 'en'], 'outputs' => ['out']];
        }
        if (in_array($type, macros::TYPES, true)) {
            $pins = macros::pins($node);
            return ['inputs' => $pins['inputs'], 'outputs' => $pins['outputs']];
        }
        if ($type === 'BUS_INPUT') {
            return ['inputs' => [], 'outputs' => ['out']];
        }
        if ($type === 'BUS_OUTPUT') {
            return ['inputs' => ['in'], 'outputs' => []];
        }
        if ($type === 'SPLITTER' || $type === 'MERGER') {
            $bits = [];
            for ($i = 0; $i < self::bus_width($node); $i++) {
                $bits[] = 'b' . $i;
            }
            return $type === 'SPLITTER' ? ['inputs' => ['in'], 'outputs' => $bits] : ['inputs' => $bits, 'outputs' => ['out']];
        }
        if ($type === 'SUBCIRCUIT') {
            $pins = $node['props']['pins'] ?? [];
            return ['inputs' => array_values($pins['inputs'] ?? []), 'outputs' => array_values($pins['outputs'] ?? [])];
        }
        if ($type === 'JUNCTION') {
            $n = (int) ($node['props']['inputs'] ?? 2);
            $inputs = [];
            for ($i = 0; $i < $n; $i++) {
                $inputs[] = 'in' . $i;
            }
            return ['inputs' => $inputs, 'outputs' => ['out']];
        }
        if (isset(self::SEQ_PINS[$type])) {
            return ['inputs' => self::SEQ_PINS[$type], 'outputs' => ['Q', 'QN']];
        }
        return null;
    }

    /**
     * Structural validation; returns the first error found.
     *
     * @param mixed $circuit decoded circuit
     * @return string|null error code (schema, unknown_type, duplicate_id, bad_pin, multi_driver, limit, unknown_ic, bad_ic,
     *     bad_width, width, recursion) or null
     */
    public static function validate($circuit): ?string {
        $wellformed = is_array($circuit) && ($circuit['schema'] ?? null) === self::SCHEMA
            && is_array($circuit['nodes'] ?? null) && is_array($circuit['wires'] ?? null);
        if (!$wellformed) {
            return 'schema';
        }
        $ics = is_array($circuit['ics'] ?? null) ? $circuit['ics'] : [];
        $error = self::check_level($circuit, $ics);
        if ($error !== null) {
            return $error;
        }
        foreach ($ics as $def) {
            if (!is_array($def) || !is_array($def['nodes'] ?? null) || !is_array($def['wires'] ?? null)) {
                return 'bad_ic';
            }
            $inner = self::check_level($def, $ics);
            if ($inner !== null) {
                return $inner;
            }
        }
        if (self::has_recursion($ics)) {
            return 'recursion';
        }
        if (flatten::is_hierarchical($circuit) && flatten::run($circuit)['toobig']) {
            return 'limit';
        }
        return null;
    }

    /**
     * True when an integrated circuit definition contains itself, directly or through others.
     *
     * @param array $ics definitions by key
     * @return bool
     */
    private static function has_recursion(array $ics): bool {
        foreach (array_keys($ics) as $start) {
            $seen = [];
            $queue = [$start];
            while ($queue) {
                $key = array_pop($queue);
                foreach ($ics[$key]['nodes'] as $node) {
                    $ref = $node['props']['ic'] ?? null;
                    if ($node['type'] !== 'SUBCIRCUIT' || $ref === null || !isset($ics[$ref])) {
                        continue;
                    }
                    if ((string) $ref === (string) $start) {
                        return true;
                    }
                    if (!isset($seen[$ref])) {
                        $seen[$ref] = true;
                        $queue[] = $ref;
                    }
                }
            }
        }
        return false;
    }

    /**
     * Error of one circuit level: nodes first, then wires.
     *
     * @param array $circuit the top circuit or one definition
     * @param array $ics integrated circuit definitions by key
     * @return string|null error code or null
     */
    private static function check_level(array $circuit, array $ics): ?string {
        if (count($circuit['nodes']) > self::MAX_NODES || count($circuit['wires']) > self::MAX_WIRES) {
            return 'limit';
        }
        $byid = [];
        foreach ($circuit['nodes'] as $node) {
            $type = $node['type'] ?? '';
            if (self::pins_of($node) === null && !in_array($type, self::NON_GATES, true)) {
                return 'unknown_type';
            }
            if (isset($byid[$node['id']])) {
                return 'duplicate_id';
            }
            $byid[$node['id']] = $node;
            $nodeerror = self::check_node($node, $ics);
            if ($nodeerror !== null) {
                return $nodeerror;
            }
        }
        $driven = [];
        $wireids = [];
        foreach ($circuit['wires'] as $wire) {
            if (isset($wireids[$wire['id']])) {
                return 'duplicate_id';
            }
            $wireids[$wire['id']] = true;
            [$fromid, $frompin] = array_pad(explode(':', (string) $wire['from']), 2, '');
            [$toid, $topin] = array_pad(explode(':', (string) $wire['to']), 2, '');
            $frompins = isset($byid[$fromid]) ? self::pins_of($byid[$fromid]) : null;
            $topins = isset($byid[$toid]) ? self::pins_of($byid[$toid]) : null;
            $pinsok = $frompins !== null && $topins !== null && in_array($frompin, $frompins['outputs'], true)
                && in_array($topin, $topins['inputs'], true);
            if (!$pinsok) {
                return 'bad_pin';
            }
            if (isset($driven[$wire['to']])) {
                return 'multi_driver';
            }
            $driven[$wire['to']] = true;
            if (self::pin_width($byid[$fromid], $frompin) !== self::pin_width($byid[$toid], $topin)) {
                return 'width';
            }
        }
        return null;
    }

    /**
     * Width and integrated circuit checks of one node.
     *
     * @param array $node node
     * @param array $ics definitions by key
     * @return string|null error code or null
     */
    private static function check_node(array $node, array $ics): ?string {
        $type = $node['type'] ?? '';
        if (in_array($type, ['BUS_INPUT', 'BUS_OUTPUT', 'SPLITTER', 'MERGER'], true)) {
            if (!isset($node['props']['width'])) {
                return null;
            }
            $w = $node['props']['width'];
            return is_int($w) && $w >= 1 && $w <= 16 ? null : 'bad_width';
        }
        if (in_array($type, macros::TYPES, true)) {
            return macros::error($node);
        }
        if ($type !== 'SUBCIRCUIT') {
            return null;
        }
        $def = $ics[$node['props']['ic'] ?? ''] ?? null;
        if (!is_array($def) || !is_array($def['nodes'] ?? null)) {
            return 'unknown_ic';
        }
        $norm = static function (array $pins): string {
            $widths = $pins['widths'] ?? [];
            ksort($widths);
            return json_encode([array_values($pins['inputs'] ?? []), array_values($pins['outputs'] ?? []), $widths]);
        };
        return $norm(flatten::ic_pins($def)) === $norm($node['props']['pins'] ?? []) ? null : 'bad_ic';
    }

    /**
     * Gate count, depth and floating pins of a valid circuit.
     *
     * @param array $drawn validated circuit
     * @return array ['valid' => true, 'gates' => int, 'depth' => int|null, 'floating' => string[]]
     */
    public static function analyse(array $drawn): array {
        $circuit = flatten::run($drawn)['circuit'];
        $gates = 0;
        $wired = [];
        foreach ($drawn['wires'] as $wire) {
            $wired[$wire['to']] = true;
        }
        $floating = [];
        foreach ($drawn['nodes'] as $node) {
            $pins = self::pins_of($node);
            foreach ($pins ? $pins['inputs'] : [] as $pin) {
                if (!in_array($pin, self::OPTIONAL_PINS, true) && !isset($wired[$node['id'] . ':' . $pin])) {
                    $floating[] = $node['id'] . ':' . $pin;
                }
            }
        }
        $comb = [];
        $types = [];
        foreach ($circuit['nodes'] as $node) {
            if (!in_array($node['type'], self::NON_GATES, true)) {
                $gates++;
            }
            $types[$node['id']] = $node['type'];
            if (
                in_array($node['type'], self::GATES, true) || in_array($node['type'], self::UNARY, true)
                || in_array($node['type'], ['TRISTATE', 'JUNCTION'], true)
            ) {
                $comb[$node['id']] = true;
            }
        }
        sort($floating, SORT_STRING);
        $preds = [];
        foreach ($circuit['wires'] as $wire) {
            $from = explode(':', $wire['from'])[0];
            $to = explode(':', $wire['to'])[0];
            if (isset($comb[$to]) && isset($comb[$from])) {
                $preds[$to][] = $from;
            }
        }
        $memo = [];
        $cyclic = false;
        $stack = [];
        $longest = function (string $id) use (&$longest, &$memo, &$cyclic, &$stack, $preds, $types): int {
            if (isset($memo[$id])) {
                return $memo[$id];
            }
            if (isset($stack[$id])) {
                $cyclic = true;
                return 0;
            }
            $stack[$id] = true;
            $best = 0;
            foreach ($preds[$id] ?? [] as $pred) {
                $best = max($best, $longest($pred));
            }
            unset($stack[$id]);
            $memo[$id] = ($types[$id] === 'JUNCTION' ? 0 : 1) + $best;
            return $memo[$id];
        };
        $depth = 0;
        foreach (array_keys($comb) as $id) {
            $stack = [];
            $depth = max($depth, $longest((string) $id));
        }
        return ['valid' => true, 'gates' => $gates, 'depth' => $cyclic ? null : $depth, 'floating' => $floating];
    }
}
