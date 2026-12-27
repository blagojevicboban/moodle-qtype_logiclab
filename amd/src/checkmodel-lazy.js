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
 * Data of the visual forms for the sequential_vectors and dc_measure checks: what the board offers, the values it gives,
 * and the check that is written into the JSON field.
 *
 * @module     qtype_logiclab/checkmodel-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {solveDc} from 'filter_logiclab/engine/dc-lazy';
import {runSteps} from 'qtype_logiclab/checks-lazy';

/** Largest number of steps, the same as in the verifier. */
export const MAX_STEPS = 256;
/** Largest number of measurements, the same as in the verifier. */
export const MAX_MEASURES = 64;

/** Tolerance of a new measurement: volts and amperes. */
const NEW_TOLERANCE = {voltage: 0.05, current: 0.001};

/**
 * Names of nodes for the teacher: the label, with the id when the label is missing or used twice.
 *
 * @param {object[]} nodes circuit nodes
 * @returns {{id: string, name: string}[]}
 */
function named(nodes) {
    const count = new Map();
    nodes.forEach((n) => count.set(n.label, (count.get(n.label) || 0) + 1));
    return nodes.map((n) => {
        const unique = n.label && count.get(n.label) === 1;
        return {id: n.id, name: unique ? n.label : [n.label, n.id].filter(Boolean).join(' ')};
    });
}

/**
 * Add the ids a saved check uses but the board does not have, so that nothing disappears silently.
 *
 * @param {{id: string, name: string}[]} list nodes of the board
 * @param {string[]} used ids used by the check
 * @returns {{id: string, name: string}[]}
 */
function withUsed(list, used) {
    const known = new Set(list.map((n) => n.id));
    return list.concat([...new Set(used)].filter((id) => !known.has(id)).map((id) => ({id, name: id})));
}

/**
 * Columns of the table of steps.
 *
 * @param {object} circuit circuit on the board
 * @param {object} form form data with clock, steps and keep (true when a saved check is edited)
 * @returns {{clocks: object[], inputs: object[], outputs: object[]}}
 */
export function columns(circuit, form) {
    const ofType = (type) => circuit.nodes.filter((n) => n.type === type);
    const used = (key) => (form.keep ? form.steps.flatMap((step) => Object.keys(step[key])) : []);
    const usedClock = form.keep && form.clock !== null ? [form.clock] : [];
    return {
        clocks: withUsed(named([...ofType('CLOCK'), ...ofType('INPUT')]), usedClock),
        inputs: withUsed(named(ofType('INPUT')), used('set')).filter((n) => n.id !== form.clock),
        outputs: withUsed(named(ofType('OUTPUT')), used('expect')),
    };
}

/**
 * Form data of a new sequence: one step that puts all switches to 0 and gives one clock pulse.
 *
 * @param {object} circuit circuit on the board
 * @returns {object}
 */
export function newSequence(circuit) {
    const clock = circuit.nodes.find((n) => n.type === 'CLOCK');
    const inputs = circuit.nodes.filter((n) => n.type === 'INPUT');
    return {
        keep: false, label: '', clock: clock ? clock.id : null,
        steps: [{set: Object.fromEntries(inputs.map((n) => [n.id, 0])), clock: clock ? 'pulse' : '', expect: {}}],
    };
}

/**
 * Form data of a saved sequential_vectors check.
 *
 * @param {object} check saved check
 * @returns {object}
 */
export function sequenceOf(check) {
    return {
        keep: true, label: check.label || '', clock: check.clock ?? null,
        steps: (check.steps || []).map((step) => ({set: {...step.set}, clock: step.clock || '', expect: {...step.expect}})),
    };
}

/**
 * The sequential_vectors check of the form data.
 *
 * @param {object} circuit circuit on the board
 * @param {object} form form data
 * @returns {object|null} null when no output is checked
 */
export function sequenceCheck(circuit, form) {
    const cols = columns(circuit, form);
    const clock = cols.clocks.some((n) => n.id === form.clock) ? form.clock : null;
    const pick = (values, list) => Object.fromEntries(list.filter((n) => n.id in values).map((n) => [n.id, values[n.id]]));
    const steps = form.steps.map((step) => ({
        set: pick(step.set, cols.inputs),
        ...(clock !== null && step.clock ? {clock: step.clock} : {}),
        expect: pick(step.expect, cols.outputs),
    }));
    const outputs = cols.outputs.map((n) => n.id).filter((id) => steps.some((step) => id in step.expect));
    return outputs.length ? {type: 'sequential_vectors', label: form.label, clock, outputs, steps} : null;
}

/**
 * Write the outputs of the circuit on the board into the expected values of all steps.
 *
 * @param {object} circuit valid circuit on the board
 * @param {object} form form data, changed in place
 * @returns {boolean} false when the board does not have the nodes of the steps
 */
export function fillSequence(circuit, form) {
    const cols = columns(circuit, form);
    const known = (values) => Object.fromEntries(cols.inputs.filter((n) => n.id in values).map((n) => [n.id, values[n.id]]));
    const steps = form.steps.map((step) => ({set: known(step.set), clock: step.clock}));
    const got = runSteps(circuit, form.clock, steps, cols.outputs.map((n) => n.id));
    if (!got) {
        return false;
    }
    form.steps.forEach((step, i) => {
        step.expect = got[i];
    });
    return true;
}

/**
 * Components of a DC circuit that can be measured.
 *
 * @param {object} circuit circuit on the board
 * @param {object[]} [rows] rows of a saved check, whose nodes are kept
 * @returns {{id: string, name: string, type: string}[]}
 */
export function measurable(circuit, rows = []) {
    const nodes = circuit.nodes.filter((n) => n.type.startsWith('DC_') && n.type !== 'DC_GROUND');
    const types = new Map(nodes.map((n) => [n.id, n.type]));
    return withUsed(named(nodes), rows.map((row) => row.node)).map((n) => ({...n, type: types.get(n.id) || ''}));
}

/**
 * Metrics of a component; the ones of an LED also for a node the board does not have.
 *
 * @param {string} type component type
 * @returns {string[]}
 */
export function metricsOf(type) {
    return type === 'DC_LED' || type === '' ? ['voltage', 'current', 'led_lit', 'led_safe'] : ['voltage', 'current'];
}

/**
 * Is the metric answered with yes or no?
 *
 * @param {string} metric metric name
 * @returns {boolean}
 */
export function isYesNo(metric) {
    return metric === 'led_lit' || metric === 'led_safe';
}

/**
 * Put the value measured on the board into a row.
 *
 * @param {object} solved result of solveDc()
 * @param {object} row row with node and metric, changed in place
 */
function measure(solved, row) {
    const led = solved.leds[row.node];
    if (isYesNo(row.metric)) {
        if (led) {
            row.expected = row.metric === 'led_lit' ? led.lit : !led.overcurrent;
        }
        return;
    }
    const values = row.metric === 'voltage' ? solved.voltages : solved.currents;
    if (row.node in values) {
        row.expected = values[row.node];
    }
}

/**
 * Write the values measured on the board into the rows.
 *
 * @param {object} circuit valid DC circuit on the board
 * @param {object[]} rows rows, changed in place
 * @returns {boolean} false when the circuit cannot be solved
 */
export function fillMeasures(circuit, rows) {
    const solved = solveDc(circuit);
    if (solved.status !== 'ok') {
        return false;
    }
    rows.forEach((row) => measure(solved, row));
    return true;
}

/**
 * A row for a component and a metric, with the value on the board and a usual tolerance.
 *
 * @param {object} circuit valid DC circuit on the board
 * @param {string} node component id
 * @param {string} metric metric name
 * @returns {object}
 */
export function newMeasure(circuit, node, metric) {
    const row = {node, metric, expected: isYesNo(metric) ? true : null, tolerance: NEW_TOLERANCE[metric] ?? null};
    fillMeasures(circuit, [row]);
    return row;
}

/**
 * Form data of a saved dc_measure check.
 *
 * @param {object} check saved check
 * @returns {object}
 */
export function measuresOf(check) {
    return {
        label: check.label || '',
        rows: (check.expectations || []).map((exp) => ({
            node: exp.node, metric: exp.metric,
            expected: isYesNo(exp.metric) ? Boolean(exp.expected) : Number(exp.expected),
            tolerance: exp.tolerance ?? check.tolerance ?? null,
        })),
    };
}

/**
 * The dc_measure check of the form data.
 *
 * @param {object} form form data with label and rows
 * @returns {object|null} null when there is no row or a value is missing
 */
export function measureCheck(form) {
    const bad = (row) => !row.node || (!isYesNo(row.metric) && !Number.isFinite(row.expected));
    if (!form.rows.length || form.rows.some(bad)) {
        return null;
    }
    return {
        type: 'dc_measure', label: form.label,
        expectations: form.rows.map((row) => ({
            node: row.node, metric: row.metric, expected: row.expected,
            ...(!isYesNo(row.metric) && Number.isFinite(row.tolerance) ? {tolerance: Math.abs(row.tolerance)} : {}),
        })),
    };
}

/**
 * Text of a value in the form: currents are shown in milliamperes.
 *
 * @param {number|null} value volts or amperes
 * @param {string} metric metric name
 * @returns {string}
 */
export function toField(value, metric) {
    if (!Number.isFinite(value)) {
        return '';
    }
    return String(Number((metric === 'current' ? value * 1000 : value).toPrecision(12)));
}

/**
 * Value of a number field of the form.
 *
 * @param {string} text text of the field
 * @param {string} metric metric name
 * @returns {number|null} volts or amperes, null when empty or not a number
 */
export function fromField(text, metric) {
    const value = Number(text);
    if (text.trim() === '' || !Number.isFinite(value)) {
        return null;
    }
    return metric === 'current' ? Number((value / 1000).toPrecision(12)) : value;
}
