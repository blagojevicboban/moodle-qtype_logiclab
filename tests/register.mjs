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
 * Lets Node load amd/src: Moodle module names point to this plugin and to a checkout of filter_logiclab.
 * The filter is taken from FILTER_LOGICLAB_DIR, or from ../moodle-filter_logiclab next to this repository.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import * as nodeModule from 'node:module';
import {fileURLToPath, pathToFileURL} from 'node:url';
import path from 'node:path';

const own = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const filter = path.resolve(process.env.FILTER_LOGICLAB_DIR || path.join(own, '..', 'moodle-filter_logiclab'));
const roots = {'qtype_logiclab/': own, 'filter_logiclab/': filter};

nodeModule.registerHooks({
    resolve(specifier, context, nextResolve) {
        for (const [prefix, dir] of Object.entries(roots)) {
            if (specifier.startsWith(prefix)) {
                const file = path.join(dir, 'amd', 'src', specifier.slice(prefix.length) + '.js');
                return nextResolve(pathToFileURL(file).href, context);
            }
        }
        if (specifier.startsWith('core/')) {
            // The tests need no Moodle strings; the module only has to load.
            return {url: 'data:text/javascript,export const get_strings = async() => [];export const getStrings = get_strings;',
                format: 'module', shortCircuit: true};
        }
        if (specifier.startsWith('.') && !/\.[cm]?js$/.test(specifier)) {
            return nextResolve(specifier + '.js', context);
        }
        return nextResolve(specifier, context);
    },
});
