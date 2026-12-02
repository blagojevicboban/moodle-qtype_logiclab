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
 * Arithmetic and memory blocks (ALU, RAM, ROM) as built-in integrated circuits (mirror of amd/src/engine/macros.js).
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * Definitions of the built-in blocks.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class macros {
    /** @var string[] Block types. */
    public const TYPES = ['ALU', 'RAM', 'ROM'];

    /** @var array Definitions built so far, by key. */
    private static array $cache = [];

    /**
     * Sizes of a block with the defaults filled in.
     *
     * @param array $node ALU, RAM or ROM node
     * @return int[] ['w' => ALU width, 'aw' => address width, 'dw' => data width]
     */
    public static function params(array $node): array {
        $p = $node['props'] ?? [];
        return ['w' => $p['width'] ?? 4, 'aw' => $p['addrWidth'] ?? 3, 'dw' => $p['dataWidth'] ?? 4];
    }

    /**
     * Error code of the properties of a block, or null.
     *
     * @param array $node ALU, RAM or ROM node
     * @return string|null bad_width, bad_contents or null
     */
    public static function error(array $node): ?string {
        ['w' => $w, 'aw' => $aw, 'dw' => $dw] = self::params($node);
        $inrange = static function ($v, int $lo, int $hi): bool {
            return is_int($v) && $v >= $lo && $v <= $hi;
        };
        if ($node['type'] === 'ALU') {
            return $inrange($w, 2, 8) ? null : 'bad_width';
        }
        if (!$inrange($aw, 1, 4) || !$inrange($dw, 1, 8)) {
            return 'bad_width';
        }
        if ($node['type'] === 'ROM' && array_key_exists('contents', $node['props'] ?? [])) {
            $contents = $node['props']['contents'];
            if (!is_array($contents) || count($contents) > 2 ** $aw) {
                return 'bad_contents';
            }
            foreach ($contents as $word) {
                if (!$inrange($word, 0, 2 ** $dw - 1)) {
                    return 'bad_contents';
                }
            }
        }
        return null;
    }

    /**
     * Pins of a block, without building it.
     *
     * @param array $node ALU, RAM or ROM node
     * @return array ['inputs' => string[], 'outputs' => string[], 'widths' => array]
     */
    public static function pins(array $node): array {
        ['w' => $w, 'aw' => $aw, 'dw' => $dw] = self::params($node);
        if ($node['type'] === 'ALU') {
            return [
                'inputs' => ['a', 'b', 'op'],
                'outputs' => ['y', 'cout', 'z'],
                'widths' => ['a' => $w, 'b' => $w, 'op' => 3, 'y' => $w, 'cout' => 1, 'z' => 1],
            ];
        }
        if ($node['type'] === 'RAM') {
            return [
                'inputs' => ['addr', 'din', 'we', 'clk'],
                'outputs' => ['dout'],
                'widths' => ['addr' => $aw, 'din' => $dw, 'we' => 1, 'clk' => 1, 'dout' => $dw],
            ];
        }
        return ['inputs' => ['addr'], 'outputs' => ['dout'], 'widths' => ['addr' => $aw, 'dout' => $dw]];
    }

    /**
     * Definition of a block, built once per set of properties.
     *
     * @param array $node ALU, RAM or ROM node with valid properties
     * @return array circuit used as an integrated circuit definition
     */
    public static function def(array $node): array {
        ['w' => $w, 'aw' => $aw, 'dw' => $dw] = self::params($node);
        $contents = $node['props']['contents'] ?? [];
        $key = implode('|', [$node['type'], $w, $aw, $dw, $node['type'] === 'ROM' ? implode(',', $contents) : '']);
        if (!isset(self::$cache[$key])) {
            if ($node['type'] === 'ALU') {
                self::$cache[$key] = self::build_alu($w);
            } else if ($node['type'] === 'RAM') {
                self::$cache[$key] = self::build_ram($aw, $dw);
            } else {
                self::$cache[$key] = self::build_rom($aw, $dw, $contents);
            }
        }
        return self::$cache[$key];
    }

    /**
     * ALU of w bits: y = a op b with op 0 add, 1 subtract, 2 AND, 3 OR, 4 XOR, 5 NOT a, 6 increment a, 7 pass a.
     *
     * @param int $w width
     * @return array definition
     */
    private static function build_alu(int $w): array {
        $b = new macro_builder();
        $a = $b->bus_in('a', $w);
        $bb = $b->bus_in('b', $w);
        $o = $b->bus_in('op', 3);
        $no = [];
        foreach ($o as $x) {
            $no[] = $b->not($x);
        }
        $sel = [];
        for ($k = 0; $k < 8; $k++) {
            $sel[] = $b->reduce('AND', [
                $k & 4 ? $o[2] : $no[2],
                $k & 2 ? $o[1] : $no[1],
                $k & 1 ? $o[0] : $no[0],
            ]);
        }
        $arith = $b->reduce('OR', [$sel[0], $sel[1], $sel[6]]);
        $notinc = $b->not($sel[6]);
        $carry = $b->reduce('OR', [$sel[1], $sel[6]]);
        $sum = [];
        for ($i = 0; $i < $w; $i++) {
            $operand = $b->gate('XOR', [$b->gate('AND', [$bb[$i], $notinc]), $sel[1]]);
            $half = $b->gate('XOR', [$a[$i], $operand]);
            $sum[] = $b->gate('XOR', [$half, $carry]);
            $carry = $b->gate('OR', [$b->gate('AND', [$a[$i], $operand]), $b->gate('AND', [$carry, $half])]);
        }
        $result = [];
        for ($i = 0; $i < $w; $i++) {
            $result[] = $b->reduce('OR', [
                $b->gate('AND', [$arith, $sum[$i]]),
                $b->gate('AND', [$sel[2], $b->gate('AND', [$a[$i], $bb[$i]])]),
                $b->gate('AND', [$sel[3], $b->gate('OR', [$a[$i], $bb[$i]])]),
                $b->gate('AND', [$sel[4], $b->gate('XOR', [$a[$i], $bb[$i]])]),
                $b->gate('AND', [$sel[5], $b->not($a[$i])]),
                $b->gate('AND', [$sel[7], $a[$i]]),
            ]);
        }
        $b->bus_out('y', $result);
        $b->nodes[] = ['id' => 'cout', 'type' => 'OUTPUT'];
        $b->wire($b->gate('AND', [$arith, $carry]), 'cout:in');
        $b->nodes[] = ['id' => 'z', 'type' => 'OUTPUT'];
        $b->wire($b->not($b->reduce('OR', $result)), 'z:in');
        return $b->done('ALU');
    }

    /**
     * RAM of 2^aw words of dw bits, every bit starts at 0.
     *
     * @param int $aw address width
     * @param int $dw data width
     * @return array definition
     */
    private static function build_ram(int $aw, int $dw): array {
        $b = new macro_builder();
        $addr = $b->bus_in('addr', $aw);
        $din = $b->bus_in('din', $dw);
        $we = $b->bit('we', 'INPUT');
        $clk = $b->bit('clk', 'CLOCK');
        $lines = $b->decoder($addr);
        $cells = [];
        foreach ($lines as $i => $line) {
            $select = $b->gate('AND', [$line, $we]);
            $keep = $b->not($select);
            $word = [];
            for ($k = 0; $k < $dw; $k++) {
                $id = 'c' . $i . '_' . $k;
                $b->nodes[] = ['id' => $id, 'type' => 'D_FF', 'props' => ['init' => 0]];
                $b->wire($clk, $id . ':CLK');
                $q = $id . ':Q';
                $b->wire($b->gate('OR', [$b->gate('AND', [$select, $din[$k]]), $b->gate('AND', [$keep, $q])]), $id . ':D');
                $word[] = $q;
            }
            $cells[] = $word;
        }
        $out = [];
        for ($k = 0; $k < $dw; $k++) {
            $terms = [];
            foreach ($lines as $i => $line) {
                $terms[] = $b->gate('AND', [$line, $cells[$i][$k]]);
            }
            $out[] = $b->reduce('OR', $terms);
        }
        $b->bus_out('dout', $out);
        return $b->done('RAM');
    }

    /**
     * ROM of 2^aw words of dw bits with fixed contents (missing words are 0).
     *
     * @param int $aw address width
     * @param int $dw data width
     * @param array $contents words
     * @return array definition
     */
    private static function build_rom(int $aw, int $dw, array $contents): array {
        $b = new macro_builder();
        $lines = $b->decoder($b->bus_in('addr', $aw));
        $out = [];
        for ($k = 0; $k < $dw; $k++) {
            $used = [];
            foreach ($lines as $i => $line) {
                if (intdiv((int) ($contents[$i] ?? 0), 2 ** $k) % 2 === 1) {
                    $used[] = $line;
                }
            }
            if ($used) {
                $out[] = $b->reduce('OR', $used);
            } else {
                $b->nodes[] = ['id' => 'zero' . $k, 'type' => 'CONST_0'];
                $out[] = 'zero' . $k . ':out';
            }
        }
        $b->bus_out('dout', $out);
        return $b->done('ROM');
    }
}
