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
 * Flattening of buses and integrated circuits (mirror of amd/src/engine/flatten.js, docs/SEMANTICS.md section 9).
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * Turns a circuit with buses and integrated circuits into a plain gate-level circuit.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class flatten {
    /** @var string[] Node types that make a circuit hierarchical. */
    public const HIERARCHY_TYPES = ['BUS_INPUT', 'BUS_OUTPUT', 'SPLITTER', 'MERGER', 'SUBCIRCUIT', 'ALU', 'RAM', 'ROM'];
    /** @var string[] Node types that are replaced by a definition. */
    public const INSTANCES = ['SUBCIRCUIT', 'ALU', 'RAM', 'ROM'];
    /** @var int Limit of nodes after flattening. */
    public const MAX_FLAT_NODES = 2000;
    /** @var int Deepest nesting of integrated circuits. */
    public const MAX_DEPTH = 8;
    /** @var string[] Port types, not copied into the flat circuit inside an instance. */
    public const PORTS = ['INPUT', 'CLOCK', 'OUTPUT', 'BUS_INPUT', 'BUS_OUTPUT'];

    /**
     * True when the circuit uses buses or integrated circuits.
     *
     * @param array $circuit circuit
     * @return bool
     */
    public static function is_hierarchical(array $circuit): bool {
        foreach ($circuit['nodes'] as $node) {
            if (in_array($node['type'], self::HIERARCHY_TYPES, true)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Pins that an integrated circuit made from a definition has.
     *
     * @param array $def circuit used as a definition
     * @return array ['inputs' => string[], 'outputs' => string[], 'widths' => array]
     */
    public static function ic_pins(array $def): array {
        $result = ['inputs' => [], 'outputs' => [], 'widths' => []];
        foreach ($def['nodes'] as $node) {
            if (in_array($node['type'], ['INPUT', 'CLOCK', 'BUS_INPUT'], true)) {
                $result['inputs'][] = $node['id'];
            } else if (in_array($node['type'], ['OUTPUT', 'BUS_OUTPUT'], true)) {
                $result['outputs'][] = $node['id'];
            } else {
                continue;
            }
            $result['widths'][$node['id']] = strpos($node['type'], 'BUS') === 0 ? circuit::bus_width($node) : 1;
        }
        return $result;
    }

    /**
     * Flat gate-level circuit equal to a circuit with buses and integrated circuits.
     *
     * @param array $circuit validated circuit
     * @return array ['circuit' => array, 'businputs' => int[], 'toobig' => bool]
     */
    public static function run(array $circuit): array {
        if (!self::is_hierarchical($circuit)) {
            return ['circuit' => $circuit, 'businputs' => [], 'toobig' => false];
        }
        $ctx = new flatten_state();
        $ctx->ics = $circuit['ics'] ?? [];
        $top = new flatten_scope($circuit, '', null, 0, $ctx);
        $top->emit();
        $flat = ['schema' => $circuit['schema'], 'nodes' => $ctx->nodes, 'wires' => $ctx->wires];
        return ['circuit' => $flat, 'businputs' => $ctx->businputs, 'toobig' => $ctx->toobig];
    }
}
