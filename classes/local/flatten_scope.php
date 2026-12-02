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
 * One circuit level of the flattening (mirror of the Scope class in amd/src/engine/flatten.js).
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * A circuit level: the top circuit or the definition of one integrated circuit instance.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class flatten_scope {
    /** @var array Circuit of this level. */
    private array $def;
    /** @var string Prefix of the flat ids. */
    private string $prefix;
    /** @var array|null Boundary inputs of an instance (pin name => driving scope and node), null at the top. */
    private ?array $inputs;
    /** @var int Nesting depth. */
    private int $depth;
    /** @var flatten_state Shared state. */
    private flatten_state $ctx;
    /** @var array[] Nodes by id. */
    private array $byid = [];
    /** @var string[] Driving output pin by input pin key. */
    private array $driver = [];
    /** @var array Child scopes by node id (null when impossible). */
    private array $children = [];
    /** @var array Memo of read_out. */
    private array $memo = [];
    /** @var bool[] Keys being computed. */
    private array $busy = [];

    /**
     * Constructor.
     *
     * @param array $def circuit of this level
     * @param string $prefix prefix of the flat ids
     * @param array|null $inputs [pin => [parent scope, node id]] for an instance, null at the top
     * @param int $depth nesting depth
     * @param flatten_state $ctx shared state
     */
    public function __construct(array $def, string $prefix, ?array $inputs, int $depth, flatten_state $ctx) {
        $this->def = $def;
        $this->prefix = $prefix;
        $this->inputs = $inputs;
        $this->depth = $depth;
        $this->ctx = $ctx;
        foreach ($def['nodes'] as $node) {
            $this->byid[$node['id']] = $node;
        }
        foreach ($def['wires'] as $wire) {
            $this->driver[$wire['to']] = $wire['from'];
        }
    }

    /**
     * Instance scope of a SUBCIRCUIT node.
     *
     * @param string $id node id
     * @return flatten_scope|null
     */
    public function child(string $id): ?flatten_scope {
        if (!array_key_exists($id, $this->children)) {
            $node = $this->byid[$id];
            if (in_array($node['type'], macros::TYPES, true)) {
                $def = macros::def($node);
            } else {
                $def = $this->ctx->ics[$node['props']['ic'] ?? ''] ?? null;
            }
            $scope = null;
            if ($def !== null && $this->depth < flatten::MAX_DEPTH) {
                $inputs = [];
                foreach (flatten::ic_pins($def)['inputs'] as $pin) {
                    $inputs[$pin] = [$this, $id];
                }
                $scope = new flatten_scope($def, $this->prefix . $id . '/', $inputs, $this->depth + 1, $this->ctx);
            }
            $this->children[$id] = $scope;
        }
        return $this->children[$id];
    }

    /**
     * Flat output pins that drive an input pin; null for a bit that nothing drives.
     *
     * @param string $id node id
     * @param string $pin input pin name
     * @return array one entry per bit, least significant first
     */
    public function read_in(string $id, string $pin): array {
        $from = $this->driver[$id . ':' . $pin] ?? null;
        if ($from === null) {
            return array_fill(0, circuit::pin_width($this->byid[$id], $pin), null);
        }
        [$fromid, $frompin] = explode(':', $from);
        return $this->read_out($fromid, $frompin);
    }

    /**
     * Flat output pins behind an output pin of this level.
     *
     * @param string $id node id
     * @param string $pin output pin name
     * @return array one entry per bit, least significant first
     */
    public function read_out(string $id, string $pin): array {
        $key = $id . ':' . $pin;
        if (isset($this->memo[$key])) {
            return $this->memo[$key];
        }
        if (isset($this->busy[$key])) {
            return [null];
        }
        $this->busy[$key] = true;
        $result = $this->compute($this->byid[$id], $pin);
        unset($this->busy[$key]);
        $this->memo[$key] = $result;
        return $result;
    }

    /**
     * Compute the flat pins behind an output pin.
     *
     * @param array $node node
     * @param string $pin output pin
     * @return array
     */
    private function compute(array $node, string $pin): array {
        $type = $node['type'];
        if ($type === 'INPUT' || $type === 'CLOCK' || $type === 'BUS_INPUT') {
            $width = $type === 'BUS_INPUT' ? circuit::bus_width($node) : 1;
            if ($this->inputs !== null && isset($this->inputs[$node['id']])) {
                [$parent, $parentid] = $this->inputs[$node['id']];
                $bits = $parent->read_in($parentid, $node['id']);
                $out = [];
                for ($i = 0; $i < $width; $i++) {
                    $out[] = $bits[$i] ?? null;
                }
                return $out;
            }
            if ($type === 'BUS_INPUT') {
                $out = [];
                for ($i = 0; $i < $width; $i++) {
                    $out[] = $this->prefix . $node['id'] . '[' . $i . ']:out';
                }
                return $out;
            }
            return [$this->prefix . $node['id'] . ':out'];
        }
        if ($type === 'SPLITTER') {
            return [$this->read_in($node['id'], 'in')[(int) substr($pin, 1)] ?? null];
        }
        if ($type === 'MERGER') {
            $out = [];
            for ($i = 0; $i < circuit::bus_width($node); $i++) {
                $out[] = $this->read_in($node['id'], 'b' . $i)[0] ?? null;
            }
            return $out;
        }
        if (in_array($type, flatten::INSTANCES, true)) {
            $scope = $this->child($node['id']);
            return $scope !== null && $scope->has_node($pin) ? $scope->read_in($pin, 'in') : [null];
        }
        return [$this->prefix . $node['id'] . ':' . $pin];
    }

    /**
     * True when the level has a node with this id.
     *
     * @param string $id node id
     * @return bool
     */
    public function has_node(string $id): bool {
        return isset($this->byid[$id]);
    }

    /**
     * Add the flat nodes and wires of this level and of the instances in it.
     */
    public function emit(): void {
        foreach ($this->def['nodes'] as $node) {
            if (count($this->ctx->nodes) > flatten::MAX_FLAT_NODES) {
                $this->ctx->toobig = true;
                return;
            }
            if (in_array($node['type'], flatten::INSTANCES, true)) {
                $scope = $this->child($node['id']);
                if ($scope !== null) {
                    $scope->emit();
                }
            } else if ($this->inputs === null || !in_array($node['type'], flatten::PORTS, true)) {
                $this->emit_node($node);
            }
        }
    }

    /**
     * Flat copy of a plain node, or the bits of a top-level bus port.
     *
     * @param array $node node
     */
    private function emit_node(array $node): void {
        $type = $node['type'];
        if ($type === 'SPLITTER' || $type === 'MERGER') {
            return;
        }
        if ($type === 'BUS_INPUT') {
            $value = (int) ($node['props']['value'] ?? 0);
            $width = circuit::bus_width($node);
            for ($i = 0; $i < $width; $i++) {
                $this->ctx->nodes[] = [
                    'id' => $node['id'] . '[' . $i . ']',
                    'type' => 'INPUT',
                    'label' => ($node['label'] ?? $node['id']) . '[' . $i . ']',
                    'props' => ['value' => intdiv($value, 2 ** $i) % 2],
                ];
            }
            $this->ctx->businputs[$node['id']] = $width;
        } else if ($type === 'BUS_OUTPUT') {
            $bits = $this->read_in($node['id'], 'in');
            for ($i = 0; $i < circuit::bus_width($node); $i++) {
                $this->ctx->nodes[] = ['id' => $node['id'] . '[' . $i . ']', 'type' => 'OUTPUT'];
                $this->connect($bits[$i] ?? null, $node['id'] . '[' . $i . ']:in');
            }
        } else {
            $copy = $node;
            $copy['id'] = $this->prefix . $node['id'];
            $this->ctx->nodes[] = $copy;
            $pins = circuit::pins_of($node);
            foreach ($pins ? $pins['inputs'] : [] as $pin) {
                $this->connect($this->read_in($node['id'], $pin)[0] ?? null, $this->prefix . $node['id'] . ':' . $pin);
            }
        }
    }

    /**
     * Add a flat wire when the source exists.
     *
     * @param string|null $from flat output pin
     * @param string $to flat input pin
     */
    private function connect(?string $from, string $to): void {
        if ($from !== null) {
            $this->ctx->wires[] = ['id' => 'f' . (count($this->ctx->wires) + 1), 'from' => $from, 'to' => $to];
        }
    }
}
