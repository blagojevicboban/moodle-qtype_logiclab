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
 * Test runs of the LogicLab verifier: truth tables and clocked sequences (mirror of amd/src/engine/runner.js).
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * Runs one case (circuit and run description) and returns the result in the shape of the golden corpus.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class runner {
    /**
     * Validate, then validate / analysis / truth_table / sequence.
     *
     * @param array $case ['circuit' => array, 'run' => array]
     * @return array result
     */
    public static function run_case(array $case): array {
        if ($case['run']['type'] === 'expr') {
            return expression::table($case['run']['text'], $case['run']['vars']);
        }
        $error = circuit::validate($case['circuit']);
        if ($error !== null) {
            return ['valid' => false, 'error' => $error];
        }
        $run = $case['run'];
        if ($run['type'] === 'validate') {
            return ['valid' => true];
        }
        if ($run['type'] === 'analysis') {
            return circuit::analyse($case['circuit']);
        }
        $sim = new simulator($case['circuit']);
        return $run['type'] === 'truth_table' ? self::truth_table($sim, $run) : self::sequence($sim, $run);
    }

    /**
     * Evaluate every combination of the listed inputs, each from power-up.
     *
     * @param simulator $sim simulator
     * @param array $run run description
     * @return array ['rows' => array]
     */
    private static function truth_table(simulator $sim, array $run): array {
        $rows = [];
        $n = count($run['inputs']);
        for ($i = 0; $i < (1 << $n); $i++) {
            $sim->power_up();
            $row = ['in' => [], 'out' => [], 'osc' => false];
            foreach ($run['inputs'] as $idx => $id) {
                $v = ($i >> ($n - 1 - $idx)) & 1;
                $row['in'][$id] = $v;
                $sim->set_input($id, $v);
            }
            $row['osc'] = $sim->settle();
            foreach ($run['outputs'] as $id) {
                $row['out'][$id] = $sim->output($id);
            }
            $rows[] = $row;
        }
        return ['rows' => $rows];
    }

    /**
     * One continuous clocked run from power-up.
     *
     * @param simulator $sim simulator
     * @param array $run run description
     * @return array ['steps' => array]
     */
    private static function sequence(simulator $sim, array $run): array {
        $sim->power_up();
        $steps = [];
        foreach ($run['steps'] as $step) {
            $osc = false;
            foreach ($step['set'] ?? [] as $id => $v) {
                $sim->set_input((string) $id, (int) $v);
            }
            $osc = $sim->settle() || $osc;
            $clock = $step['clock'] ?? null;
            if ($clock === 'pulse' || $clock === 'rise') {
                $sim->set_input($run['clock'], 1);
                $osc = $sim->settle() || $osc;
            }
            if ($clock === 'pulse' || $clock === 'fall') {
                $sim->set_input($run['clock'], 0);
                $osc = $sim->settle() || $osc;
            }
            $out = [];
            foreach ($run['outputs'] as $id) {
                $out[$id] = $sim->output($id);
            }
            $steps[] = ['out' => $out, 'osc' => $osc];
        }
        return ['steps' => $steps];
    }
}
