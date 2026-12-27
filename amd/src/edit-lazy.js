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
 * Question builder of qtype_logiclab on the editing form: a circuit board with locking, the allowed components,
 * a visual component picker, test checks preview and a test builder. The JSON fields of the form stay the source of truth.
 *
 * @module     qtype_logiclab/edit-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Templates from 'core/templates';
import {get_strings as getStrings} from 'core/str';
import {Workspace} from 'filter_logiclab/ui/workspace-lazy';
import {load} from 'filter_logiclab/ui/langload';
import {t as filterString} from 'filter_logiclab/ui/strings-lazy';
import {validate, analyse} from 'filter_logiclab/engine/circuit-lazy';
import {isDcCircuit, validateDc, solveDc, DC_TYPES} from 'filter_logiclab/engine/dc-lazy';
import {autoLayout} from 'filter_logiclab/ui/layout-lazy';
import {expressionTable} from 'filter_logiclab/engine/expression-lazy';
import {buildTable} from 'filter_logiclab/engine/analyzer-lazy';
import {Simulator} from 'filter_logiclab/engine/simulator-lazy';

const STRUCTURAL = [
    {value: 'max_gates', number: true},
    {value: 'max_depth', number: true},
    {value: 'allowed_gates', number: false},
    {value: 'forbidden_gates', number: false},
    {value: 'no_floating_inputs', number: false},
];
const PICKER_TYPES = [
    'INPUT', 'CLOCK', 'OUTPUT', 'SEVEN_SEG', 'CONST_0', 'CONST_1',
    'AND', 'OR', 'NOT', 'NAND', 'NOR', 'XOR', 'XNOR', 'BUFFER', 'TRISTATE', 'JUNCTION',
    'SR_LATCH', 'D_FF', 'T_FF', 'JK_FF', 'BUS_INPUT', 'BUS_OUTPUT', 'SPLITTER', 'MERGER',
    'ALU', 'RAM', 'ROM', ...DC_TYPES,
];
const KEYS = [
    'check_truth_table', 'check_boolean_expr', 'check_sequential_vectors', 'check_max_gates', 'check_max_depth',
    'check_allowed_gates', 'check_forbidden_gates', 'check_no_floating_inputs', 'check_dc_measure',
    'builder_error_expr', 'builder_error_table', 'builder_error_labels', 'builder_error_number',
    'builder_test_pass', 'builder_test_fail', 'builder_test_summary',
];

/**
 * Validate a digital or DC circuit; returns null when valid.
 *
 * @param {object} circuit parsed circuit
 * @returns {string|null}
 */
export function validateCircuit(circuit) {
    if (!circuit || typeof circuit !== 'object') {
        return 'schema';
    }
    return isDcCircuit(circuit) ? validateDc(circuit) : validate(circuit);
}

/**
 * Parse a JSON field; the fallback is returned for empty or invalid text.
 *
 * @param {string} text JSON text
 * @param {*} fallback value to use
 * @returns {*}
 */
export function parseOr(text, fallback) {
    try {
        return text.trim() === '' ? fallback : JSON.parse(text);
    } catch (e) {
        return fallback;
    }
}

/**
 * Evaluate a structural check (max_gates, max_depth, allowed_gates, forbidden_gates, no_floating_inputs).
 *
 * @param {object} circuit current circuit
 * @param {object} check check definition
 * @param {boolean} dcMode whether circuit is DC mode
 * @returns {boolean|null} pass/fail or null if not a structural check
 */
function evalStructuralCheck(circuit, check, dcMode) {
    if (check.type === 'max_gates') {
        const gates = dcMode ? circuit.nodes.length : analyse(circuit).gates;
        return gates <= Number(check.max);
    }
    if (check.type === 'max_depth') {
        const info = dcMode ? null : analyse(circuit);
        return Boolean(info && info.depth !== null && info.depth <= Number(check.max));
    }
    if (check.type === 'allowed_gates') {
        const allowed = new Set(check.types || []);
        return circuit.nodes.every((n) => allowed.has(n.type));
    }
    if (check.type === 'forbidden_gates') {
        const forbidden = new Set(check.types || []);
        return circuit.nodes.every((n) => !forbidden.has(n.type));
    }
    if (check.type === 'no_floating_inputs') {
        return dcMode || analyse(circuit).floating.length === 0;
    }
    return null;
}

/**
 * Evaluate a functional check (truth_table, boolean_expr, dc_measure).
 *
 * @param {object} circuit current circuit
 * @param {object} check check definition
 * @param {boolean} dcMode whether circuit is DC mode
 * @returns {boolean}
 */
function evalFunctionalCheck(circuit, check, dcMode) {
    if (check.type === 'truth_table') {
        const sim = new Simulator(circuit);
        const rows = check.expected || [];
        return rows.length > 0 && rows.every((row) => {
            sim.reset();
            Object.entries(row.in || {}).forEach(([id, val]) => sim.setInput(id, val));
            sim.settle();
            return Object.entries(row.out || {}).every(([id, val]) => sim.output(id) === val);
        });
    }
    if (check.type === 'boolean_expr') {
        const inputs = check.inputs || {};
        const outputs = check.outputs || {};
        const table = expressionTable(check.expr || '', Object.keys(inputs));
        if (table.error || !table.rows) {
            return false;
        }
        const sim = new Simulator(circuit);
        return table.rows.every((row) => {
            sim.reset();
            Object.entries(inputs).forEach(([name, id]) => sim.setInput(id, row.in[name]));
            sim.settle();
            return Object.entries(outputs).every(([name, id]) => sim.output(id) === row.out[name]);
        });
    }
    if (check.type === 'dc_measure' && dcMode) {
        const sol = solveDc(circuit);
        const measures = check.measures || [];
        return Boolean(sol && !sol.error && measures.length > 0 && measures.every((m) => {
            const actual = m.kind === 'current' ? sol.branchCurrents[m.node] : sol.voltages[m.node];
            return typeof actual === 'number' && Math.abs(actual - Number(m.expected)) <= Number(m.tolerance ?? 0.05);
        }));
    }
    return false;
}

/**
 * Evaluate one check against the given circuit locally for quick teacher feedback.
 *
 * @param {object} circuit current circuit
 * @param {object} check check definition
 * @returns {{passed: boolean, label: string, weight: number}}
 */
function evalOneCheck(circuit, check) {
    const weight = Number(check.weight) || 1;
    const label = check.label || check.type || '';
    const dcMode = isDcCircuit(circuit);
    const structural = evalStructuralCheck(circuit, check, dcMode);
    const passed = structural !== null ? structural : evalFunctionalCheck(circuit, check, dcMode);
    return {passed, label, weight};
}

/**
 * Evaluate all checks against a circuit and return summary + per-check results.
 *
 * @param {object} circuit current circuit
 * @param {object[]} checks list of check definitions
 * @returns {{passed: number, total: number, percent: number, results: object[]}}
 */
export function evaluateChecks(circuit, checks) {
    const results = checks.map((c) => evalOneCheck(circuit, c));
    const totalWeight = results.reduce((sum, r) => sum + r.weight, 0);
    const earned = results.reduce((sum, r) => sum + (r.passed ? r.weight : 0), 0);
    const passed = results.filter((r) => r.passed).length;
    const percent = totalWeight > 0 ? Math.round((earned / totalWeight) * 100) : 0;
    return {passed, total: results.length, percent, results};
}

/**
 * Mount the builder on the editing form.
 */
export async function init() {
    const host = document.getElementById('qtype-logiclab-builder');
    const startEl = document.getElementById('id_startcircuit');
    const checksEl = document.getElementById('id_checks');
    if (!host || !startEl || !checksEl) {
        return;
    }
    await load();
    const texts = {};
    (await getStrings(KEYS.map((key) => ({key, component: 'qtype_logiclab'})))).forEach((text, i) => {
        texts[KEYS[i]] = text;
    });
    const uniq = Math.random().toString(36).slice(2, 8);
    const {html, js} = await Templates.renderForPromise('qtype_logiclab/builder', {
        uniq,
        structural: STRUCTURAL.map((s) => ({value: s.value, number: s.number, label: texts['check_' + s.value]})),
        pickerTypes: PICKER_TYPES.map((type) => ({type, label: filterString('type_' + type) || type})),
    });
    Templates.replaceNodeContents(host, html, js);
    const q = (selector) => host.querySelector(selector);

    let checks = parseOr(checksEl.value, []);
    if (!Array.isArray(checks)) {
        checks = [];
    }
    let start = parseOr(startEl.value, null);
    if (!start || validateCircuit(start) !== null) {
        start = {schema: 'logiclab-v1', nodes: [], wires: []};
    } else if (!start.nodes.every((n) => Number.isInteger(n.x) && Number.isInteger(n.y))) {
        start = autoLayout(start);
    }

    const workspace = new Workspace(q('[data-region="board"]'), {
        circuit: start,
        lockable: true,
        showPresets: true,
        onChange: (circuit) => {
            startEl.value = JSON.stringify(circuit, null, 1);
        },
    });
    await workspace.ready;

    const allowedInput = q('[data-field="allowed"]');
    const syncPickerFromInput = () => {
        const selected = new Set(allowedInput.value.split(',').map((s) => s.trim().toUpperCase()).filter(Boolean));
        host.querySelectorAll('[data-action="pick-allowed"]').forEach((cb) => {
            cb.checked = selected.has(cb.value);
        });
    };
    const allowed = start.constraints && start.constraints.allowedTypes;
    allowedInput.value = Array.isArray(allowed) ? allowed.join(', ') : '';
    syncPickerFromInput();

    const showError = (message) => {
        const box = q('[data-region="builder-error"]');
        box.textContent = message;
        box.classList.toggle('d-none', message === '');
    };
    const renderTestResults = (summary) => {
        const box = q('[data-region="test-results"]');
        if (!box) {
            return;
        }
        box.replaceChildren();
        if (!summary) {
            box.classList.add('d-none');
            return;
        }
        box.classList.remove('d-none');
        const head = document.createElement('div');
        head.className = 'font-weight-bold mb-1';
        head.textContent = texts.builder_test_summary
            .replace('{$a->passed}', String(summary.passed))
            .replace('{$a->total}', String(summary.total))
            .replace('{$a->percent}', String(summary.percent));
        box.appendChild(head);
        const list = document.createElement('ul');
        list.className = 'mb-0 pl-3';
        summary.results.forEach((res) => {
            const li = document.createElement('li');
            const badge = document.createElement('span');
            badge.className = res.passed ? 'badge badge-success mr-1' : 'badge badge-danger mr-1';
            badge.textContent = res.passed ? texts.builder_test_pass : texts.builder_test_fail;
            li.appendChild(badge);
            li.appendChild(document.createTextNode(res.label));
            list.appendChild(li);
        });
        box.appendChild(list);
    };
    const renderChecks = async() => {
        checksEl.value = JSON.stringify(checks, null, 1);
        const context = {
            hasChecks: checks.length > 0,
            checks: checks.map((c, index) => ({
                index,
                typeLabel: texts['check_' + c.type] || c.type,
                label: c.label || (c.param !== undefined ? String(c.param) : ''),
                weight: c.weight || 1,
            })),
        };
        const rendered = await Templates.renderForPromise('qtype_logiclab/checklist', context);
        Templates.replaceNodeContents(q('[data-region="checklist"]'), rendered.html, rendered.js);
    };
    const nextId = () => 'C' + (checks.reduce((max, c) => Math.max(max, Number((c.id || '').slice(1)) || 0), 0) + 1);
    const common = () => ({
        id: nextId(),
        weight: Math.max(1, Number(q('[data-field="weight"]').value) || 1),
        ...(q('[data-field="partial"]').checked ? {partial: true} : {}),
    });
    const labels = (circuit) => {
        const result = {inputs: {}, outputs: {}};
        for (const node of circuit.nodes) {
            if (node.type !== 'INPUT' && node.type !== 'OUTPUT') {
                continue;
            }
            const taken = node.label in result.inputs || node.label in result.outputs;
            if (!/^[A-Za-z_][A-Za-z0-9_]*$/.test(node.label || '') || taken) {
                return null;
            }
            (node.type === 'INPUT' ? result.inputs : result.outputs)[node.label] = node.id;
        }
        return result;
    };

    host.addEventListener('click', (e) => {
        const button = e.target.closest('[data-action]');
        if (!button) {
            return;
        }
        showError('');
        const circuit = workspace.getCircuit();
        if (button.dataset.action === 'remove-check') {
            checks.splice(Number(button.dataset.index), 1);
        } else if (button.dataset.action === 'test-checks') {
            renderTestResults(evaluateChecks(circuit, checks));
            return;
        } else if (button.dataset.action === 'add-expr') {
            const text = q('[data-field="expr"]').value;
            const names = labels(circuit);
            if (!names) {
                showError(texts.builder_error_labels);
                return;
            }
            const table = expressionTable(text, Object.keys(names.inputs));
            const parsedOutputs = table.rows ? Object.keys(table.rows[0].out) : [];
            if (table.error) {
                showError(texts.builder_error_expr.replace('{$a}', table.error));
                return;
            }
            if (parsedOutputs.some((name) => !(name in names.outputs))) {
                showError(texts.builder_error_labels);
                return;
            }
            checks.push({
                ...common(), type: 'boolean_expr', label: text.replace(/\s+/g, ' ').trim(), expr: text, inputs: names.inputs,
                outputs: Object.fromEntries(parsedOutputs.map((name) => [name, names.outputs[name]])),
            });
        } else if (button.dataset.action === 'add-table') {
            const table = buildTable(circuit);
            if (!table || table.rows.some((r) => r.outs.includes('X') || r.outs.includes('Z'))) {
                showError(texts.builder_error_table);
                return;
            }
            checks.push({
                ...common(), type: 'truth_table', label: table.outputs.map((o) => o.label).join(', '),
                inputs: table.inputs.map((i) => i.id), outputs: table.outputs.map((o) => o.id),
                expected: table.rows.map((row) => ({
                    'in': Object.fromEntries(table.inputs.map((input, i) => [input.id, row.bits[i]])),
                    'out': Object.fromEntries(table.outputs.map((output, i) => [output.id, row.outs[i]])),
                })),
            });
        } else if (button.dataset.action === 'add-structural') {
            const type = q('[data-field="structural"]').value;
            const param = q('[data-field="param"]').value.trim();
            const spec = STRUCTURAL.find((s) => s.value === type);
            const check = {...common(), type, label: param};
            if (spec.number) {
                if (!/^\d+$/.test(param)) {
                    showError(texts.builder_error_number);
                    return;
                }
                check.max = Number(param);
            } else if (type !== 'no_floating_inputs') {
                check.types = param.split(',').map((s) => s.trim()).filter((s) => s !== '');
            }
            checks.push(check);
        } else {
            return;
        }
        renderChecks();
    });
    host.addEventListener('change', (e) => {
        if (e.target.matches('[data-field="allowed"]')) {
            const list = e.target.value.split(',').map((s) => s.trim().toUpperCase()).filter(Boolean);
            workspace.setAllowedTypes(list);
            syncPickerFromInput();
        } else if (e.target.matches('[data-action="pick-allowed"]')) {
            const list = Array.from(host.querySelectorAll('[data-action="pick-allowed"]:checked')).map((cb) => cb.value);
            allowedInput.value = list.join(', ');
            workspace.setAllowedTypes(list);
        }
    });
    startEl.addEventListener('change', () => {
        const circuit = parseOr(startEl.value, null);
        if (circuit && validateCircuit(circuit) === null) {
            const placed = circuit.nodes.every((n) => Number.isInteger(n.x) && Number.isInteger(n.y));
            workspace.load(placed ? circuit : autoLayout(circuit));
        }
    });
    checksEl.addEventListener('change', () => {
        const parsed = parseOr(checksEl.value, null);
        if (Array.isArray(parsed)) {
            checks = parsed;
            renderChecks();
        }
    });
    await renderChecks();
}
