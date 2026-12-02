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
 * Command line runner of the golden corpus, without Moodle: php tests/golden_cli.php [corpus directory].
 *
 * The directory defaults to the corpus of a sibling checkout of moodle-filter_logiclab. Exit code 1 on any failure.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Moodle code-checker: this script is a CLI tool outside Moodle.
// phpcs:disable moodle.Files.MoodleInternal.MoodleInternalGlobalState

require_once(__DIR__ . '/../classes/local/circuit.php');
require_once(__DIR__ . '/../classes/local/flatten_state.php');
require_once(__DIR__ . '/../classes/local/flatten_scope.php');
require_once(__DIR__ . '/../classes/local/flatten.php');
require_once(__DIR__ . '/../classes/local/macro_builder.php');
require_once(__DIR__ . '/../classes/local/macros.php');
require_once(__DIR__ . '/../classes/local/expression.php');
require_once(__DIR__ . '/../classes/local/simulator.php');
require_once(__DIR__ . '/../classes/local/runner.php');

$dir = $argv[1] ?? __DIR__ . '/../../moodle-filter_logiclab/tests/fixtures/golden';
$files = glob($dir . '/*.json');
sort($files);
if (!$files) {
    fwrite(STDERR, "No corpus in $dir\n");
    exit(1);
}

/**
 * Canonical JSON: object keys sorted, so that order never matters.
 *
 * @param mixed $value decoded JSON
 * @return string
 */
function logiclab_canon($value): string {
    $sort = function ($v) use (&$sort) {
        if (is_array($v)) {
            $v = array_map($sort, $v);
            if (array_keys($v) !== range(0, count($v) - 1)) {
                ksort($v);
            }
        }
        return $v;
    };
    return json_encode($sort($value));
}

$failed = 0;
foreach ($files as $file) {
    $case = json_decode(file_get_contents($file), true);
    $actual = \qtype_logiclab\local\runner::run_case($case);
    if (logiclab_canon($actual) !== logiclab_canon($case['expected'])) {
        $failed++;
        echo 'FAIL ' . basename($file) . "\n  expected " . logiclab_canon($case['expected']) .
            "\n  actual   " . logiclab_canon($actual) . "\n";
    }
}
echo (count($files) - $failed) . '/' . count($files) . " passed\n";
exit($failed ? 1 : 0);
