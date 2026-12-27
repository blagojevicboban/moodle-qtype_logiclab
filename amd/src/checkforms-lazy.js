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
 * Visual forms of the question builder for the sequential_vectors and dc_measure checks.
 *
 * @module     qtype_logiclab/checkforms-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';
import Templates from 'core/templates';
import {t as filterString} from 'filter_logiclab/ui/strings-lazy';
import {isDcCircuit} from 'filter_logiclab/engine/dc-lazy';
import * as model from 'qtype_logiclab/checkmodel-lazy';

/** Check types that have a visual form. */
export const FORM_TYPES = ['sequential_vectors', 'dc_measure'];

export class CheckForms {
    /**
     * Make the forms; nothing is shown until open() or edit().
     *
     * @param {object} options
     * @param {Element} options.region element the form is shown in
     * @param {object} options.texts language strings by key
     * @param {function(): object} options.getCircuit circuit on the board
     * @param {function(object): boolean} options.isValid is the circuit valid?
     * @param {function(string)} options.showError show a message, empty to hide it
     * @param {function(object, number|null)} options.save store a check; the index is null for a new one
     */
    constructor(options) {
        Object.assign(this, options);
        this.close();
        this.region.addEventListener('click', (e) => this.onClick(e));
        this.region.addEventListener('change', (e) => this.onChange(e));
        this.region.addEventListener('keydown', (e) => {
            // Enter in a field must not send the whole editing form.
            if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
                e.preventDefault();
            }
        });
    }

    /**
     * Hide the form.
     */
    close() {
        this.type = null;
        this.form = null;
        this.index = null;
        this.region.replaceChildren();
    }

    /**
     * Open an empty form.
     *
     * @param {string} type check type
     */
    open(type) {
        const circuit = this.getCircuit();
        const dc = isDcCircuit(circuit);
        const sequence = type === 'sequential_vectors';
        const usable = sequence ? !dc && circuit.nodes.some((n) => n.type === 'OUTPUT')
            : dc && model.measurable(circuit).length > 0;
        if (!usable || !this.isValid(circuit)) {
            this.showError(sequence ? this.texts.builder_error_sequence : this.texts.builder_error_dc);
            return;
        }
        this.type = type;
        this.index = null;
        this.form = sequence ? model.newSequence(circuit) : {label: '', rows: [this.nextMeasure(circuit)]};
        this.render(true);
    }

    /**
     * Open the form with a saved check.
     *
     * @param {object} check saved check
     * @param {number} index its place in the list
     */
    edit(check, index) {
        this.type = check.type;
        this.index = index;
        this.form = check.type === 'sequential_vectors' ? model.sequenceOf(check) : model.measuresOf(check);
        this.render(true);
    }

    /**
     * The nodes of the board changed: show the new columns or components.
     */
    boardChanged() {
        if (this.type && this.shown !== this.boardKey()) {
            this.render();
        }
    }

    /**
     * What the form depends on: ids, types and labels of the nodes.
     *
     * @returns {string}
     */
    boardKey() {
        return JSON.stringify(this.getCircuit().nodes.map((n) => [n.id, n.type, n.label]));
    }

    /**
     * A new measurement: the first component that is not in the list yet.
     *
     * @param {object} circuit circuit on the board
     * @returns {object}
     */
    nextMeasure(circuit) {
        const used = new Set((this.form && this.form.rows || []).map((row) => row.node));
        const nodes = model.measurable(circuit);
        const node = nodes.find((n) => !used.has(n.id)) || nodes[0];
        return model.newMeasure(circuit, node ? node.id : '', node && node.type === 'DC_LED' ? 'led_lit' : 'voltage');
    }

    /**
     * Draw the form again.
     *
     * @param {boolean} [focus=false] move the focus to the form, when it was just opened
     * @returns {Promise<void>}
     */
    async render(focus = false) {
        const circuit = this.getCircuit();
        const form = this.form;
        this.shown = this.boardKey();
        const sequence = this.type === 'sequential_vectors';
        try {
            const {html, js} = await Templates.renderForPromise(
                sequence ? 'qtype_logiclab/check_sequence' : 'qtype_logiclab/check_dc',
                {
                    label: form.label, editing: this.index !== null,
                    ...(sequence ? this.sequenceContext(circuit) : this.dcContext(circuit)),
                });
            if (this.form !== form) {
                return; // Closed or replaced while the template was loading.
            }
            const place = this.focusPlace();
            Templates.replaceNodeContents(this.region, html, js);
            const selector = focus ? '[data-field="check-label"]' : place;
            const target = selector && this.region.querySelector(selector);
            if (target) {
                target.focus();
            }
        } catch (error) {
            Notification.exception(error);
        }
    }

    /**
     * Selector of the focused field, to give the focus back after drawing.
     *
     * @returns {string|null}
     */
    focusPlace() {
        const active = document.activeElement;
        if (!active || !this.region.contains(active)) {
            return null;
        }
        return Object.keys(active.dataset).map((key) => `[data-${key}="${CSS.escape(active.dataset[key])}"]`).join('') || null;
    }

    /**
     * Template context of the table of steps.
     *
     * @param {object} circuit circuit on the board
     * @returns {object}
     */
    sequenceContext(circuit) {
        const cols = model.columns(circuit, this.form);
        const options = (value, list) => list.map(([v, text]) => ({value: v, text, selected: String(value ?? '') === String(v)}));
        const bits = [['', '–'], [0, '0'], [1, '1']];
        const clock = [['', '–'], ['pulse', this.texts.builder_clock_pulse], ['rise', this.texts.builder_clock_rise],
            ['fall', this.texts.builder_clock_fall]];
        return {
            clocks: cols.clocks.map((n) => ({...n, selected: n.id === this.form.clock})),
            hasclock: this.form.clock !== null,
            hasinputs: cols.inputs.length > 0,
            inputs: cols.inputs, outputs: cols.outputs,
            inputcount: cols.inputs.length, outputcount: cols.outputs.length,
            steps: this.form.steps.map((step, index) => ({
                index, number: index + 1,
                inputs: cols.inputs.map((n) => ({...n, options: options(step.set[n.id], bits)})),
                clock: options(step.clock, clock),
                outputs: cols.outputs.map((n) => ({
                    ...n, options: options(step.expect[n.id], [...bits, ['X', 'X'], ['Z', 'Z']]),
                })),
            })),
        };
    }

    /**
     * Template context of the measurements.
     *
     * @param {object} circuit circuit on the board
     * @returns {object}
     */
    dcContext(circuit) {
        const nodes = model.measurable(circuit, this.index === null ? [] : this.form.rows);
        return {
            rows: this.form.rows.map((row, index) => {
                const node = nodes.find((n) => n.id === row.node);
                return {
                    index, number: index + 1,
                    nodes: nodes.map((n) => ({
                        id: n.id, selected: n.id === row.node,
                        name: n.type ? `${n.name} (${filterString('type_' + n.type)})` : n.name,
                    })),
                    metrics: model.metricsOf(node ? node.type : '').map((metric) => ({
                        value: metric, text: this.texts['builder_metric_' + metric], selected: metric === row.metric,
                    })),
                    yesno: model.isYesNo(row.metric), yes: row.expected === true,
                    unit: row.metric === 'current' ? 'mA' : 'V',
                    expected: model.toField(row.expected, row.metric),
                    tolerance: model.toField(row.tolerance, row.metric),
                };
            }),
        };
    }

    /**
     * A button of the form.
     *
     * @param {Event} e click
     */
    onClick(e) {
        const button = e.target.closest('button[data-action]');
        if (!button) {
            return;
        }
        // The builder around the form clears the message at every click.
        e.stopPropagation();
        this.showError('');
        const index = Number(button.dataset.index);
        const list = this.form.steps || this.form.rows;
        switch (button.dataset.action) {
            case 'form-add-row': this.addRow(list); break;
            case 'form-remove-row': list.splice(index, 1); break;
            case 'form-fill': this.fill(); break;
            case 'form-save': this.store(); return;
            default: this.close(); return;
        }
        this.render();
    }

    /**
     * Add a step or a measurement.
     *
     * @param {object[]} list steps or rows of the form
     */
    addRow(list) {
        if (this.form.steps) {
            if (list.length < model.MAX_STEPS) {
                list.push({set: {}, clock: this.form.clock === null ? '' : 'pulse', expect: {}});
            }
        } else if (list.length < model.MAX_MEASURES) {
            list.push(this.nextMeasure(this.getCircuit()));
        }
    }

    /**
     * Take the expected values from the circuit on the board.
     */
    fill() {
        const circuit = this.getCircuit();
        const sequence = this.type === 'sequential_vectors';
        const usable = this.isValid(circuit) && isDcCircuit(circuit) !== sequence;
        if (!usable || !(sequence ? model.fillSequence(circuit, this.form) : model.fillMeasures(circuit, this.form.rows))) {
            this.showError(this.texts.builder_error_fill);
        }
    }

    /**
     * Write the check into the list of the question.
     */
    store() {
        const sequence = this.type === 'sequential_vectors';
        const check = sequence ? model.sequenceCheck(this.getCircuit(), this.form) : model.measureCheck(this.form);
        if (!check) {
            this.showError(sequence ? this.texts.builder_error_expected : this.texts.builder_error_measure);
            return;
        }
        const index = this.index;
        this.close();
        this.save(check, index);
    }

    /**
     * A field of the form changed.
     *
     * @param {Event} e change
     */
    onChange(e) {
        const {field, index, node} = e.target.dataset;
        if (!field) {
            return;
        }
        e.stopPropagation();
        const value = e.target.value;
        if (field === 'check-label') {
            this.form.label = value.trim();
        } else if (field === 'clock-node') {
            this.form.clock = value === '' ? null : value;
            this.render();
        } else if (this.form.steps) {
            this.changeStep(this.form.steps[index], field, node, value);
        } else {
            this.changeRow(Number(index), field, value);
        }
    }

    /**
     * A field of a step changed.
     *
     * @param {object} step the step
     * @param {string} field set, expect or clock
     * @param {string} node node id of the column
     * @param {string} value new value, empty for no value
     */
    changeStep(step, field, node, value) {
        if (field === 'clock') {
            step.clock = value;
        } else if (value === '') {
            delete step[field][node];
        } else {
            step[field][node] = value === '0' || value === '1' ? Number(value) : value;
        }
    }

    /**
     * A field of a measurement changed. Another component or metric starts again from the value on the board.
     *
     * @param {number} index place of the row
     * @param {string} field node, metric, expected, yesno or tolerance
     * @param {string} value new value
     */
    changeRow(index, field, value) {
        const rows = this.form.rows;
        const row = rows[index];
        if (field === 'node' || field === 'metric') {
            const circuit = this.getCircuit();
            const node = field === 'node' ? value : row.node;
            const type = (model.measurable(circuit).find((n) => n.id === node) || {type: ''}).type;
            const wanted = field === 'metric' ? value : row.metric;
            rows[index] = model.newMeasure(circuit, node, model.metricsOf(type).includes(wanted) ? wanted : 'voltage');
            this.render();
        } else if (field === 'yesno') {
            row.expected = value === '1';
        } else {
            row[field] = model.fromField(value, row.metric);
        }
    }
}
