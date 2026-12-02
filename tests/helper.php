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
 * Test helpers for the LogicLab question type.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Test helper class for qtype_logiclab.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_logiclab_test_helper extends question_test_helper {
    /**
     * List of available test question templates.
     *
     * @return string[]
     */
    public function get_test_questions(): array {
        return ['andgate'];
    }

    /**
     * Starting circuit JSON for the AND-gate template.
     *
     * @return string
     */
    private static function andgate_circuit(): string {
        return json_encode([
            'schema' => 'logiclab-v1',
            'meta' => ['title' => 'AND gate'],
            'nodes' => [
                ['id' => 'a', 'type' => 'INPUT', 'label' => 'A', 'x' => 40, 'y' => 40, 'locked' => true,
                    'props' => ['value' => 0]],
                ['id' => 'b', 'type' => 'INPUT', 'label' => 'B', 'x' => 40, 'y' => 120, 'locked' => true,
                    'props' => ['value' => 0]],
                ['id' => 'g1', 'type' => 'AND', 'x' => 180, 'y' => 80],
                ['id' => 'y', 'type' => 'OUTPUT', 'label' => 'Y', 'x' => 320, 'y' => 80, 'locked' => true],
            ],
            'wires' => [
                ['id' => 'w1', 'from' => 'a:out', 'to' => 'g1:in0'],
                ['id' => 'w2', 'from' => 'b:out', 'to' => 'g1:in1'],
                ['id' => 'w3', 'from' => 'g1:out', 'to' => 'y:in'],
            ],
        ]);
    }

    /**
     * Checks JSON for the AND-gate template.
     *
     * @return string
     */
    private static function andgate_checks(): string {
        return json_encode([
            [
                'type' => 'truth_table',
                'inputs' => ['a', 'b'],
                'outputs' => ['y'],
                'weight' => 1,
                'label' => 'AND truth table',
                'expected' => [
                    ['in' => ['a' => 0, 'b' => 0], 'out' => ['y' => 0]],
                    ['in' => ['a' => 0, 'b' => 1], 'out' => ['y' => 0]],
                    ['in' => ['a' => 1, 'b' => 0], 'out' => ['y' => 0]],
                    ['in' => ['a' => 1, 'b' => 1], 'out' => ['y' => 1]],
                ],
            ],
        ]);
    }

    /**
     * Makes a qtype_logiclab_question instance for unit tests.
     *
     * @return qtype_logiclab_question
     */
    public function make_logiclab_question_andgate(): qtype_logiclab_question {
        question_bank::load_question_definition_classes('logiclab');
        $q = new qtype_logiclab_question();
        test_question_maker::initialise_a_question($q);
        $q->name = 'LogicLab AND gate';
        $q->questiontext = 'Build a two-input AND circuit.';
        $q->generalfeedback = 'Connect inputs A and B to an AND gate.';
        $q->startcircuit = self::andgate_circuit();
        $q->checks = self::andgate_checks();
        $q->showanalyzer = 1;
        $q->qtype = question_bank::get_qtype('logiclab');
        test_question_maker::set_standard_combined_feedback_fields($q);
        return $q;
    }

    /**
     * Gets question form data for Behat question generator.
     *
     * @return stdClass
     */
    public function get_logiclab_question_form_data_andgate(): stdClass {
        $form = new stdClass();
        $form->name = 'LogicLab AND gate';
        $form->questiontext = ['text' => 'Build a two-input AND circuit.', 'format' => FORMAT_HTML];
        $form->defaultmark = 1.0;
        $form->generalfeedback = ['text' => 'Connect inputs A and B to an AND gate.', 'format' => FORMAT_HTML];
        $form->startcircuit = self::andgate_circuit();
        $form->checks = self::andgate_checks();
        $form->showanalyzer = 1;
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        test_question_maker::set_standard_combined_feedback_form_data($form);
        return $form;
    }
}
