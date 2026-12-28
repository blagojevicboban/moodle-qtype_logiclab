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
 * Server-side verifier of LogicLab answers.
 *
 * The student submits only the JSON of the circuit. This class parses it, restores everything the teacher locked,
 * runs the checks of the question on the same simulator as the browser and recomputes the grade, so a forged answer
 * cannot raise it. It uses no Moodle API, so it can run from the command line (tests/verifier_cli.php).
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * Grades a submitted circuit against the checks of a question.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class verifier {
    /** @var string[] Known check types. */
    public const CHECK_TYPES = [
        'truth_table', 'boolean_expr', 'sequential_vectors', 'max_gates', 'allowed_gates', 'forbidden_gates',
        'max_depth', 'no_floating_inputs', 'dc_measure',
    ];

    /** @var string[] Checks of what a digital circuit does; the others only limit how it is built. */
    private const BEHAVIOUR_TYPES = ['truth_table', 'boolean_expr', 'sequential_vectors'];

    /** @var int Largest number of input variables of a truth table. */
    private const MAX_TABLE_INPUTS = 8;

    /**
     * Validate the checks of a question when the teacher saves it.
     *
     * @param mixed $checks decoded JSON
     * @param array|null $template the starting circuit of the question, to verify the node ids
     * @return array|null null when valid, else ['key' => language string key, 'a' => placeholder]
     */
    public static function validate_checks($checks, ?array $template = null): ?array {
        if (!is_array($checks) || !array_is_list($checks) || count($checks) > 100) {
            return ['key' => 'error_checks_json', 'a' => ''];
        }
        $ids = [];
        foreach ($template['nodes'] ?? [] as $node) {
            $ids[$node['id']] = $node['type'];
        }
        foreach ($checks as $i => $check) {
            $label = '#' . ($i + 1);
            $type = is_array($check) ? ($check['type'] ?? '') : '';
            if (!in_array($type, self::CHECK_TYPES, true)) {
                return ['key' => 'error_check_type', 'a' => $label];
            }
            $weight = $check['weight'] ?? 1;
            if (!is_numeric($weight) || $weight <= 0 || $weight > 1000) {
                return ['key' => 'error_check_weight', 'a' => $label];
            }
            $error = self::validate_check_params($check, $ids, $label);
            if ($error !== null) {
                return $error;
            }
        }
        return null;
    }

    /**
     * Validate the parameters of one check.
     *
     * @param array $check the check
     * @param array $ids node types by id of the template (empty when unknown)
     * @param string $label name of the check in messages
     * @return array|null error or null
     */
    private static function validate_check_params(array $check, array $ids, string $label): ?array {
        $bad = ['key' => 'error_check_params', 'a' => $label];
        switch ($check['type']) {
            case 'truth_table':
                if (
                    !self::is_id_list($check['inputs'] ?? null) || !self::is_id_list($check['outputs'] ?? null)
                        || !is_array($check['expected'] ?? null) || count($check['expected']) > circuit::MAX_VECTORS
                        || count($check['inputs']) > self::MAX_TABLE_INPUTS
                ) {
                    return $bad;
                }
                return self::unknown_node(array_merge($check['inputs'], $check['outputs']), $ids, $label);
            case 'boolean_expr':
                if (
                    !is_string($check['expr'] ?? null) || !is_array($check['inputs'] ?? null)
                        || !is_array($check['outputs'] ?? null)
                ) {
                    return $bad;
                }
                $table = expression::table($check['expr'], array_map('strval', array_keys($check['inputs'])));
                if (isset($table['error'])) {
                    return ['key' => 'error_expression_' . $table['error'], 'a' => $label];
                }
                $used = array_merge(array_values($check['inputs']), array_values($check['outputs']));
                return self::unknown_node($used, $ids, $label);
            case 'sequential_vectors':
                if (
                    !self::is_id_list($check['outputs'] ?? null) || !is_array($check['steps'] ?? null)
                        || count($check['steps']) > circuit::MAX_VECTORS
                ) {
                    return $bad;
                }
                $clock = $check['clock'] ?? null;
                return self::unknown_node(array_merge($check['outputs'], $clock === null ? [] : [$clock]), $ids, $label);
            case 'max_gates':
            case 'max_depth':
                return is_int($check['max'] ?? null) && $check['max'] >= 0 && $check['max'] <= 10000 ? null : $bad;
            case 'allowed_gates':
            case 'forbidden_gates':
                return self::is_id_list($check['types'] ?? null) ? null : $bad;
            case 'dc_measure':
                $exps = $check['expectations'] ?? null;
                if (!is_array($exps) || !array_is_list($exps) || !$exps || count($exps) > 64) {
                    return $bad;
                }
                $nodes = [];
                foreach ($exps as $exp) {
                    $metric = is_array($exp) ? ($exp['metric'] ?? '') : '';
                    if (
                        !is_string($exp['node'] ?? null)
                            || !in_array($metric, ['voltage', 'current', 'led_lit', 'led_safe'], true)
                            || !array_key_exists('expected', $exp)
                    ) {
                        return $bad;
                    }
                    $nodes[] = $exp['node'];
                }
                return self::unknown_node($nodes, $ids, $label);
            default:
                return null;
        }
    }

    /**
     * Is this a non-empty list of strings?
     *
     * @param mixed $list candidate
     * @return bool
     */
    private static function is_id_list($list): bool {
        $strings = is_array($list) ? array_filter($list, 'is_string') : [];
        return is_array($list) && array_is_list($list) && count($list) <= 64 && count($strings) === count($list);
    }

    /**
     * First node id that the template does not contain (only when the template is known).
     *
     * @param array $wanted node ids used by a check
     * @param array $ids node types by id of the template
     * @param string $label name of the check
     * @return array|null error or null
     */
    private static function unknown_node(array $wanted, array $ids, string $label): ?array {
        if (!$ids) {
            return null;
        }
        foreach ($wanted as $id) {
            if (!isset($ids[$id])) {
                return ['key' => 'error_check_node', 'a' => $label . ' ' . $id];
            }
        }
        return null;
    }

    /**
     * Grade an answer.
     *
     * @param array $template the starting circuit of the question (with locked parts and constraints)
     * @param array $checks the checks of the question
     * @param string $answer the submitted circuit JSON
     * @return array ['fraction' => float, 'error' => array|null, 'results' => array[], 'gates' => int|null]
     */
    public static function grade(array $template, array $checks, string $answer): array {
        $failed = ['fraction' => 0.0, 'results' => [], 'gates' => null];
        if (strlen($answer) > circuit::MAX_BYTES) {
            return $failed + ['error' => ['key' => 'error_answer_size', 'a' => '']];
        }
        $circuit = json_decode($answer, true);
        $isdc = dc_simulator::is_dc($template);
        $code = $isdc ? dc_simulator::validate($circuit) : circuit::validate($circuit);
        if ($code !== null) {
            return $failed + ['error' => ['key' => 'error_circuit', 'a' => $code]];
        }
        if (!$isdc) {
            // The definitions of the integrated circuits the teacher locked come from the question, not from the answer.
            $circuit = self::restore_locked_ics($template, $circuit);
            $code = circuit::validate($circuit);
            if ($code !== null) {
                return $failed + ['error' => ['key' => 'error_circuit', 'a' => $code]];
            }
        }
        $tamper = self::check_template($template, $circuit, $isdc);
        if ($tamper !== null) {
            return $failed + ['error' => $tamper];
        }
        if ($isdc) {
            return self::grade_dc($checks, $circuit);
        }
        $analysis = circuit::analyse($circuit);
        $scored = array_map(static fn($check) => self::run_check($check, $circuit, $analysis), $checks);
        if ($analysis['gates'] === 0) {
            $scored = self::without_free_points($checks, $scored);
        }
        $results = [];
        $earned = 0.0;
        $total = 0.0;
        foreach ($checks as $i => $check) {
            $weight = (float) ($check['weight'] ?? 1);
            $result = $scored[$i];
            $result += [
                'id' => $check['id'] ?? 'C' . ($i + 1),
                'type' => $check['type'],
                'label' => $check['label'] ?? '',
                'weight' => $weight,
            ];
            $result['passed'] = $result['score'] >= 1.0;
            $earned += $weight * $result['score'];
            $total += $weight;
            $results[] = $result;
        }
        return [
            'fraction' => $total > 0 ? max(0.0, min(1.0, $earned / $total)) : 0.0,
            'error' => null,
            'results' => $results,
            'gates' => $analysis['gates'],
        ];
    }

    /**
     * A circuit without gates keeps every limit (number of gates, depth, allowed types). When it also does nothing of what
     * the question asks for, those limits earn no points.
     *
     * @param array $checks question checks
     * @param array $scored results of the checks, in the same order
     * @return array results
     */
    private static function without_free_points(array $checks, array $scored): array {
        $isbehaviour = static fn($check) => in_array($check['type'], self::BEHAVIOUR_TYPES, true);
        $behaviour = array_intersect_key($scored, array_filter($checks, $isbehaviour));
        if (!$behaviour || max(array_column($behaviour, 'score')) > 0) {
            return $scored;
        }
        foreach ($checks as $i => $check) {
            if (!$isbehaviour($check) && $scored[$i]['score'] > 0) {
                $scored[$i] = ['score' => 0.0, 'detail' => ['key' => 'detail_no_gates', 'a' => '']];
            }
        }
        return $scored;
    }

    /**
     * Is the answer still the starting circuit? Positions, labels and the switches of a digital circuit do not count.
     *
     * @param array $template starting circuit of the question
     * @param array $circuit the submitted circuit
     * @return bool
     */
    public static function is_unchanged(array $template, array $circuit): bool {
        return self::fingerprint($template) === self::fingerprint($circuit);
    }

    /**
     * What a circuit is made of, in a form that can be compared.
     *
     * @param array $circuit circuit, not validated
     * @return array
     */
    private static function fingerprint(array $circuit): array {
        $nodes = [];
        foreach (is_array($circuit['nodes'] ?? null) ? $circuit['nodes'] : [] as $i => $node) {
            $node = is_array($node) ? $node : [];
            $props = is_array($node['props'] ?? null) ? $node['props'] : [];
            unset($props['value']);
            ksort($props);
            $nodes[] = json_encode([$node['id'] ?? $i, $node['type'] ?? '', $props]);
        }
        $wires = [];
        foreach (is_array($circuit['wires'] ?? null) ? $circuit['wires'] : [] as $wire) {
            $wires[] = json_encode([$wire['from'] ?? '', $wire['to'] ?? '']);
        }
        sort($nodes);
        sort($wires);
        return [$nodes, $wires];
    }

    /**
     * Message for the error of a report, with the reason in words.
     *
     * @param array $error ['key' => language string key, 'a' => placeholder]
     * @param string[] $names names of the components by id
     * @return string
     */
    public static function error_text(array $error, array $names = []): string {
        $a = $error['a'];
        if ($error['key'] === 'error_circuit') {
            $a = get_string_manager()->string_exists('circuit_' . $a, 'qtype_logiclab')
                ? get_string('circuit_' . $a, 'qtype_logiclab') : $a;
        } else if ($error['key'] === 'error_locked_node') {
            $a = $names[$a] ?? $a;
        }
        return get_string($error['key'], 'qtype_logiclab', $a);
    }

    /**
     * Names of the components as the student sees them: the label, or the id when there is no label or it is used twice.
     *
     * @param array $circuit circuit, not validated
     * @return string[] names by id
     */
    public static function node_names(array $circuit): array {
        $labels = [];
        foreach (is_array($circuit['nodes'] ?? null) ? $circuit['nodes'] : [] as $node) {
            if (is_array($node) && is_string($node['id'] ?? null) && is_string($node['label'] ?? null)) {
                $labels[$node['id']] = trim($node['label']);
            }
        }
        $count = array_count_values($labels);
        return array_filter($labels, static fn($label) => $label !== '' && $count[$label] === 1);
    }

    /**
     * Put the definitions of the locked integrated circuits of the template into the submitted circuit.
     *
     * A locked SUBCIRCUIT node is compared with the template by its type and properties only, and the properties name the
     * definition (the key ic). Without this step a student could keep the locked node and send another definition under the
     * same key. The definitions used inside a locked definition are restored too.
     *
     * @param array $template starting circuit of the question
     * @param array $circuit the submitted circuit
     * @return array the submitted circuit with the template definitions of the locked integrated circuits
     */
    private static function restore_locked_ics(array $template, array $circuit): array {
        $defs = is_array($template['ics'] ?? null) ? $template['ics'] : [];
        $pending = [];
        foreach ($template['nodes'] ?? [] as $node) {
            if (!empty($node['locked']) && ($node['type'] ?? '') === 'SUBCIRCUIT') {
                $pending[] = (string) ($node['props']['ic'] ?? '');
            }
        }
        $done = [];
        while ($pending) {
            $key = array_pop($pending);
            if ($key === '' || isset($done[$key]) || !isset($defs[$key]) || !is_array($defs[$key])) {
                continue;
            }
            $done[$key] = true;
            if (!is_array($circuit['ics'] ?? null)) {
                $circuit['ics'] = [];
            }
            $circuit['ics'][$key] = $defs[$key];
            foreach ($defs[$key]['nodes'] ?? [] as $inner) {
                if (($inner['type'] ?? '') === 'SUBCIRCUIT') {
                    $pending[] = (string) ($inner['props']['ic'] ?? '');
                }
            }
        }
        return $circuit;
    }

    /**
     * Everything the teacher fixed must be present and unchanged in the answer.
     *
     * @param array $template starting circuit of the question
     * @param array $circuit the submitted circuit
     * @param bool $isdc true for LogicLab DC mode circuits
     * @return array|null error or null
     */
    private static function check_template(array $template, array $circuit, bool $isdc = false): ?array {
        $allowed = $template['constraints']['allowedTypes'] ?? null;
        $byid = [];
        foreach ($circuit['nodes'] as $node) {
            $byid[$node['id']] = $node;
            if (is_array($allowed) && !in_array($node['type'], $allowed, true)) {
                return ['key' => 'error_forbidden_type', 'a' => $node['type']];
            }
        }
        if (!$isdc && $allowed !== null) {
            foreach (flatten::run($circuit)['circuit']['nodes'] as $node) {
                if (!in_array($node['type'], circuit::NON_GATES, true) && !in_array($node['type'], $allowed, true)) {
                    return ['key' => 'error_forbidden_type', 'a' => $node['type']];
                }
            }
        }
        foreach ($template['nodes'] ?? [] as $node) {
            if (empty($node['locked'])) {
                continue;
            }
            $mine = $byid[$node['id']] ?? null;
            if ($mine === null || $mine['type'] !== $node['type'] || self::stable_props($mine) !== self::stable_props($node)) {
                return ['key' => 'error_locked_node', 'a' => $node['id']];
            }
        }
        $wires = [];
        foreach ($circuit['wires'] as $wire) {
            $wires[$wire['from'] . '>' . $wire['to']] = true;
        }
        foreach ($template['wires'] ?? [] as $wire) {
            if (!empty($wire['locked']) && !isset($wires[$wire['from'] . '>' . $wire['to']])) {
                return ['key' => 'error_locked_wire', 'a' => $wire['from'] . ' > ' . $wire['to']];
            }
        }
        return null;
    }

    /**
     * The properties of a node that must not change; the switch position is runtime state.
     *
     * @param array $node circuit node
     * @return string canonical JSON
     */
    private static function stable_props(array $node): string {
        $props = $node['props'] ?? [];
        unset($props['value'], $props['closed']);
        ksort($props);
        return json_encode($props);
    }

    /**
     * Grade a LogicLab DC mode circuit against its checks.
     *
     * @param array $checks question checks
     * @param array $circuit validated DC circuit
     * @return array ['fraction' => float, 'error' => null, 'results' => array[], 'gates' => int]
     */
    private static function grade_dc(array $checks, array $circuit): array {
        $solved = dc_simulator::solve($circuit);
        $count = count(array_filter($circuit['nodes'], static fn($n) => ($n['type'] ?? '') !== 'NOTE'));
        $results = [];
        $earned = 0.0;
        $total = 0.0;
        foreach ($checks as $i => $check) {
            $weight = (float) ($check['weight'] ?? 1);
            $result = self::run_dc_check($check, $circuit, $solved, $count);
            $result += [
                'id' => $check['id'] ?? 'C' . ($i + 1),
                'type' => $check['type'],
                'label' => $check['label'] ?? '',
                'weight' => $weight,
            ];
            $result['passed'] = $result['score'] >= 1.0;
            $earned += $weight * $result['score'];
            $total += $weight;
            $results[] = $result;
        }
        return [
            'fraction' => $total > 0 ? max(0.0, min(1.0, $earned / $total)) : 0.0,
            'error' => null,
            'results' => $results,
            'gates' => $count,
        ];
    }

    /**
     * Run one check on a solved DC circuit.
     *
     * @param array $check check definition
     * @param array $circuit validated DC circuit
     * @param array $solved result of dc_simulator::solve()
     * @param int $count DC component count
     * @return array ['score' => float, 'detail' => array]
     */
    private static function run_dc_check(array $check, array $circuit, array $solved, int $count): array {
        if ($check['type'] === 'max_gates') {
            $ok = $count <= $check['max'];
            return ['score' => $ok ? 1.0 : 0.0, 'detail' => ['key' => 'detail_gates', 'a' => $count . '/' . $check['max']]];
        }
        if ($check['type'] === 'allowed_gates' || $check['type'] === 'forbidden_gates') {
            $used = [];
            foreach ($circuit['nodes'] as $node) {
                if (($node['type'] ?? '') === 'NOTE') {
                    continue;
                }
                $listed = in_array($node['type'], $check['types'], true);
                if (($check['type'] === 'allowed_gates') !== $listed) {
                    $used[$node['type']] = true;
                }
            }
            $bad = implode(', ', array_keys($used));
            return [
                'score' => $used ? 0.0 : 1.0,
                'detail' => $used ? ['key' => 'detail_types_bad', 'a' => $bad] : ['key' => 'detail_types_ok', 'a' => ''],
            ];
        }
        if ($solved['status'] !== 'ok') {
            return ['score' => 0.0, 'detail' => ['key' => 'detail_dc_' . $solved['status'], 'a' => '']];
        }
        $defaulttol = isset($check['tolerance']) && is_numeric($check['tolerance']) ? (float) $check['tolerance'] : 0.01;
        $exps = $check['expectations'] ?? [];
        $passed = 0;
        // An LED that should be lit but is off has no overcurrent: that alone does not make it safe.
        $wantlit = [];
        foreach ($exps as $exp) {
            if ($exp['metric'] === 'led_lit' && (bool) $exp['expected']) {
                $wantlit[$exp['node']] = true;
            }
        }
        foreach ($exps as $exp) {
            $id = $exp['node'];
            $metric = $exp['metric'];
            $tol = isset($exp['tolerance']) && is_numeric($exp['tolerance']) ? (float) $exp['tolerance'] : $defaulttol;
            $ok = false;
            if ($metric === 'voltage' && array_key_exists($id, $solved['voltages'])) {
                $ok = abs($solved['voltages'][$id] - (float) $exp['expected']) <= $tol;
            } else if ($metric === 'current' && array_key_exists($id, $solved['currents'])) {
                $ok = abs($solved['currents'][$id] - (float) $exp['expected']) <= $tol;
            } else if ($metric === 'led_lit' && isset($solved['leds'][$id])) {
                $ok = $solved['leds'][$id]['lit'] === (bool) $exp['expected'];
            } else if ($metric === 'led_safe' && isset($solved['leds'][$id])) {
                $ok = (!$solved['leds'][$id]['overcurrent']) === (bool) $exp['expected']
                    && (!isset($wantlit[$id]) || $solved['leds'][$id]['lit']);
            }
            $passed += $ok ? 1 : 0;
        }
        $total = count($exps);
        $score = $total === 0 ? 0.0 : ($passed === $total ? 1.0 : (!empty($check['partial']) ? $passed / $total : 0.0));
        return ['score' => $score, 'detail' => ['key' => 'detail_dc_measures', 'a' => $passed . '/' . $total]];
    }

    /**
     * Run one check.
     *
     * @param array $check the check
     * @param array $circuit validated circuit
     * @param array $analysis result of circuit::analyse()
     * @return array ['score' => float, 'detail' => ['key' => string, 'a' => mixed], 'rows' => array (optional)]
     */
    private static function run_check(array $check, array $circuit, array $analysis): array {
        switch ($check['type']) {
            case 'truth_table':
                $partial = !empty($check['partial']);
                return self::run_table($check['inputs'], $check['outputs'], $check['expected'], $partial, $circuit);
            case 'boolean_expr':
                $table = expression::table($check['expr'], array_map('strval', array_keys($check['inputs'])));
                if (isset($table['error'])) {
                    return ['score' => 0.0, 'detail' => ['key' => 'detail_expression_error', 'a' => $table['error']]];
                }
                $names = array_map('strval', array_keys($check['inputs']));
                $expected = [];
                foreach ($table['rows'] as $row) {
                    $in = [];
                    foreach ($check['inputs'] as $name => $id) {
                        $in[$id] = $row['in'][(string) $name];
                    }
                    $out = [];
                    foreach ($row['out'] as $name => $value) {
                        if (isset($check['outputs'][$name])) {
                            $out[$check['outputs'][$name]] = $value;
                        }
                    }
                    $expected[] = ['in' => $in, 'out' => $out];
                }
                return self::run_table(
                    array_values($check['inputs']),
                    array_values($check['outputs']),
                    $expected,
                    !empty($check['partial']),
                    $circuit
                );
            case 'sequential_vectors':
                return self::run_sequence($check, $circuit);
            case 'max_gates':
                $ok = $analysis['gates'] <= $check['max'];
                $detail = ['key' => 'detail_gates', 'a' => $analysis['gates'] . '/' . $check['max']];
                return ['score' => $ok ? 1.0 : 0.0, 'detail' => $detail];
            case 'max_depth':
                if ($analysis['depth'] === null) {
                    return ['score' => 0.0, 'detail' => ['key' => 'detail_depth_loop', 'a' => '']];
                }
                $ok = $analysis['depth'] <= $check['max'];
                $detail = ['key' => 'detail_depth', 'a' => $analysis['depth'] . '/' . $check['max']];
                return ['score' => $ok ? 1.0 : 0.0, 'detail' => $detail];
            case 'allowed_gates':
            case 'forbidden_gates':
                return self::run_types($check, $circuit);
            default:
                $floating = $analysis['floating'];
                return [
                    'score' => $floating ? 0.0 : 1.0,
                    'detail' => $floating ? ['key' => 'detail_floating', 'a' => implode(', ', array_slice($floating, 0, 8))]
                        : ['key' => 'detail_floating_none', 'a' => ''],
                ];
        }
    }

    /**
     * Allowed or forbidden component types.
     *
     * @param array $check the check
     * @param array $circuit validated circuit
     * @return array check result
     */
    private static function run_types(array $check, array $circuit): array {
        $used = [];
        foreach (flatten::run($circuit)['circuit']['nodes'] as $node) {
            if (in_array($node['type'], circuit::NON_GATES, true)) {
                continue;
            }
            $listed = in_array($node['type'], $check['types'], true);
            if (($check['type'] === 'allowed_gates') !== $listed) {
                $used[$node['type']] = true;
            }
        }
        $bad = implode(', ', array_keys($used));
        return [
            'score' => $used ? 0.0 : 1.0,
            'detail' => $used ? ['key' => 'detail_types_bad', 'a' => $bad] : ['key' => 'detail_types_ok', 'a' => ''],
        ];
    }

    /**
     * Find the nodes a check needs: inputs must be switches or clocks, outputs LEDs.
     *
     * @param array $circuit validated circuit
     * @param string[] $inputs input node ids
     * @param string[] $outputs output node ids
     * @return string|null id of the first missing or wrong node
     */
    private static function missing_node(array $circuit, array $inputs, array $outputs): ?string {
        $types = [];
        foreach ($circuit['nodes'] as $node) {
            $types[$node['id']] = $node['type'];
        }
        foreach ($inputs as $id) {
            if (!in_array($types[$id] ?? '', ['INPUT', 'CLOCK'], true)) {
                return $id;
            }
        }
        foreach ($outputs as $id) {
            if (($types[$id] ?? '') !== 'OUTPUT') {
                return $id;
            }
        }
        return null;
    }

    /**
     * Compare the circuit with the expected rows of a truth table.
     *
     * @param string[] $inputs input node ids
     * @param string[] $outputs output node ids
     * @param array $expected expected rows ['in' => [id => 0|1], 'out' => [id => 0|1]]
     * @param bool $partial score by the share of correct rows
     * @param array $circuit validated circuit
     * @return array check result
     */
    private static function run_table(array $inputs, array $outputs, array $expected, bool $partial, array $circuit): array {
        $missing = self::missing_node($circuit, $inputs, $outputs);
        if ($missing !== null) {
            return ['score' => 0.0, 'detail' => ['key' => 'detail_missing_node', 'a' => $missing]];
        }
        $sim = new simulator($circuit);
        $rows = [];
        $passed = 0;
        foreach ($expected as $row) {
            $sim->power_up();
            foreach ($inputs as $id) {
                $sim->set_input($id, (int) ($row['in'][$id] ?? 0));
            }
            $osc = $sim->settle();
            $got = [];
            $ok = !$osc;
            foreach ($outputs as $id) {
                $got[$id] = $sim->output($id);
                $want = $row['out'][$id] ?? 0;
                $ok = $ok && $got[$id] === $want;
            }
            $passed += $ok ? 1 : 0;
            $rows[] = ['in' => $row['in'] ?? [], 'expected' => $row['out'] ?? [], 'got' => $got, 'passed' => $ok];
        }
        $total = count($expected);
        $score = $total === 0 ? 0.0 : ($passed === $total ? 1.0 : ($partial ? $passed / $total : 0.0));
        return ['score' => $score, 'detail' => ['key' => 'detail_rows', 'a' => $passed . '/' . $total], 'rows' => $rows];
    }

    /**
     * Run clocked steps and compare the expected outputs of each.
     *
     * @param array $check the check ['clock', 'outputs', 'steps' => [['set', 'clock', 'expect']]]
     * @param array $circuit validated circuit
     * @return array check result
     */
    private static function run_sequence(array $check, array $circuit): array {
        $inputs = $check['clock'] === null ? [] : [$check['clock']];
        foreach ($check['steps'] as $step) {
            $inputs = array_merge($inputs, array_map('strval', array_keys($step['set'] ?? [])));
        }
        $missing = self::missing_node($circuit, array_values(array_unique($inputs)), $check['outputs']);
        if ($missing !== null) {
            return ['score' => 0.0, 'detail' => ['key' => 'detail_missing_node', 'a' => $missing]];
        }
        $sim = new simulator($circuit);
        $sim->power_up();
        $rows = [];
        $passed = 0;
        foreach ($check['steps'] as $step) {
            foreach ($step['set'] ?? [] as $id => $v) {
                $sim->set_input((string) $id, (int) $v);
            }
            $sim->settle();
            $clock = $step['clock'] ?? null;
            if (($clock === 'pulse' || $clock === 'rise') && $check['clock'] !== null) {
                $sim->set_input($check['clock'], 1);
                $sim->settle();
            }
            if (($clock === 'pulse' || $clock === 'fall') && $check['clock'] !== null) {
                $sim->set_input($check['clock'], 0);
                $sim->settle();
            }
            $ok = true;
            $got = [];
            foreach ($step['expect'] ?? [] as $id => $want) {
                $got[$id] = $sim->output((string) $id);
                $ok = $ok && $got[$id] === $want;
            }
            $passed += $ok ? 1 : 0;
            $rows[] = ['in' => $step['set'] ?? [], 'expected' => $step['expect'] ?? [], 'got' => $got, 'passed' => $ok,
                'clock' => $clock];
        }
        $total = count($check['steps']);
        $score = $total === 0 ? 0.0 : ($passed === $total ? 1.0 : (!empty($check['partial']) ? $passed / $total : 0.0));
        return ['score' => $score, 'detail' => ['key' => 'detail_rows', 'a' => $passed . '/' . $total], 'rows' => $rows];
    }
}
