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
 * Question builder of qtype_logiclab on the editing form: a circuit board with locking, the allowed components and a
 * test builder that adds checks. The JSON fields of the form stay the source of truth and follow every change.
 *
 * @module     qtype_logiclab/edit
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Templates from 'core/templates';
import {get_strings as getStrings} from 'core/str';
import {Workspace} from 'filter_logiclab/ui/workspace';
import {load} from 'filter_logiclab/ui/langload';
import {validate} from 'filter_logiclab/engine/circuit';
import {autoLayout} from 'filter_logiclab/ui/layout';
import {expressionTable} from 'filter_logiclab/engine/expression';
import {buildTable} from 'filter_logiclab/engine/analyzer';

const STRUCTURAL = [
    {value: 'max_gates', number: true},
    {value: 'max_depth', number: true},
    {value: 'allowed_gates', number: false},
    {value: 'forbidden_gates', number: false},
    {value: 'no_floating_inputs', number: false},
];
const KEYS = ['check_truth_table', 'check_boolean_expr', 'check_sequential_vectors', 'check_max_gates', 'check_max_depth',
    'check_allowed_gates', 'check_forbidden_gates', 'check_no_floating_inputs', 'builder_error_expr', 'builder_error_table',
    'builder_error_labels', 'builder_error_number'];

/**
 * Parse a JSON field; the fallback is returned for empty or invalid text.
 *
 * @param {string} text JSON text
 * @param {*} fallback value to use
 * @returns {*}
 */
function parseOr(text, fallback) {
    try {
        return text.trim() === '' ? fallback : JSON.parse(text);
    } catch (e) {
        return fallback;
    }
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
    });
    Templates.replaceNodeContents(host, html, js);
    const q = (selector) => host.querySelector(selector);

    let checks = parseOr(checksEl.value, []);
    if (!Array.isArray(checks)) {
        checks = [];
    }
    let start = parseOr(startEl.value, null);
    if (!start || validate(start) !== null) {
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
    const allowed = start.constraints && start.constraints.allowedTypes;
    q('[data-field="allowed"]').value = Array.isArray(allowed) ? allowed.join(', ') : '';

    const showError = (message) => {
        const box = q('[data-region="builder-error"]');
        box.textContent = message;
        box.classList.toggle('d-none', message === '');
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
    /**
     * Labels of the switches and LEDs of the circuit on the board; null when a label is missing or repeated.
     *
     * @param {object} circuit circuit
     * @returns {{inputs: object, outputs: object}|null}
     */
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
            workspace.setAllowedTypes(e.target.value.split(',').map((s) => s.trim().toUpperCase()).filter((s) => s !== ''));
        }
    });
    startEl.addEventListener('change', () => {
        const circuit = parseOr(startEl.value, null);
        if (circuit && validate(circuit) === null) {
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
