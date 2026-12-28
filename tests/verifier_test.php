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

use qtype_logiclab\local\circuit;
use qtype_logiclab\local\verifier;

/**
 * Unit tests of the server-side verifier: grading, partial credit, anti-tampering and limits.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_logiclab\local\verifier
 */
final class verifier_test extends \basic_testcase {
    /**
     * A half adder; the inputs and outputs are locked in the template.
     *
     * @param bool $correct false builds an OR instead of the XOR for the sum
     * @return array circuit
     */
    private function half_adder(bool $correct = true): array {
        return [
            'schema' => 'logiclab-v1',
            'nodes' => [
                ['id' => 'a', 'type' => 'INPUT', 'label' => 'A', 'locked' => true, 'props' => ['value' => 0]],
                ['id' => 'b', 'type' => 'INPUT', 'label' => 'B', 'locked' => true, 'props' => ['value' => 0]],
                ['id' => 'x', 'type' => $correct ? 'XOR' : 'OR'],
                ['id' => 'c', 'type' => 'AND'],
                ['id' => 's', 'type' => 'OUTPUT', 'label' => 'S', 'locked' => true],
                ['id' => 'k', 'type' => 'OUTPUT', 'label' => 'C', 'locked' => true],
            ],
            'wires' => [
                ['id' => 'w1', 'from' => 'a:out', 'to' => 'x:in0'],
                ['id' => 'w2', 'from' => 'b:out', 'to' => 'x:in1'],
                ['id' => 'w3', 'from' => 'a:out', 'to' => 'c:in0'],
                ['id' => 'w4', 'from' => 'b:out', 'to' => 'c:in1'],
                ['id' => 'w5', 'from' => 'x:out', 'to' => 's:in'],
                ['id' => 'w6', 'from' => 'c:out', 'to' => 'k:in'],
            ],
        ];
    }

    /**
     * The expected rows of the half adder.
     *
     * @return array
     */
    private function expected_rows(): array {
        $rows = [];
        foreach ([[0, 0], [0, 1], [1, 0], [1, 1]] as [$a, $b]) {
            $rows[] = ['in' => ['a' => $a, 'b' => $b], 'out' => ['s' => $a ^ $b, 'k' => $a & $b]];
        }
        return $rows;
    }

    /**
     * Checks used by most tests.
     *
     * @return array
     */
    private function checks(): array {
        return [
            ['type' => 'truth_table', 'inputs' => ['a', 'b'], 'outputs' => ['s', 'k'], 'expected' => $this->expected_rows(),
                'weight' => 3, 'label' => 'Half adder'],
            ['type' => 'max_gates', 'max' => 2, 'weight' => 1],
        ];
    }

    /**
     * A correct answer scores 1 and every check passes.
     */
    public function test_correct_answer(): void {
        $template = $this->half_adder();
        $report = verifier::grade($template, $this->checks(), json_encode($this->half_adder()));
        $this->assertNull($report['error']);
        $this->assertEquals(1.0, $report['fraction']);
        $this->assertTrue($report['results'][0]['passed']);
        $this->assertSame(2, $report['gates']);
    }

    /**
     * A wrong gate fails the table and the weights give partial credit.
     */
    public function test_partial_credit_by_weight(): void {
        $report = verifier::grade($this->half_adder(), $this->checks(), json_encode($this->half_adder(false)));
        $this->assertEqualsWithDelta(0.25, $report['fraction'], 1e-9);
        $this->assertFalse($report['results'][0]['passed']);
        $this->assertFalse($report['results'][0]['rows'][3]['passed']);
        $this->assertTrue($report['results'][0]['rows'][0]['passed']);
    }

    /**
     * A board without gates keeps every limit, but earns nothing for that.
     */
    public function test_empty_board_earns_nothing(): void {
        $empty = $this->half_adder();
        $empty['nodes'] = array_values(array_filter($empty['nodes'], fn($n) => !empty($n['locked'])));
        $empty['wires'] = [];
        $checks = $this->checks();
        $checks[] = ['type' => 'allowed_gates', 'types' => ['XOR', 'AND']];
        $checks[] = ['type' => 'max_depth', 'max' => 3];
        $report = verifier::grade($empty, $checks, json_encode($empty));
        $this->assertSame(0.0, $report['fraction']);
        $this->assertSame('detail_no_gates', $report['results'][1]['detail']['key']);
        // Only limits in the question: they count as before.
        $this->assertSame(1.0, verifier::grade($empty, array_slice($checks, 1), json_encode($empty))['fraction']);
    }

    /**
     * An LED that should be lit but is off is not safe either.
     */
    public function test_dark_led_is_not_safe(): void {
        $dc = ['schema' => 'logiclab-v1', 'meta' => ['mode' => 'dc'], 'nodes' => [
            ['id' => 'v1', 'type' => 'DC_SOURCE', 'props' => ['voltage' => 5]], ['id' => 'd1', 'type' => 'DC_LED'],
            ['id' => 'g', 'type' => 'DC_GROUND'],
        ], 'wires' => [['id' => 'w1', 'from' => 'v1:n', 'to' => 'g:gnd']]];
        $safe = ['node' => 'd1', 'metric' => 'led_safe', 'expected' => true];
        $lit = ['node' => 'd1', 'metric' => 'led_lit', 'expected' => true];
        $check = fn($exps) => [['type' => 'dc_measure', 'partial' => true, 'expectations' => $exps]];
        $grade = fn($exps) => verifier::grade($dc, $check($exps), json_encode($dc))['fraction'];
        $this->assertSame(0.0, $grade([$lit, $safe]));
        $this->assertSame(1.0, $grade([$safe]));
    }

    /**
     * Partial credit by rows inside one check.
     */
    public function test_partial_rows(): void {
        $checks = $this->checks();
        $checks[0]['partial'] = true;
        $report = verifier::grade($this->half_adder(), $checks, json_encode($this->half_adder(false)));
        // OR instead of XOR is wrong only for the row 1,1: three of four rows pass.
        $this->assertEqualsWithDelta(0.75, $report['results'][0]['score'], 1e-9);
    }

    /**
     * The boolean_expr check generates its table on the server.
     */
    public function test_boolean_expression_check(): void {
        $check = ['type' => 'boolean_expr', 'expr' => 'S = A ^ B; C = A & B', 'inputs' => ['A' => 'a', 'B' => 'b'],
            'outputs' => ['S' => 's', 'C' => 'k']];
        $good = verifier::grade($this->half_adder(), [$check], json_encode($this->half_adder()));
        $this->assertEquals(1.0, $good['fraction']);
        $bad = verifier::grade($this->half_adder(), [$check], json_encode($this->half_adder(false)));
        $this->assertEquals(0.0, $bad['fraction']);
    }

    /**
     * A circuit that is not valid scores zero with an error.
     */
    public function test_invalid_circuit(): void {
        $report = verifier::grade($this->half_adder(), $this->checks(), '{"schema":"other"}');
        $this->assertEquals(0.0, $report['fraction']);
        $this->assertSame('error_circuit', $report['error']['key']);
        $report = verifier::grade($this->half_adder(), $this->checks(), 'not json');
        $this->assertSame('schema', $report['error']['a']);
    }

    /**
     * Removing or changing a locked component is detected.
     */
    public function test_locked_node_tampering(): void {
        $answer = $this->half_adder();
        $answer['nodes'] = array_values(array_filter($answer['nodes'], fn($n) => $n['id'] !== 's'));
        $answer['wires'] = array_values(array_filter($answer['wires'], fn($w) => $w['to'] !== 's:in'));
        $report = verifier::grade($this->half_adder(), $this->checks(), json_encode($answer));
        $this->assertEquals(0.0, $report['fraction']);
        $this->assertSame('error_locked_node', $report['error']['key']);
        $this->assertSame('s', $report['error']['a']);

        $answer = $this->half_adder();
        $answer['nodes'][0]['type'] = 'CONST_1';
        $report = verifier::grade($this->half_adder(), $this->checks(), json_encode($answer));
        $this->assertSame('error_locked_node', $report['error']['key']);
    }

    /**
     * The position of a locked switch is runtime state and may differ.
     */
    public function test_locked_switch_value_may_change(): void {
        $answer = $this->half_adder();
        $answer['nodes'][0]['props']['value'] = 1;
        $report = verifier::grade($this->half_adder(), $this->checks(), json_encode($answer));
        $this->assertNull($report['error']);
        $this->assertEquals(1.0, $report['fraction']);
    }

    /**
     * Locked wires must stay.
     */
    public function test_locked_wire_tampering(): void {
        $template = $this->half_adder();
        $template['wires'][4]['locked'] = true;
        $answer = $this->half_adder();
        $answer['wires'][4] = ['id' => 'w5', 'from' => 'c:out', 'to' => 's:in'];
        $report = verifier::grade($template, $this->checks(), json_encode($answer));
        $this->assertSame('error_locked_wire', $report['error']['key']);
    }

    /**
     * Components outside the allowed list of the template are rejected.
     */
    public function test_allowed_types_constraint(): void {
        $template = $this->half_adder();
        $template['constraints'] = ['allowedTypes' => ['INPUT', 'OUTPUT', 'XOR', 'AND']];
        $answer = $this->half_adder(false);
        $report = verifier::grade($template, $this->checks(), json_encode($answer));
        $this->assertSame('error_forbidden_type', $report['error']['key']);
        $this->assertSame('OR', $report['error']['a']);
    }

    /**
     * A forbidden component cannot be hidden inside an integrated circuit.
     */
    public function test_allowed_types_look_inside_integrated_circuits(): void {
        $template = $this->half_adder();
        $template['constraints'] = ['allowedTypes' => ['INPUT', 'OUTPUT', 'XOR', 'AND', 'SUBCIRCUIT']];
        $answer = $this->half_adder();
        $answer['nodes'][2] = ['id' => 'x', 'type' => 'SUBCIRCUIT', 'props' => ['ic' => 'MYOR', 'pins' => [
            'inputs' => ['i0', 'i1'], 'outputs' => ['y'], 'widths' => ['i0' => 1, 'i1' => 1, 'y' => 1]]]];
        $answer['wires'][0]['to'] = 'x:i0';
        $answer['wires'][1]['to'] = 'x:i1';
        $answer['wires'][4]['from'] = 'x:y';
        $answer['ics'] = ['MYOR' => [
            'schema' => 'logiclab-v1',
            'nodes' => [
                ['id' => 'i0', 'type' => 'INPUT'], ['id' => 'i1', 'type' => 'INPUT'], ['id' => 'g', 'type' => 'OR'],
                ['id' => 'y', 'type' => 'OUTPUT'],
            ],
            'wires' => [
                ['id' => 'v1', 'from' => 'i0:out', 'to' => 'g:in0'], ['id' => 'v2', 'from' => 'i1:out', 'to' => 'g:in1'],
                ['id' => 'v3', 'from' => 'g:out', 'to' => 'y:in'],
            ],
        ]];
        $report = verifier::grade($template, $this->checks(), json_encode($answer));
        $this->assertSame('error_forbidden_type', $report['error']['key']);
        $this->assertSame('OR', $report['error']['a']);
    }

    /**
     * The definition of a locked integrated circuit comes from the question: a changed copy in the answer is ignored.
     */
    public function test_locked_integrated_circuit_definition_comes_from_the_template(): void {
        $definition = function (string $type): array {
            return [
                'schema' => 'logiclab-v1',
                'nodes' => [
                    ['id' => 'i0', 'type' => 'INPUT'], ['id' => 'i1', 'type' => 'INPUT'], ['id' => 'g', 'type' => $type],
                    ['id' => 'y', 'type' => 'OUTPUT'],
                ],
                'wires' => [
                    ['id' => 'v1', 'from' => 'i0:out', 'to' => 'g:in0'], ['id' => 'v2', 'from' => 'i1:out', 'to' => 'g:in1'],
                    ['id' => 'v3', 'from' => 'g:out', 'to' => 'y:in'],
                ],
            ];
        };
        $circuit = $this->half_adder();
        $circuit['nodes'][2] = ['id' => 'x', 'type' => 'SUBCIRCUIT', 'locked' => true, 'props' => ['ic' => 'SUMBIT', 'pins' => [
            'inputs' => ['i0', 'i1'], 'outputs' => ['y'], 'widths' => ['i0' => 1, 'i1' => 1, 'y' => 1]]]];
        $circuit['wires'][0]['to'] = 'x:i0';
        $circuit['wires'][1]['to'] = 'x:i1';
        $circuit['wires'][4]['from'] = 'x:y';
        $template = $circuit;
        $template['ics'] = ['SUMBIT' => $definition('XOR')];
        $checks = [['type' => 'truth_table', 'inputs' => ['a', 'b'], 'outputs' => ['s', 'k'],
            'expected' => $this->expected_rows(), 'weight' => 1]];

        $honest = $circuit;
        $honest['ics'] = ['SUMBIT' => $definition('XOR')];
        $this->assertSame(1.0, verifier::grade($template, $checks, json_encode($honest))['fraction']);

        // The locked node is kept, but the definition under its key is another circuit (an OR gate): it is not used.
        $forged = $circuit;
        $forged['ics'] = ['SUMBIT' => $definition('OR')];
        $report = verifier::grade($template, $checks, json_encode($forged));
        $this->assertNull($report['error']);
        $this->assertSame(1.0, $report['fraction']);
    }

    /**
     * Too large an answer is refused before it is parsed.
     */
    public function test_size_limit(): void {
        $report = verifier::grade($this->half_adder(), $this->checks(), str_repeat(' ', circuit::MAX_BYTES + 1));
        $this->assertSame('error_answer_size', $report['error']['key']);
    }

    /**
     * Structural checks.
     */
    public function test_structural_checks(): void {
        $checks = [
            ['type' => 'max_gates', 'max' => 1],
            ['type' => 'max_depth', 'max' => 1],
            ['type' => 'allowed_gates', 'types' => ['XOR', 'AND']],
            ['type' => 'forbidden_gates', 'types' => ['XOR']],
            ['type' => 'no_floating_inputs'],
        ];
        $report = verifier::grade($this->half_adder(), $checks, json_encode($this->half_adder()));
        $passed = array_map(fn($r) => $r['passed'], $report['results']);
        $this->assertSame([false, true, true, false, true], $passed);
        $floating = $this->half_adder();
        $floating['wires'] = array_slice($floating['wires'], 0, 5);
        $report = verifier::grade($this->half_adder(), [['type' => 'no_floating_inputs']], json_encode($floating));
        $this->assertFalse($report['results'][0]['passed']);
        $this->assertSame('k:in', $report['results'][0]['detail']['a']);
    }

    /**
     * Depth of a circuit with a feedback loop is undefined and fails the check.
     */
    public function test_depth_of_latch_fails(): void {
        $latch = ['schema' => 'logiclab-v1', 'nodes' => [
            ['id' => 's', 'type' => 'INPUT'], ['id' => 'r', 'type' => 'INPUT'],
            ['id' => 'n1', 'type' => 'NOR'], ['id' => 'n2', 'type' => 'NOR'], ['id' => 'q', 'type' => 'OUTPUT'],
        ], 'wires' => [
            ['id' => 'w1', 'from' => 'r:out', 'to' => 'n1:in0'], ['id' => 'w2', 'from' => 'n2:out', 'to' => 'n1:in1'],
            ['id' => 'w3', 'from' => 's:out', 'to' => 'n2:in0'], ['id' => 'w4', 'from' => 'n1:out', 'to' => 'n2:in1'],
            ['id' => 'w5', 'from' => 'n1:out', 'to' => 'q:in'],
        ]];
        $report = verifier::grade($latch, [['type' => 'max_depth', 'max' => 5]], json_encode($latch));
        $this->assertFalse($report['results'][0]['passed']);
        $this->assertSame('detail_depth_loop', $report['results'][0]['detail']['key']);
    }

    /**
     * A clocked sequence check on a D flip-flop.
     */
    public function test_sequential_vectors(): void {
        $dff = ['schema' => 'logiclab-v1', 'nodes' => [
            ['id' => 'd', 'type' => 'INPUT'], ['id' => 'clk', 'type' => 'CLOCK'],
            ['id' => 'ff', 'type' => 'D_FF', 'props' => ['init' => 0]], ['id' => 'q', 'type' => 'OUTPUT'],
        ], 'wires' => [
            ['id' => 'w1', 'from' => 'd:out', 'to' => 'ff:D'], ['id' => 'w2', 'from' => 'clk:out', 'to' => 'ff:CLK'],
            ['id' => 'w3', 'from' => 'ff:Q', 'to' => 'q:in'],
        ]];
        $check = ['type' => 'sequential_vectors', 'clock' => 'clk', 'outputs' => ['q'], 'steps' => [
            ['set' => ['d' => 1], 'clock' => 'pulse', 'expect' => ['q' => 1]],
            ['set' => ['d' => 0], 'expect' => ['q' => 1]],
            ['clock' => 'pulse', 'expect' => ['q' => 0]],
        ]];
        $report = verifier::grade($dff, [$check], json_encode($dff));
        $this->assertEquals(1.0, $report['fraction']);
        $check['steps'][2]['expect']['q'] = 1;
        $report = verifier::grade($dff, [$check], json_encode($dff));
        $this->assertEquals(0.0, $report['fraction']);
        $this->assertFalse($report['results'][0]['rows'][2]['passed']);
    }

    /**
     * A check that names a node the student removed fails with a clear detail instead of an error.
     */
    public function test_missing_node_in_check(): void {
        $answer = $this->half_adder();
        $answer['nodes'] = array_values(array_filter($answer['nodes'], fn($n) => $n['id'] !== 's'));
        $answer['wires'] = array_values(array_filter($answer['wires'], fn($w) => $w['to'] !== 's:in'));
        $template = $this->half_adder();
        $template['nodes'][4]['locked'] = false;
        $report = verifier::grade($template, $this->checks(), json_encode($answer));
        $this->assertSame('detail_missing_node', $report['results'][0]['detail']['key']);
        $this->assertEquals(0.0, $report['results'][0]['score']);
    }

    /**
     * An oscillating circuit fails the row instead of crashing the server.
     */
    public function test_oscillation_fails_the_row(): void {
        $ring = ['schema' => 'logiclab-v1', 'nodes' => [
            ['id' => 'a', 'type' => 'INPUT', 'props' => ['value' => 1]], ['id' => 'n', 'type' => 'NOR'],
            ['id' => 'y', 'type' => 'OUTPUT'],
        ], 'wires' => [
            ['id' => 'w1', 'from' => 'a:out', 'to' => 'n:in0'], ['id' => 'w2', 'from' => 'n:out', 'to' => 'n:in1'],
            ['id' => 'w3', 'from' => 'n:out', 'to' => 'y:in'],
        ]];
        $check = ['type' => 'sequential_vectors', 'clock' => null, 'outputs' => ['y'], 'steps' => [
            ['set' => ['a' => 0], 'expect' => ['y' => 1]],
        ]];
        $report = verifier::grade($ring, [$check], json_encode($ring));
        $this->assertEquals(0.0, $report['fraction']);
        $this->assertSame('X', $report['results'][0]['rows'][0]['got']['y']);
    }

    /**
     * Validation of the checks when the teacher saves the question.
     */
    public function test_validate_checks(): void {
        $template = $this->half_adder();
        $this->assertNull(verifier::validate_checks($this->checks(), $template));
        $this->assertSame('error_checks_json', verifier::validate_checks('x')['key']);
        $this->assertSame('error_check_type', verifier::validate_checks([['type' => 'nope']])['key']);
        $zero = [['type' => 'max_gates', 'max' => 1, 'weight' => 0]];
        $this->assertSame('error_check_weight', verifier::validate_checks($zero)['key']);
        $this->assertSame('error_check_params', verifier::validate_checks([['type' => 'max_gates']])['key']);
        $bad = [['type' => 'truth_table', 'inputs' => ['zz'], 'outputs' => ['s'], 'expected' => []]];
        $this->assertSame('error_check_node', verifier::validate_checks($bad, $template)['key']);
        $expr = [['type' => 'boolean_expr', 'expr' => 'S = A &', 'inputs' => ['A' => 'a'], 'outputs' => ['S' => 's']]];
        $this->assertSame('error_expression_syntax', verifier::validate_checks($expr, $template)['key']);
    }

    /**
     * LogicLab DC mode grading: Ohm's law, LED safety, short circuit and tampering on locked sources.
     */
    public function test_dc_mode_grading(): void {
        $template = [
            'schema' => 'logiclab-v1',
            'meta' => ['title' => 'DC LED', 'mode' => 'dc'],
            'nodes' => [
                ['id' => 'v1', 'type' => 'DC_SOURCE', 'locked' => true, 'props' => ['voltage' => 5]],
                ['id' => 'd1', 'type' => 'DC_LED', 'locked' => true, 'props' => ['vf' => 2, 'rOn' => 20, 'maxCurrent' => 0.03]],
                ['id' => 'gnd', 'type' => 'DC_GROUND', 'locked' => true],
            ],
            'wires' => [],
        ];
        $checks = [[
            'type' => 'dc_measure',
            'partial' => true,
            'expectations' => [
                ['node' => 'd1', 'metric' => 'led_lit', 'expected' => true],
                ['node' => 'd1', 'metric' => 'led_safe', 'expected' => true],
                ['node' => 'v1', 'metric' => 'current', 'expected' => 0.017647, 'tolerance' => 0.002],
            ],
        ]];
        $this->assertNull(verifier::validate_checks($checks, $template));

        // Good answer: 150 Ohm resistor in series.
        $good = $template;
        $good['nodes'][] = ['id' => 'r1', 'type' => 'DC_RESISTOR', 'props' => ['resistance' => 150]];
        $good['wires'] = [
            ['id' => 'w1', 'from' => 'v1:p', 'to' => 'r1:a'],
            ['id' => 'w2', 'from' => 'r1:b', 'to' => 'd1:a'],
            ['id' => 'w3', 'from' => 'd1:k', 'to' => 'v1:n'],
            ['id' => 'w4', 'from' => 'v1:n', 'to' => 'gnd:gnd'],
        ];
        $rep = verifier::grade($template, $checks, json_encode($good));
        $this->assertNull($rep['error']);
        $this->assertEquals(1.0, $rep['fraction']);

        // Overcurrent: LED wired directly without resistor -> lit=true, safe=false, current=0.15 -> 1/3 partial.
        $over = $template;
        $over['wires'] = [
            ['id' => 'w1', 'from' => 'v1:p', 'to' => 'd1:a'],
            ['id' => 'w2', 'from' => 'd1:k', 'to' => 'v1:n'],
            ['id' => 'w3', 'from' => 'v1:n', 'to' => 'gnd:gnd'],
        ];
        $repover = verifier::grade($template, $checks, json_encode($over));
        $this->assertEqualsWithDelta(1 / 3, $repover['fraction'], 0.001);

        // Tampering: changing locked DC_SOURCE voltage is rejected.
        $tampered = $good;
        $tampered['nodes'][0]['props']['voltage'] = 3;
        $reptamp = verifier::grade($template, $checks, json_encode($tampered));
        $this->assertSame('error_locked_node', $reptamp['error']['key']);
    }
}
