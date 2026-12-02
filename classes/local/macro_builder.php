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
 * Collects the nodes and wires of a built-in block (mirror of the Builder class in amd/src/engine/macros.js).
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * Builder of a gate-level definition.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class macro_builder {
    /** @var array[] Nodes. */
    public array $nodes = [];
    /** @var array[] Wires. */
    public array $wires = [];
    /** @var int Gate counter. */
    private int $count = 0;

    /**
     * Connect two pins.
     *
     * @param string $from output pin key
     * @param string $to input pin key
     */
    public function wire(string $from, string $to): void {
        $this->wires[] = ['id' => 'm' . (count($this->wires) + 1), 'from' => $from, 'to' => $to];
    }

    /**
     * Add a gate and wire its inputs.
     *
     * @param string $type gate type
     * @param string[] $sources output pin keys, 1 to 4
     * @return string output pin key of the gate
     */
    public function gate(string $type, array $sources): string {
        $id = 'g' . (++$this->count);
        $node = ['id' => $id, 'type' => $type];
        if (count($sources) > 2) {
            $node['props'] = ['inputs' => count($sources)];
        }
        $this->nodes[] = $node;
        foreach (array_values($sources) as $i => $source) {
            $this->wire($source, $id . ':in' . $i);
        }
        return $id . ':out';
    }

    /**
     * Inverter.
     *
     * @param string $source output pin key
     * @return string output pin key
     */
    public function not(string $source): string {
        return $this->gate('NOT', [$source]);
    }

    /**
     * AND or OR of any number of signals, as a tree of gates with at most four inputs.
     *
     * @param string $type AND or OR
     * @param string[] $sources output pin keys (at least one)
     * @return string output pin key
     */
    public function reduce(string $type, array $sources): string {
        $sources = array_values($sources);
        if (count($sources) === 1) {
            return $sources[0];
        }
        if (count($sources) <= 4) {
            return $this->gate($type, $sources);
        }
        $parts = [];
        for ($i = 0; $i < count($sources); $i += 4) {
            $parts[] = $this->reduce($type, array_slice($sources, $i, 4));
        }
        return $this->reduce($type, $parts);
    }

    /**
     * Bus input port with a splitter; returns the bit pins.
     *
     * @param string $id port id
     * @param int $width number of bits
     * @return string[] output pin keys of the bits, least significant first
     */
    public function bus_in(string $id, int $width): array {
        $this->nodes[] = ['id' => $id, 'type' => 'BUS_INPUT', 'props' => ['width' => $width, 'value' => 0]];
        $this->nodes[] = ['id' => 's_' . $id, 'type' => 'SPLITTER', 'props' => ['width' => $width]];
        $this->wire($id . ':out', 's_' . $id . ':in');
        $bits = [];
        for ($i = 0; $i < $width; $i++) {
            $bits[] = 's_' . $id . ':b' . $i;
        }
        return $bits;
    }

    /**
     * Single-bit port.
     *
     * @param string $id port id
     * @param string $type INPUT or CLOCK
     * @return string output pin key
     */
    public function bit(string $id, string $type): string {
        $this->nodes[] = ['id' => $id, 'type' => $type];
        return $id . ':out';
    }

    /**
     * Bus output port fed by bits through a merger.
     *
     * @param string $id port id
     * @param string[] $bits output pin keys, least significant first
     */
    public function bus_out(string $id, array $bits): void {
        $this->nodes[] = ['id' => 'm_' . $id, 'type' => 'MERGER', 'props' => ['width' => count($bits)]];
        $this->nodes[] = ['id' => $id, 'type' => 'BUS_OUTPUT', 'props' => ['width' => count($bits)]];
        foreach (array_values($bits) as $i => $source) {
            $this->wire($source, 'm_' . $id . ':b' . $i);
        }
        $this->wire('m_' . $id . ':out', $id . ':in');
    }

    /**
     * Address decoder: one line per address.
     *
     * @param string[] $bits address bits, least significant first
     * @return string[] output pin keys of the lines
     */
    public function decoder(array $bits): array {
        $inverted = [];
        foreach ($bits as $x) {
            $inverted[] = $this->not($x);
        }
        $lines = [];
        for ($i = 0; $i < 2 ** count($bits); $i++) {
            $literals = [];
            foreach ($bits as $k => $x) {
                $literals[] = intdiv($i, 2 ** $k) % 2 ? $x : $inverted[$k];
            }
            $lines[] = $this->reduce('AND', $literals);
        }
        return $lines;
    }

    /**
     * The finished definition.
     *
     * @param string $title name of the block
     * @return array circuit
     */
    public function done(string $title): array {
        return ['schema' => 'logiclab-v1', 'meta' => ['title' => $title], 'nodes' => $this->nodes, 'wires' => $this->wires];
    }
}
