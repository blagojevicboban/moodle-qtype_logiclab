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
 * Runs the checks of a question on a circuit in the browser, for the Test checks button of the editing form.
 *
 * It follows classes/local/verifier.php step by step, so the teacher sees the result the server would give. The grade of
 * a student is always computed by the server.
 *
 * @module     qtype_logiclab/checks-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {validate, analyse} from 'filter_logiclab/engine/circuit-lazy';
import {isDcCircuit, validateDc, solveDc} from 'filter_logiclab/engine/dc-lazy';
import {expressionTable} from 'filter_logiclab/engine/expression-lazy';
import {flatten} from 'filter_logiclab/engine/flatten-lazy';
import {NON_GATES} from 'filter_logiclab/engine/gates-lazy';
import {Simulator} from 'filter_logiclab/engine/simulator-lazy';

/**
 * Score of a check from the number of correct rows.
 *
 * @param {number} passed correct rows
 * @param {number} total all rows
 * @param {boolean} partial give a share of the points
 * @returns {number} 0 to 1
 */
function share(passed, total, partial) {
    if (total === 0) {
        return 0;
    }
    if (passed === total) {
        return 1;
    }
    return partial ? passed / total : 0;
}

/**
 * Do the nodes a check needs exist: switches or clocks as inputs, LEDs as outputs?
 *
 * @param {object} circuit valid circuit
 * @param {string[]} inputs input node ids
 * @param {string[]} outputs output node ids
 * @returns {boolean}
 */
function hasNodes(circuit, inputs, outputs) {
    const types = new Map(circuit.nodes.map((n) => [n.id, n.type]));
    return inputs.every((id) => ['INPUT', 'CLOCK'].includes(types.get(id))) &&
        outputs.every((id) => types.get(id) === 'OUTPUT');
}

/**
 * Compare the circuit with the expected rows of a truth table.
 *
 * @param {object} circuit valid circuit
 * @param {string[]} inputs input node ids
 * @param {string[]} outputs output node ids
 * @param {object[]} expected rows with in and out
 * @param {boolean} partial give a share of the points
 * @returns {number} 0 to 1
 */
function tableScore(circuit, inputs, outputs, expected, partial) {
    if (!hasNodes(circuit, inputs, outputs)) {
        return 0;
    }
    const sim = new Simulator(circuit);
    const passed = expected.filter((row) => {
        const rowIn = row.in || {};
        const rowOut = row.out || {};
        sim.powerUp();
        inputs.forEach((id) => sim.setInput(id, Number(rowIn[id] ?? 0)));
        const oscillates = sim.settle();
        return !oscillates && outputs.every((id) => sim.output(id) === (rowOut[id] ?? 0));
    }).length;
    return share(passed, expected.length, partial);
}

/**
 * Score of a boolean_expr check.
 *
 * @param {object} circuit valid circuit
 * @param {object} check check definition
 * @returns {number} 0 to 1
 */
function expressionScore(circuit, check) {
    const inputs = check.inputs || {};
    const outputs = check.outputs || {};
    const table = expressionTable(check.expr || '', Object.keys(inputs));
    if (table.error) {
        return 0;
    }
    const byId = (names, values) => Object.fromEntries(Object.entries(names)
        .filter(([name]) => name in values).map(([name, id]) => [id, values[name]]));
    const expected = table.rows.map((row) => ({'in': byId(inputs, row.in), 'out': byId(outputs, row.out)}));
    return tableScore(circuit, Object.values(inputs), Object.values(outputs), expected, Boolean(check.partial));
}

/**
 * Run the steps of a sequential_vectors check.
 *
 * @param {object} circuit valid circuit
 * @param {string|null} clock id of the clock node
 * @param {object[]} steps steps with set and clock
 * @param {string[]} outputs ids of the LEDs to read
 * @returns {object[]|null} values of the LEDs by id after every step, null when a node is missing
 */
export function runSteps(circuit, clock, steps, outputs) {
    const inputs = steps.flatMap((step) => Object.keys(step.set || {})).concat(clock === null ? [] : [clock]);
    if (!hasNodes(circuit, inputs, outputs)) {
        return null;
    }
    const sim = new Simulator(circuit);
    const setClock = (value) => {
        sim.setInput(clock, value);
        sim.settle();
    };
    return steps.map((step) => {
        Object.entries(step.set || {}).forEach(([id, value]) => sim.setInput(id, Number(value)));
        sim.settle();
        if (clock !== null && ['pulse', 'rise'].includes(step.clock)) {
            setClock(1);
        }
        if (clock !== null && ['pulse', 'fall'].includes(step.clock)) {
            setClock(0);
        }
        return Object.fromEntries(outputs.map((id) => [id, sim.output(id)]));
    });
}

/**
 * Score of a sequential_vectors check: clocked steps, each with its expected outputs.
 *
 * @param {object} circuit valid circuit
 * @param {object} check check definition
 * @returns {number} 0 to 1
 */
function sequenceScore(circuit, check) {
    const steps = check.steps || [];
    const watched = steps.flatMap((step) => Object.keys(step.expect || {})).concat(check.outputs || []);
    const got = runSteps(circuit, check.clock ?? null, steps, [...new Set(watched)]);
    if (!got) {
        return 0;
    }
    const passed = steps.filter((step, i) => Object.entries(step.expect || {}).every(([id, want]) => got[i][id] === want)).length;
    return share(passed, steps.length, Boolean(check.partial));
}

/**
 * Do the used component types respect an allowed_gates or forbidden_gates check?
 *
 * @param {string[]} used component types
 * @param {object} check check definition
 * @returns {boolean}
 */
function typesOk(used, check) {
    const listed = check.types || [];
    return used.every((type) => listed.includes(type) === (check.type === 'allowed_gates'));
}

/**
 * Is one expectation of a dc_measure check met?
 *
 * @param {object} solved result of solveDc()
 * @param {object} exp expectation with node, metric and expected
 * @param {number} tolerance used when the expectation has none
 * @param {string[]} wantLit ids of the LEDs that should be lit; one that is off is not safe either
 * @returns {boolean}
 */
function measureOk(solved, exp, tolerance, wantLit) {
    const near = (values) => exp.node in values &&
        Math.abs(values[exp.node] - Number(exp.expected)) <= Number(exp.tolerance ?? tolerance);
    const led = solved.leds[exp.node];
    switch (exp.metric) {
        case 'voltage': return near(solved.voltages);
        case 'current': return near(solved.currents);
        case 'led_lit': return Boolean(led) && led.lit === Boolean(exp.expected);
        case 'led_safe': return Boolean(led) && !led.overcurrent === Boolean(exp.expected) &&
            (led.lit || !wantLit.includes(exp.node));
        default: return false;
    }
}

/**
 * Score of one check on a DC circuit.
 *
 * @param {object} circuit valid DC circuit
 * @param {object} check check definition
 * @returns {number} 0 to 1
 */
function dcScore(circuit, check) {
    const types = circuit.nodes.map((n) => n.type).filter((type) => type !== 'NOTE');
    if (check.type === 'max_gates') {
        return types.length <= check.max ? 1 : 0;
    }
    if (check.type === 'allowed_gates' || check.type === 'forbidden_gates') {
        return typesOk(types, check) ? 1 : 0;
    }
    const solved = solveDc(circuit);
    if (solved.status !== 'ok') {
        return 0;
    }
    const expectations = check.expectations || [];
    const wantLit = expectations.filter((exp) => exp.metric === 'led_lit' && exp.expected).map((exp) => exp.node);
    const passed = expectations.filter((exp) => measureOk(solved, exp, check.tolerance ?? 0.01, wantLit)).length;
    return share(passed, expectations.length, Boolean(check.partial));
}

/**
 * Score of one check on a digital circuit.
 *
 * @param {object} circuit valid circuit
 * @param {object} check check definition
 * @returns {number} 0 to 1
 */
function digitalScore(circuit, check) {
    const info = analyse(circuit);
    const partial = Boolean(check.partial);
    switch (check.type) {
        case 'truth_table':
            return tableScore(circuit, check.inputs || [], check.outputs || [], check.expected || [], partial);
        case 'boolean_expr': return expressionScore(circuit, check);
        case 'sequential_vectors': return sequenceScore(circuit, check);
        case 'max_gates': return info.gates <= check.max ? 1 : 0;
        case 'max_depth': return info.depth !== null && info.depth <= check.max ? 1 : 0;
        case 'allowed_gates':
        case 'forbidden_gates': {
            const types = flatten(circuit).circuit.nodes.map((n) => n.type).filter((type) => !NON_GATES.includes(type));
            return typesOk(types, check) ? 1 : 0;
        }
        case 'no_floating_inputs': return info.floating.length === 0 ? 1 : 0;
        default: return 0;
    }
}

/** Checks of what a digital circuit does; the others only limit how it is built. */
const BEHAVIOUR = ['truth_table', 'boolean_expr', 'sequential_vectors'];

/**
 * Does a digital circuit without gates only keep the limits, and nothing of what the question asks for? Then the limits
 * earn no points, the same as in the verifier.
 *
 * @param {object} circuit valid digital circuit
 * @param {object[]} checks list of check definitions
 * @param {number[]} scores scores of the checks
 * @returns {boolean}
 */
function onlyLimits(circuit, checks, scores) {
    const behaviour = scores.filter((score, i) => BEHAVIOUR.includes(checks[i].type));
    return behaviour.length > 0 && Math.max(...behaviour) === 0 && analyse(circuit).gates === 0;
}

/**
 * Run all checks on a circuit.
 *
 * @param {object} circuit current circuit
 * @param {object[]} checks list of check definitions
 * @returns {{passed: number, total: number, percent: number, results: object[]}}
 */
export function evaluateChecks(circuit, checks) {
    const dc = isDcCircuit(circuit);
    const valid = (dc ? validateDc(circuit) : validate(circuit)) === null;
    const scoreOf = dc ? dcScore : digitalScore;
    let scores = checks.map((check) => (valid ? scoreOf(circuit, check) : 0));
    if (valid && !dc && onlyLimits(circuit, checks, scores)) {
        scores = scores.map(() => 0);
    }
    const results = checks.map((check, i) => {
        const score = scores[i];
        return {type: check.type, label: check.label || '', weight: Number(check.weight ?? 1), score, passed: score >= 1};
    });
    const total = results.reduce((sum, r) => sum + r.weight, 0);
    const earned = results.reduce((sum, r) => sum + r.weight * r.score, 0);
    return {
        passed: results.filter((r) => r.passed).length,
        total: results.length,
        percent: total > 0 ? Math.round((earned / total) * 100) : 0,
        results,
    };
}
