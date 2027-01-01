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
 * LogicLab question renderer class.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_logiclab\local\verifier;

/**
 * Renders the circuit workspace in a quiz attempt, and the server-side result table in the review.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_logiclab_renderer extends qtype_with_combined_feedback_renderer {
    /**
     * The question text, the workspace and, in the review, the result of every check.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        if (class_exists('\\local_labtutor\\local\\question')) {
            \local_labtutor\local\question::mount($this->page, $qa, $options, 'logiclab');
        }
        $question = $qa->get_question();
        $inputname = $qa->get_qt_field_name('answer');
        $current = $qa->get_last_qt_var('answer', '');
        $containerid = 'qtype-logiclab-' . $qa->get_outer_question_div_unique_id();
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $output .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => $inputname,
            'id' => $containerid . '-input',
            'value' => $current,
        ]);
        $output .= html_writer::tag('div', '', ['id' => $containerid, 'class' => 'qtype-logiclab-mount']);
        $this->page->requires->js_call_amd('qtype_logiclab/attempt', 'init', [[
            'containerId' => $containerid,
            'inputId' => $containerid . '-input',
            'startCircuit' => $question->startcircuit,
            'readOnly' => !empty($options->readonly),
            'analyzer' => !empty($question->showanalyzer),
        ]]);
        if ($options->feedback && $current !== '' && $question->is_complete_response(['answer' => $current])) {
            $output .= $this->render_results(
                $question->verify($current),
                verifier::node_names($question->get_template()) + verifier::node_names(json_decode($current, true))
            );
        }
        return $output;
    }

    /**
     * The result table of the checks, built from the server-side report.
     *
     * @param array $report verifier report
     * @param string[] $names names of the components by id
     * @return string
     */
    protected function render_results(array $report, array $names = []): string {
        if ($report['error'] !== null) {
            return html_writer::div(
                verifier::error_text($report['error'], $names),
                'alert alert-danger mt-2'
            );
        }
        $checks = [];
        foreach ($report['results'] as $result) {
            $rows = [];
            foreach ($result['rows'] ?? [] as $row) {
                $rows[] = [
                    'passed' => $row['passed'],
                    'inputs' => $this->format_values($row['in'], $names),
                    'expected' => $this->format_values($row['expected'], $names),
                    'got' => $this->format_values($row['got'], $names),
                    'clock' => isset($row['clock']) ? get_string('clock_' . $row['clock'], 'qtype_logiclab') : '',
                ];
            }
            $checks[] = [
                'passed' => $result['passed'],
                'label' => $result['label'] !== '' ? $result['label'] : get_string('check_' . $result['type'], 'qtype_logiclab'),
                'detail' => get_string($result['detail']['key'], 'qtype_logiclab', $result['detail']['a']),
                'weight' => $result['weight'],
                'hasrows' => !empty($rows),
                'rows' => $rows,
            ];
        }
        return $this->output->render_from_template('qtype_logiclab/results', [
            'gates' => get_string('gates_used', 'qtype_logiclab', $report['gates']),
            'checks' => $checks,
        ]);
    }

    /**
     * "A=1, B=0" style text of a map from node id to value.
     *
     * @param array $values values by node id
     * @param string[] $names names of the components by id
     * @return string
     */
    protected function format_values(array $values, array $names): string {
        $parts = [];
        foreach ($values as $id => $value) {
            $parts[] = ($names[$id] ?? $id) . '=' . $value;
        }
        return implode(', ', $parts);
    }
}
