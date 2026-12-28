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

namespace qtype_logiclab;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/lib.php');
require_once($CFG->dirroot . '/question/type/logiclab/question.php');

/**
 * Unit tests of qtype_logiclab_question: grading by the server, summaries and response handling.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_logiclab_question
 */
final class question_test extends \advanced_testcase {
    /**
     * A question whose circuit must be an AND gate.
     *
     * @return \qtype_logiclab_question
     */
    private function make_question(): \qtype_logiclab_question {
        $question = new \qtype_logiclab_question();
        $question->startcircuit = json_encode($this->circuit('OR'));
        $question->checks = json_encode([
            ['type' => 'truth_table', 'inputs' => ['a', 'b'], 'outputs' => ['y'], 'weight' => 2, 'label' => 'AND', 'expected' => [
                ['in' => ['a' => 0, 'b' => 0], 'out' => ['y' => 0]],
                ['in' => ['a' => 0, 'b' => 1], 'out' => ['y' => 0]],
                ['in' => ['a' => 1, 'b' => 0], 'out' => ['y' => 0]],
                ['in' => ['a' => 1, 'b' => 1], 'out' => ['y' => 1]],
            ]],
            ['type' => 'max_gates', 'max' => 1],
        ]);
        return $question;
    }

    /**
     * A two-input circuit with one gate.
     *
     * @param string $gate gate type
     * @return array
     */
    private function circuit(string $gate): array {
        return ['schema' => 'logiclab-v1', 'nodes' => [
            ['id' => 'a', 'type' => 'INPUT'], ['id' => 'b', 'type' => 'INPUT'], ['id' => 'g', 'type' => $gate],
            ['id' => 'y', 'type' => 'OUTPUT'],
        ], 'wires' => [
            ['id' => 'w1', 'from' => 'a:out', 'to' => 'g:in0'], ['id' => 'w2', 'from' => 'b:out', 'to' => 'g:in1'],
            ['id' => 'w3', 'from' => 'g:out', 'to' => 'y:in'],
        ]];
    }

    /**
     * The student's claim is irrelevant: only the circuit counts.
     */
    public function test_grade_response_is_recomputed(): void {
        $question = $this->make_question();
        [$fraction, $state] = $question->grade_response(['answer' => json_encode($this->circuit('AND'))]);
        $this->assertEquals(1.0, $fraction);
        $this->assertSame(\question_state::$gradedright, $state);
        [$fraction, $state] = $question->grade_response(['answer' => json_encode($this->circuit('NOR'))]);
        $this->assertEqualsWithDelta(1 / 3, $fraction, 1e-9);
        $this->assertSame(\question_state::$gradedpartial, $state);
        $forged = $this->circuit('NOR');
        $forged['grade'] = ['fraction' => 1];
        [$fraction] = $question->grade_response(['answer' => json_encode($forged)]);
        $this->assertEqualsWithDelta(1 / 3, $fraction, 1e-9);
    }

    /**
     * Complete and incomplete responses.
     */
    public function test_complete_response(): void {
        $question = $this->make_question();
        $this->assertFalse($question->is_complete_response([]));
        $this->assertFalse($question->is_complete_response(['answer' => 'x']));
        $this->assertTrue($question->is_complete_response(['answer' => json_encode($this->circuit('AND'))]));
        $this->assertNotEmpty($question->get_validation_error(['answer' => '']));
        $this->assertSame('', $question->get_validation_error(['answer' => json_encode($this->circuit('AND'))]));
        $this->assertTrue($question->is_same_response(['answer' => 'a'], ['answer' => 'a']));
        $this->assertFalse($question->is_same_response(['answer' => 'a'], ['answer' => 'b']));
    }

    /**
     * The untouched starting circuit is no answer, also after a move or a click on a switch, unless it is already correct.
     */
    public function test_untouched_start_is_not_an_answer(): void {
        $question = $this->make_question();
        $start = $this->circuit('OR');
        $start['nodes'][0] += ['x' => 40, 'y' => 80, 'props' => ['value' => 1]];
        $start['wires'] = array_reverse($start['wires']);
        $this->assertFalse($question->is_complete_response(['answer' => json_encode($start)]));
        $this->assertSame([0.0, \question_state::$gradedwrong], $question->grade_response(['answer' => json_encode($start)]));
        $start['nodes'][] = ['id' => 'n', 'type' => 'NOT'];
        $this->assertTrue($question->is_complete_response(['answer' => json_encode($start)]));
        $question->startcircuit = json_encode($this->circuit('AND'));
        $this->assertTrue($question->is_complete_response(['answer' => $question->startcircuit]));
    }

    /**
     * An invalid circuit is explained in words, not with an internal code.
     */
    public function test_error_text(): void {
        $question = $this->make_question();
        $answer = $this->circuit('AND');
        $answer['nodes'][2]['type'] = 'MAGIC';
        $this->assertStringContainsString('unknown type', $question->summarise_response(['answer' => json_encode($answer)]));
        $names = local\verifier::node_names(['nodes' => [
            ['id' => 'cout', 'label' => 'C'], ['id' => 'p', 'label' => 'X'], ['id' => 'q', 'label' => 'X'], ['id' => 'g'],
        ]]);
        $this->assertSame(['cout' => 'C'], $names);
    }

    /**
     * Summaries are readable text.
     */
    public function test_summaries(): void {
        $question = $this->make_question();
        $answer = json_encode($this->circuit('AND'));
        $this->assertStringContainsString('2 of 2', $question->summarise_response(['answer' => $answer]));
        $this->assertSame('AND; Maximum number of gates', $question->get_right_answer_summary());
        $this->assertSame([], $question->get_correct_response());
    }
}
