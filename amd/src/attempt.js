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
 * Quiz attempt controller of qtype_logiclab: shows the workspace and writes only the circuit JSON into the hidden
 * answer field. The grade is computed by the server, never by this script.
 *
 * @module     qtype_logiclab/attempt
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {load} from 'filter_logiclab/ui/langload';

/**
 * Parse a circuit JSON string (digital or DC); null when empty or invalid.
 *
 * @param {string} text JSON text
 * @param {object} helpers validate, isDcCircuit, validateDc, autoLayout
 * @returns {object|null}
 */
export function parseCircuit(text, helpers) {
    if (!text) {
        return null;
    }
    try {
        const circuit = JSON.parse(text);
        const error = helpers.isDcCircuit(circuit) ? helpers.validateDc(circuit) : helpers.validate(circuit);
        if (error !== null) {
            return null;
        }
        return circuit.nodes.every((n) => Number.isInteger(n.x) && Number.isInteger(n.y))
            ? circuit : helpers.autoLayout(circuit);
    } catch (e) {
        return null;
    }
}

/**
 * Mount the workspace of one question.
 *
 * @param {{containerId: string, inputId: string, startCircuit: string, readOnly: boolean, analyzer: boolean}} config
 */
export async function init(config) {
    const container = document.getElementById(config.containerId);
    const input = document.getElementById(config.inputId);
    if (!container || !input) {
        return;
    }
    const [, {Workspace}, {validate}, {isDcCircuit, validateDc}, {autoLayout}] = await Promise.all([
        load(),
        import('filter_logiclab/ui/workspace-lazy'),
        import('filter_logiclab/engine/circuit-lazy'),
        import('filter_logiclab/engine/dc-lazy'),
        import('filter_logiclab/ui/layout-lazy'),
    ]);
    const helpers = {validate, isDcCircuit, validateDc, autoLayout};
    const circuit = parseCircuit(input.value, helpers) || parseCircuit(config.startCircuit, helpers) ||
        {schema: 'logiclab-v1', nodes: [], wires: []};
    // The starting circuit decides what is locked and which components are allowed; keep them in an answer that
    // was saved earlier, the server restores them anyway.
    // A question the student has not touched stays unanswered: the first drawing reports the circuit too.
    let first = input.value ? '' : null;
    const workspace = new Workspace(container, {
        circuit,
        editable: !config.readOnly,
        analyzer: config.analyzer,
        showPresets: false,
        onChange: (current) => {
            const text = JSON.stringify(current);
            first = first ?? text;
            if (!config.readOnly && (input.value || text !== first)) {
                input.value = text;
            }
        },
    });
    await workspace.ready;
}
