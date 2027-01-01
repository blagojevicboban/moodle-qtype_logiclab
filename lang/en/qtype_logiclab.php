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
 * Strings for component 'qtype_logiclab', language 'en'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Lab Tutor hints';
$string['aihints_desc'] = 'Allow students to ask Lab Tutor for progressive hints on this question';
$string['aihints_help'] = 'When enabled and the optional Lab Tutor plugin (local_labtutor) is active on the site, students may ask for progressive hints without seeing the solution.';
$string['builder_add_check'] = 'Add check';
$string['builder_add_dc'] = 'Add DC measurement check';
$string['builder_add_expr'] = 'Add check from expression';
$string['builder_add_measure'] = 'Add measurement';
$string['builder_add_sequence'] = 'Add clocked sequence check';
$string['builder_add_step'] = 'Add step';
$string['builder_add_structural'] = 'Add structural check';
$string['builder_add_table'] = 'Add truth table check from the circuit now on the board';
$string['builder_allowed'] = 'Allowed component types for students (comma separated, empty for all)';
$string['builder_check_label'] = 'Name of the check (shown to students)';
$string['builder_clock'] = 'Clock';
$string['builder_clock_fall'] = 'Falling edge';
$string['builder_clock_node'] = 'Clock input';
$string['builder_clock_pulse'] = 'Pulse (up and down)';
$string['builder_clock_rise'] = 'Rising edge';
$string['builder_component'] = 'Component';
$string['builder_dc_help'] = 'Choose what is measured. New rows start with the value in the circuit now on the board. Lock the measured components, so that students cannot remove them.';
$string['builder_error_dc'] = 'A DC measurement needs a valid DC circuit on the board, with at least one component besides the ground.';
$string['builder_error_expected'] = 'Choose at least one expected output.';
$string['builder_error_expr'] = 'The expression is not valid ({$a}).';
$string['builder_error_fill'] = 'The values cannot be taken from the board: the circuit is not valid, has no ground, is short-circuited or misses a component of this check.';
$string['builder_error_labels'] = 'Every switch and LED needs a unique label, and the expression may only use those labels.';
$string['builder_error_measure'] = 'Add at least one measurement and enter a number for each expected value.';
$string['builder_error_number'] = 'Enter a whole number.';
$string['builder_error_sequence'] = 'A clocked sequence needs a valid digital circuit with at least one LED on the board.';
$string['builder_error_table'] = 'This circuit has no truth table: it needs one to six switches, at least one LED, no memory elements and no loops.';
$string['builder_expected'] = 'Expected value';
$string['builder_expected_outputs'] = 'Expected outputs';
$string['builder_expr'] = 'Boolean expression (variables are the labels of the switches and LEDs)';
$string['builder_expr_example'] = 'Example: S = A ^ B; C = A & B';
$string['builder_fill'] = 'Take the expected values from the board';
$string['builder_intro'] = 'Build the starting circuit here and lock what students must not change. Add the checks below.';
$string['builder_list'] = 'Checks of this question';
$string['builder_metric'] = 'Quantity';
$string['builder_metric_current'] = 'Current';
$string['builder_metric_led_lit'] = 'LED is lit';
$string['builder_metric_led_safe'] = 'LED current is within its limit';
$string['builder_metric_voltage'] = 'Voltage';
$string['builder_no_checks'] = 'No checks yet.';
$string['builder_number'] = 'Number';
$string['builder_partial'] = 'Partial credit by the share of correct rows';
$string['builder_remove'] = 'Remove';
$string['builder_save_check'] = 'Save check';
$string['builder_sequence_help'] = 'The circuit starts from power-up and the steps run in order. An empty input keeps its value from the step before; an empty output is not checked.';
$string['builder_set_inputs'] = 'Set inputs';
$string['builder_step'] = 'Step';
$string['builder_structural'] = 'Structural check';
$string['builder_test_checks'] = 'Test checks on current circuit';
$string['builder_test_fail'] = 'FAIL';
$string['builder_test_pass'] = 'PASS';
$string['builder_test_summary'] = '{$a->passed} / {$a->total} checks passed ({$a->percent}%)';
$string['builder_tolerance'] = 'Tolerance';
$string['builder_types'] = 'Component types, comma separated';
$string['builder_weight'] = 'Weight';
$string['check_allowed_gates'] = 'Only allowed gates';
$string['check_boolean_expr'] = 'Boolean expression';
$string['check_dc_measure'] = 'DC measurement';
$string['check_forbidden_gates'] = 'Forbidden gates';
$string['check_max_depth'] = 'Maximum circuit depth';
$string['check_max_gates'] = 'Maximum number of gates';
$string['check_no_floating_inputs'] = 'No unconnected inputs';
$string['check_sequential_vectors'] = 'Clocked sequence';
$string['check_truth_table'] = 'Truth table';
$string['checks'] = 'Checks (JSON)';
$string['checks_help'] = 'A JSON list of weighted checks that the server runs on the submitted circuit: truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates and no_floating_inputs. The grade is the weighted share of passed checks. Normally you add checks with the builder above and this field follows.';
$string['circuit_bad_contents'] = 'the contents of a ROM are not valid';
$string['circuit_bad_ic'] = 'the definition of an integrated circuit is not valid';
$string['circuit_bad_pin'] = 'a wire leads to a pin that does not exist';
$string['circuit_bad_prop'] = 'a value of a component is outside the allowed range';
$string['circuit_bad_width'] = 'the width of a bus is not allowed';
$string['circuit_duplicate_id'] = 'two components or wires have the same id';
$string['circuit_limit'] = 'it has too many components or wires';
$string['circuit_multi_driver'] = 'two outputs are connected to the same input';
$string['circuit_recursion'] = 'an integrated circuit contains itself';
$string['circuit_schema'] = 'the format of the data is not known';
$string['circuit_unknown_ic'] = 'the definition of an integrated circuit is missing';
$string['circuit_unknown_type'] = 'it has a component of an unknown type';
$string['circuit_width'] = 'a wire connects a bus with a pin of another width';
$string['clock_fall'] = 'falling edge';
$string['clock_pulse'] = 'pulse';
$string['clock_rise'] = 'rising edge';
$string['detail_dc_measures'] = '{$a} DC measurements matched';
$string['detail_dc_no_ground'] = 'The DC circuit has no ground (0 V) reference node';
$string['detail_dc_short_circuit'] = 'The DC circuit has a short circuit';
$string['detail_depth'] = 'Depth {$a} (depth/allowed)';
$string['detail_depth_loop'] = 'The circuit has a feedback loop, so its depth is undefined';
$string['detail_expression_error'] = 'The expression of this check is invalid ({$a})';
$string['detail_floating'] = 'Unconnected inputs: {$a}';
$string['detail_floating_none'] = 'All inputs are connected';
$string['detail_gates'] = 'Used {$a} gates (used/allowed)';
$string['detail_missing_node'] = 'The circuit has no suitable switch or LED with the id {$a}';
$string['detail_no_gates'] = 'A circuit without gates earns no points for this';
$string['detail_rows'] = '{$a} rows correct';
$string['detail_types_bad'] = 'Components that are not allowed: {$a}';
$string['detail_types_ok'] = 'Only allowed components are used';
$string['error_answer_size'] = 'The circuit is larger than the allowed 256 KB.';
$string['error_check_node'] = 'Check {$a} refers to a component that the starting circuit does not contain.';
$string['error_check_params'] = 'Check {$a} has missing or invalid parameters.';
$string['error_check_type'] = 'Check {$a} has an unknown type.';
$string['error_check_weight'] = 'Check {$a} needs a weight above 0.';
$string['error_checks_json'] = 'The checks must be a JSON list.';
$string['error_circuit'] = 'This is not a valid LogicLab circuit ({$a}).';
$string['error_expression_duplicate'] = 'The expression of check {$a} assigns the same output twice.';
$string['error_expression_limit'] = 'The expression of check {$a} has too many variables.';
$string['error_expression_syntax'] = 'The expression of check {$a} has a syntax error.';
$string['error_expression_unknown_variable'] = 'The expression of check {$a} uses a variable that is not in its inputs.';
$string['error_forbidden_type'] = 'The circuit uses a component that is not allowed in this question: {$a}';
$string['error_locked_node'] = 'A locked component was changed or removed: {$a}';
$string['error_locked_wire'] = 'A locked wire was removed: {$a}';
$string['gates_used'] = 'Components used: {$a}';
$string['logiclabheader'] = 'LogicLab circuit';
$string['noresponse'] = 'No circuit submitted.';
$string['pleasebuildcircuit'] = 'Please build the circuit.';
$string['pluginname'] = 'LogicLab circuit';
$string['pluginname_help'] = 'The student builds, completes or repairs a digital logic circuit in the browser. The server checks it against a truth table, expressions, clocked sequences and structure rules.';
$string['pluginnameadding'] = 'Adding a LogicLab circuit question';
$string['pluginnameediting'] = 'Editing a LogicLab circuit question';
$string['pluginnamesummary'] = 'The student builds, completes or repairs a digital logic circuit. The server checks it against a truth table, expressions, clocked sequences and structure rules.';
$string['privacy:metadata'] = 'The LogicLab question type does not store any personal data beyond the answers that Moodle stores for every question.';
$string['rows_expected'] = 'Expected';
$string['rows_got'] = 'Got';
$string['rows_inputs'] = 'Inputs';
$string['showanalyzer'] = 'Show the truth table and expressions to the student';
$string['showanalyzer_help'] = 'When off, the analyzer panel is hidden during the attempt, which is what you want in an exam.';
$string['startcircuit'] = 'Starting circuit (JSON)';
$string['startcircuit_help'] = 'The logiclab-v1 circuit the student starts from. Components and wires marked as locked cannot be changed or removed, and the server restores them when it grades. The optional constraints.allowedTypes list limits the components the student may use. Normally you edit the circuit in the builder above and this field follows.';
$string['summary'] = 'Circuit with {$a->gates} components: {$a->passed} of {$a->total} checks passed ({$a->percent}%)';
