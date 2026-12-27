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
 * Tests of the data of the visual forms for the sequential_vectors and dc_measure checks.
 * Run: node --import ./tests/register.mjs --test tests/checkmodel.test.mjs
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {test} from 'node:test';
import assert from 'node:assert/strict';
import {evaluateChecks} from '../amd/src/checks-lazy.js';
import * as model from '../amd/src/checkmodel-lazy.js';

const wires = (...pairs) => pairs.map(([from, to], i) => ({id: 'w' + i, from, to}));
const dff = () => ({schema: 'logiclab-v1', nodes: [
    {id: 'd', type: 'INPUT', label: 'D'}, {id: 'clk', type: 'CLOCK', label: 'CLK'},
    {id: 'ff', type: 'D_FF', props: {init: 0}}, {id: 'q', type: 'OUTPUT', label: 'Q'},
], wires: wires(['d:out', 'ff:D'], ['clk:out', 'ff:CLK'], ['ff:Q', 'q:in'])});
const led = () => ({schema: 'logiclab-v1', meta: {mode: 'dc'}, nodes: [
    {id: 'v1', type: 'DC_SOURCE', label: 'V1', props: {voltage: 5}}, {id: 'gnd', type: 'DC_GROUND'},
    {id: 'r1', type: 'DC_RESISTOR', label: 'R', props: {resistance: 220}}, {id: 'd1', type: 'DC_LED', label: 'R'},
], wires: wires(['v1:p', 'r1:a'], ['r1:b', 'd1:a'], ['d1:k', 'gnd:gnd'], ['v1:n', 'gnd:gnd'])});
const passes = (circuit, check) => evaluateChecks(circuit, [check]).results[0].passed;

test('a sequence filled from the board passes on that board and survives editing', () => {
    const circuit = dff();
    const form = model.newSequence(circuit);
    assert.equal(form.clock, 'clk');
    form.steps[0].set.d = 1;
    form.steps.push({set: {d: 0}, clock: '', expect: {}}, {set: {}, clock: 'rise', expect: {}});
    assert.equal(model.sequenceCheck(circuit, form), null);
    assert.equal(model.fillSequence(circuit, form), true);
    const check = model.sequenceCheck(circuit, form);
    assert.deepEqual(check, {type: 'sequential_vectors', label: '', clock: 'clk', outputs: ['q'], steps: [
        {set: {d: 1}, clock: 'pulse', expect: {q: 1}}, {set: {d: 0}, expect: {q: 1}}, {set: {}, clock: 'rise', expect: {q: 0}},
    ]});
    assert.equal(passes(circuit, check), true);
    assert.deepEqual(model.sequenceCheck(circuit, model.sequenceOf(check)), check);
    check.steps[0].expect.q = 0;
    assert.equal(passes(circuit, check), false);
});

test('the clock is not a column of inputs; a circuit without a clock works', () => {
    const circuit = dff();
    const names = (list) => list.map((n) => n.name);
    const cols = model.columns(circuit, {keep: false, clock: 'd', steps: []});
    assert.deepEqual([names(cols.clocks), names(cols.inputs), names(cols.outputs)], [['CLK', 'D'], [], ['Q']]);
    const form = {keep: false, label: 'x', clock: null, steps: [{set: {d: 1}, clock: 'pulse', expect: {q: 0}}]};
    assert.deepEqual(model.sequenceCheck(circuit, form).steps, [{set: {d: 1}, expect: {q: 0}}]);
});

test('a new form drops nodes that left the board, a saved check keeps them', () => {
    const circuit = dff();
    const steps = [{set: {old: 1, d: 1}, clock: '', expect: {q: 1, gone: 1}}];
    const make = (keep) => model.sequenceCheck(circuit, {keep, label: '', clock: null, steps});
    assert.deepEqual(make(false).steps[0], {set: {d: 1}, expect: {q: 1}});
    assert.deepEqual(make(true).steps[0], {set: {d: 1, old: 1}, expect: {q: 1, gone: 1}});
    assert.equal(model.fillSequence(circuit, {keep: true, label: '', clock: null, steps}), false);
});

test('measurements filled from the board pass on that board', () => {
    const circuit = led();
    assert.deepEqual(model.measurable(circuit).map((n) => n.name), ['V1', 'R r1', 'R d1']);
    const rows = [['d1', 'led_lit'], ['d1', 'led_safe'], ['r1', 'current'], ['v1', 'voltage']]
        .map(([node, metric]) => model.newMeasure(circuit, node, metric));
    assert.equal(rows[3].expected, 5);
    const check = model.measureCheck({label: 'LED', rows});
    assert.equal(passes(circuit, check), true);
    assert.equal('tolerance' in check.expectations[0], false);
    assert.deepEqual(model.measureCheck(model.measuresOf(check)), check);
    circuit.nodes[2].props.resistance = 1000;
    assert.equal(passes(circuit, check), false);
});

test('a measurement without a value is refused; an unsolvable board gives no values', () => {
    const circuit = led();
    circuit.wires = [];
    circuit.nodes = circuit.nodes.filter((n) => n.type !== 'DC_GROUND');
    const row = model.newMeasure(circuit, 'r1', 'voltage');
    assert.equal(row.expected, null);
    assert.equal(model.fillMeasures(circuit, [row]), false);
    assert.equal(model.measureCheck({label: '', rows: [row]}), null);
    assert.equal(model.measureCheck({label: '', rows: []}), null);
});

test('currents are shown in milliamperes', () => {
    assert.equal(model.toField(0.017647, 'current'), '17.647');
    assert.equal(model.fromField('17.647', 'current'), 0.017647);
    assert.equal(model.fromField('0', 'voltage'), 0);
    assert.equal(model.fromField(' ', 'voltage'), null);
    assert.equal(model.toField(null, 'voltage'), '');
});
