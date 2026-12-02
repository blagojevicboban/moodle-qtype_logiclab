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
    /** @var int Maximum size of the circuit JSON in bytes. */
    public const MAX_BYTES = 65536;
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
    public const NON_GATES = ['INPUT', 'CLOCK', 'OUTPUT', 'SEVEN_SEG', 'CONST_0', 'CONST_1', 'PROBE', 'TUNNEL', 'NOTE', 'JUNCTION'];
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
     * @return string|null error code (schema, unknown_type, duplicate_id, bad_pin, multi_driver, limit) or null
     */
    public static function validate($circuit): ?string {
        $wellformed = is_array($circuit) && ($circuit['schema'] ?? null) === self::SCHEMA
            && is_array($circuit['nodes'] ?? null) && is_array($circuit['wires'] ?? null);
        if (!$wellformed) {
            return 'schema';
        }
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
        }
        return null;
    }

    /**
     * Gate count, depth and floating pins of a valid circuit.
     *
     * @param array $circuit validated circuit
     * @return array ['valid' => true, 'gates' => int, 'depth' => int|null, 'floating' => string[]]
     */
    public static function analyse(array $circuit): array {
        $gates = 0;
        $wired = [];
        foreach ($circuit['wires'] as $wire) {
            $wired[$wire['to']] = true;
        }
        $floating = [];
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
            $pins = self::pins_of($node);
            foreach ($pins ? $pins['inputs'] : [] as $pin) {
                if (!in_array($pin, self::OPTIONAL_PINS, true) && !isset($wired[$node['id'] . ':' . $pin])) {
                    $floating[] = $node['id'] . ':' . $pin;
                }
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
