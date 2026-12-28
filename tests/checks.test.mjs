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
 * Tests of the Test checks button: every check type gives the result of classes/local/verifier.php.
 * Run: node --import ./tests/register.mjs --test tests/checks.test.mjs
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {test} from 'node:test';
import assert from 'node:assert/strict';
import {evaluateChecks} from '../amd/src/checks-lazy.js';
import {parseCircuit} from '../amd/src/attempt.js';
import {validate} from 'filter_logiclab/engine/circuit-lazy';
import {isDcCircuit, validateDc} from 'filter_logiclab/engine/dc-lazy';

const wires = (...pairs) => pairs.map(([from, to], i) => ({id: 'w' + i, from, to}));
const halfAdder = (sum = 'XOR') => ({
    schema: 'logiclab-v1',
    nodes: [
        {id: 'a', type: 'INPUT'}, {id: 'b', type: 'INPUT'}, {id: 'x', type: sum}, {id: 'c', type: 'AND'},
        {id: 's', type: 'OUTPUT'}, {id: 'co', type: 'OUTPUT'},
    ],
    wires: wires(['a:out', 'x:in0'], ['b:out', 'x:in1'], ['a:out', 'c:in0'], ['b:out', 'c:in1'], ['x:out', 's:in'], ['c:out', 'co:in']),
});
const table = {type: 'truth_table', inputs: ['a', 'b'], outputs: ['s', 'co'], expected: [
    {'in': {a: 0, b: 0}, out: {s: 0, co: 0}}, {'in': {a: 0, b: 1}, out: {s: 1, co: 0}},
    {'in': {a: 1, b: 0}, out: {s: 1, co: 0}}, {'in': {a: 1, b: 1}, out: {s: 0, co: 1}},
]};
const score = (circuit, check) => evaluateChecks(circuit, [check]).results[0].score;

test('truth_table passes, fails and gives partial points', () => {
    assert.equal(score(halfAdder(), table), 1);
    assert.equal(score(halfAdder('OR'), table), 0);
    assert.equal(score(halfAdder('OR'), {...table, partial: true}), 0.75);
    assert.equal(score(halfAdder(), {...table, outputs: ['gone']}), 0);
});

test('boolean_expr compares the circuit with the statements', () => {
    const check = {type: 'boolean_expr', expr: 'S = A ^ B; C = A & B', inputs: {A: 'a', B: 'b'}, outputs: {S: 's', C: 'co'}};
    assert.equal(score(halfAdder(), check), 1);
    assert.equal(score(halfAdder('OR'), check), 0);
    assert.equal(score(halfAdder(), {...check, expr: 'S = '}), 0);
});

test('sequential_vectors runs the clocked steps', () => {
    const dff = {schema: 'logiclab-v1', nodes: [
        {id: 'd', type: 'INPUT'}, {id: 'clk', type: 'CLOCK'}, {id: 'ff', type: 'D_FF', props: {init: 0}}, {id: 'q', type: 'OUTPUT'},
    ], wires: wires(['d:out', 'ff:D'], ['clk:out', 'ff:CLK'], ['ff:Q', 'q:in'])};
    const steps = (last) => [
        {set: {d: 1}, clock: 'pulse', expect: {q: 1}}, {set: {d: 0}, expect: {q: 1}}, {clock: 'pulse', expect: {q: last}},
    ];
    const check = {type: 'sequential_vectors', clock: 'clk', outputs: ['q']};
    assert.equal(score(dff, {...check, steps: steps(0)}), 1);
    assert.equal(score(dff, {...check, steps: steps(1)}), 0);
});

test('structural checks ignore switches and LEDs', () => {
    const summary = evaluateChecks(halfAdder(), [
        {type: 'max_gates', max: 2}, {type: 'max_gates', max: 1}, {type: 'max_depth', max: 1},
        {type: 'allowed_gates', types: ['XOR', 'AND']}, {type: 'allowed_gates', types: ['NAND']},
        {type: 'forbidden_gates', types: ['XOR']}, {type: 'no_floating_inputs'},
    ]);
    assert.deepEqual(summary.results.map((r) => r.passed), [true, false, true, true, false, false, true]);
    const open = halfAdder();
    open.wires.pop();
    assert.equal(score(open, {type: 'no_floating_inputs'}), 0);
});

const dc = (resistance) => ({
    schema: 'logiclab-v1', meta: {mode: 'dc'},
    nodes: [
        {id: 'v1', type: 'DC_SOURCE', x: 0, y: 0, props: {voltage: 5}}, {id: 'gnd', type: 'DC_GROUND', x: 0, y: 9},
        {id: 'r1', type: 'DC_RESISTOR', x: 9, y: 0, props: {resistance}}, {id: 'd1', type: 'DC_LED', x: 9, y: 9},
    ],
    wires: wires(['v1:p', 'r1:a'], ['r1:b', 'd1:a'], ['d1:k', 'gnd:gnd'], ['v1:n', 'gnd:gnd']),
});

test('dc_measure uses the expectations of the check', () => {
    const lit = {node: 'd1', metric: 'led_lit', expected: true};
    const safe = {node: 'd1', metric: 'led_safe', expected: true};
    assert.equal(validateDc(dc(220)), null);
    assert.equal(score(dc(220), {type: 'dc_measure', expectations: [lit, safe]}), 1);
    assert.equal(score(dc(10), {type: 'dc_measure', expectations: [lit, safe]}), 0);
    assert.equal(score(dc(10), {type: 'dc_measure', expectations: [lit, safe], partial: true}), 0.5);
    assert.equal(score(dc(220), {type: 'dc_measure', expectations: [{node: 'd1', metric: 'voltage', expected: 99}]}), 0);
});

test('the summary counts weights and partial points; an invalid circuit gets nothing', () => {
    const checks = [{type: 'max_gates', max: 2, weight: 3}, {type: 'max_gates', max: 0, weight: 1}];
    const summary = evaluateChecks(halfAdder(), checks);
    assert.deepEqual([summary.passed, summary.total, summary.percent], [1, 2, 75]);
    assert.equal(evaluateChecks({schema: 'x'}, checks).percent, 0);
});

test('an attempt opens digital and DC circuits', () => {
    const helpers = {validate, isDcCircuit, validateDc, autoLayout: (c) => c};
    assert.equal(parseCircuit(JSON.stringify(dc(220)), helpers).nodes.length, 4);
    assert.equal(parseCircuit(JSON.stringify(halfAdder()), helpers).nodes.length, 6);
    assert.equal(parseCircuit('{bad', helpers), null);
});

test('limits earn no points on a board without gates, and a dark LED is not safe', () => {
    const empty = {schema: 'logiclab-v1', nodes: halfAdder().nodes.filter((n) => ['INPUT', 'OUTPUT'].includes(n.type)), wires: []};
    const limits = [{type: 'max_gates', max: 2}, {type: 'allowed_gates', types: ['XOR']}];
    assert.equal(evaluateChecks(empty, [table, ...limits]).percent, 0);
    assert.equal(evaluateChecks(empty, limits).percent, 100);
    const dc = {schema: 'logiclab-v1', meta: {mode: 'dc'}, nodes: [{id: 'v1', type: 'DC_SOURCE', props: {voltage: 5}},
        {id: 'd1', type: 'DC_LED'}, {id: 'g', type: 'DC_GROUND'}], wires: wires(['v1:n', 'g:gnd'])};
    const safe = {node: 'd1', metric: 'led_safe', expected: true};
    const lit = {node: 'd1', metric: 'led_lit', expected: true};
    assert.equal(score(dc, {type: 'dc_measure', partial: true, expectations: [lit, safe]}), 0);
    assert.equal(score(dc, {type: 'dc_measure', partial: true, expectations: [safe]}), 1);
});
