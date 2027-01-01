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
 * Strings for component 'qtype_logiclab', language 'de'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Lab-Tutor-Hinweise';
$string['aihints_desc'] = 'Lernenden erlauben, bei dieser Frage schrittweise Hinweise vom Lab Tutor anzufordern';
$string['aihints_help'] = 'Wenn aktiviert und das optionale Plugin Lab Tutor (local_labtutor) auf der Website aktiv ist, können Lernende schrittweise Hinweise anfordern, ohne die Lösung zu sehen.';
$string['builder_add_check'] = 'Prüfung hinzufügen';
$string['builder_add_dc'] = 'DC-Messprüfung hinzufügen';
$string['builder_add_expr'] = 'Prüfung aus Ausdruck hinzufügen';
$string['builder_add_measure'] = 'Messung hinzufügen';
$string['builder_add_sequence'] = 'Getaktete Sequenzprüfung hinzufügen';
$string['builder_add_step'] = 'Schritt hinzufügen';
$string['builder_add_structural'] = 'Strukturprüfung hinzufügen';
$string['builder_add_table'] = 'Wahrheitstabellenprüfung aus der aktuellen Schaltung hinzufügen';
$string['builder_allowed'] = 'Erlaubte Bauteiltypen für Lernende (kommagetrennt, leer für alle)';
$string['builder_check_label'] = 'Name der Prüfung (für Lernende sichtbar)';
$string['builder_clock'] = 'Takt';
$string['builder_clock_fall'] = 'Fallende Flanke';
$string['builder_clock_node'] = 'Takteingang';
$string['builder_clock_pulse'] = 'Impuls (auf und ab)';
$string['builder_clock_rise'] = 'Steigende Flanke';
$string['builder_component'] = 'Bauteil';
$string['builder_dc_help'] = 'Wählen Sie aus, was gemessen wird. Neue Zeilen beginnen mit dem Wert in der aktuellen Schaltung. Sperren Sie gemessene Bauteile, damit Lernende sie nicht entfernen können.';
$string['builder_error_dc'] = 'Eine DC-Messung erfordert eine gültige DC-Schaltung mit mindestens einem Bauteil neben Masse.';
$string['builder_error_expected'] = 'Wählen Sie mindestens einen erwarteten Ausgang aus.';
$string['builder_error_expr'] = 'Der Ausdruck ist ungültig ({$a}).';
$string['builder_error_fill'] = 'Die Werte können nicht vom Schaltbrett übernommen werden: Die Schaltung ist ungültig, hat keine Masse, hat einen Kurzschluss oder es fehlt ein Bauteil dieser Prüfung.';
$string['builder_error_labels'] = 'Jeder Schalter und jede LED benötigt eine eindeutige Bezeichnung, und der Ausdruck darf nur diese Bezeichnungen verwenden.';
$string['builder_error_measure'] = 'Fügen Sie mindestens eine Messung hinzu und geben Sie für jeden erwarteten Wert eine Zahl ein.';
$string['builder_error_number'] = 'Geben Sie eine ganze Zahl ein.';
$string['builder_error_sequence'] = 'Eine getaktete Sequenz erfordert eine gültige digitale Schaltung mit mindestens einer LED auf dem Schaltbrett.';
$string['builder_error_table'] = 'Diese Schaltung hat keine Wahrheitstabelle: Sie benötigt ein bis sechs Schalter, mindestens eine LED, keine Speicherelemente und keine Rückkopplungsschleifen.';
$string['builder_expected'] = 'Erwarteter Wert';
$string['builder_expected_outputs'] = 'Erwartete Ausgänge';
$string['builder_expr'] = 'Boolescher Ausdruck (Variablen sind die Bezeichnungen der Schalter und LEDs)';
$string['builder_expr_example'] = 'Beispiel: S = A ^ B; C = A & B';
$string['builder_fill'] = 'Erwartete Werte vom Schaltbrett übernehmen';
$string['builder_intro'] = 'Bauen Sie hier die Startschaltung auf und sperren Sie, was Lernende nicht ändern dürfen. Fügen Sie unten die Prüfungen hinzu.';
$string['builder_list'] = 'Prüfungen dieser Frage';
$string['builder_metric'] = 'Größe';
$string['builder_metric_current'] = 'Strom';
$string['builder_metric_led_lit'] = 'LED leuchtet';
$string['builder_metric_led_safe'] = 'LED-Strom liegt im zulässigen Bereich';
$string['builder_metric_voltage'] = 'Spannung';
$string['builder_no_checks'] = 'Noch keine Prüfungen.';
$string['builder_number'] = 'Anzahl';
$string['builder_partial'] = 'Teilpunkte nach dem Anteil richtiger Zeilen';
$string['builder_remove'] = 'Entfernen';
$string['builder_save_check'] = 'Prüfung speichern';
$string['builder_sequence_help'] = 'Die Schaltung startet beim Einschalten und die Schritte laufen der Reihe nach ab. Ein leerer Eingang behält den Wert des vorherigen Schritts; ein leerer Ausgang wird nicht geprüft.';
$string['builder_set_inputs'] = 'Eingänge setzen';
$string['builder_step'] = 'Schritt';
$string['builder_structural'] = 'Strukturprüfung';
$string['builder_test_checks'] = 'Prüfungen an der aktuellen Schaltung testen';
$string['builder_test_fail'] = 'FEHLGESCHLAGEN';
$string['builder_test_pass'] = 'BESTANDEN';
$string['builder_test_summary'] = '{$a->passed} / {$a->total} Prüfungen bestanden ({$a->percent}%)';
$string['builder_tolerance'] = 'Toleranz';
$string['builder_types'] = 'Bauteiltypen, kommagetrennt';
$string['builder_weight'] = 'Gewichtung';
$string['check_allowed_gates'] = 'Nur erlaubte Gatter';
$string['check_boolean_expr'] = 'Boolescher Ausdruck';
$string['check_dc_measure'] = 'DC-Messung';
$string['check_forbidden_gates'] = 'Verbotene Gatter';
$string['check_max_depth'] = 'Maximale Schaltungstiefe';
$string['check_max_gates'] = 'Maximale Gatteranzahl';
$string['check_no_floating_inputs'] = 'Keine unbeschalteten Eingänge';
$string['check_sequential_vectors'] = 'Getaktete Sequenz';
$string['check_truth_table'] = 'Wahrheitstabelle';
$string['checks'] = 'Prüfungen (JSON)';
$string['checks_help'] = 'Eine JSON-Liste gewichteter Prüfungen, die der Server für die eingereichte Schaltung ausführt: truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates und no_floating_inputs. Die Note ist der gewichtete Anteil bestandener Prüfungen. Üblicherweise fügen Sie Prüfungen im Editor oben hinzu und dieses Feld folgt automatisch.';
$string['circuit_bad_contents'] = 'Der Inhalt eines ROM ist ungültig';
$string['circuit_bad_ic'] = 'Die Definition einer integrierten Schaltung ist ungültig';
$string['circuit_bad_pin'] = 'Eine Leitung führt zu einem nicht existierenden Pin';
$string['circuit_bad_prop'] = 'Ein Wert eines Bauteils liegt außerhalb des erlaubten Bereichs';
$string['circuit_bad_width'] = 'Die Breite eines Busses ist nicht erlaubt';
$string['circuit_duplicate_id'] = 'Zwei Bauteile oder Leitungen haben dieselbe ID';
$string['circuit_limit'] = 'Es enthält zu viele Bauteile oder Leitungen';
$string['circuit_multi_driver'] = 'Zwei Ausgänge sind mit demselben Eingang verbunden';
$string['circuit_recursion'] = 'Eine integrierte Schaltung enthält sich selbst';
$string['circuit_schema'] = 'Das Datenformat ist unbekannt';
$string['circuit_unknown_ic'] = 'Die Definition einer integrierten Schaltung fehlt';
$string['circuit_unknown_type'] = 'Es enthält ein Bauteil unbekannten Typs';
$string['circuit_width'] = 'Eine Leitung verbindet einen Bus mit einem Pin anderer Breite';
$string['clock_fall'] = 'fallende Flanke';
$string['clock_pulse'] = 'Impuls';
$string['clock_rise'] = 'steigende Flanke';
$string['detail_dc_measures'] = '{$a} DC-Messungen stimmen überein';
$string['detail_dc_no_ground'] = 'Die DC-Schaltung hat keinen Masse-Bezugsknoten (0 V)';
$string['detail_dc_short_circuit'] = 'Die DC-Schaltung hat einen Kurzschluss';
$string['detail_depth'] = 'Tiefe {$a} (Tiefe/erlaubt)';
$string['detail_depth_loop'] = 'Die Schaltung hat eine Rückkopplungsschleife, daher ist ihre Tiefe undefiniert';
$string['detail_expression_error'] = 'Der Ausdruck dieser Prüfung ist ungültig ({$a})';
$string['detail_floating'] = 'Unbeschaltete Eingänge: {$a}';
$string['detail_floating_none'] = 'Alle Eingänge sind verbunden';
$string['detail_gates'] = '{$a} Gatter verwendet (verwendet/erlaubt)';
$string['detail_missing_node'] = 'Die Schaltung hat keinen passenden Schalter oder keine LED mit der ID {$a}';
$string['detail_no_gates'] = 'Eine Schaltung ohne Gatter erhält hierfür keine Punkte';
$string['detail_rows'] = '{$a} Zeilen richtig';
$string['detail_types_bad'] = 'Nicht erlaubte Bauteile: {$a}';
$string['detail_types_ok'] = 'Es werden nur erlaubte Bauteile verwendet';
$string['error_answer_size'] = 'Die Schaltung ist größer als die erlaubten 256 KB.';
$string['error_check_node'] = 'Prüfung {$a} verweist auf ein Bauteil, das in der Startschaltung nicht enthalten ist.';
$string['error_check_params'] = 'Prüfung {$a} hat fehlende oder ungültige Parameter.';
$string['error_check_type'] = 'Prüfung {$a} hat einen unbekannten Typ.';
$string['error_check_weight'] = 'Prüfung {$a} benötigt eine Gewichtung größer als 0.';
$string['error_checks_json'] = 'Die Prüfungen müssen eine JSON-Liste sein.';
$string['error_circuit'] = 'Dies ist keine gültige LogicLab-Schaltung ({$a}).';
$string['error_expression_duplicate'] = 'Der Ausdruck von Prüfung {$a} weist denselben Ausgang zweimal zu.';
$string['error_expression_limit'] = 'Der Ausdruck von Prüfung {$a} hat zu viele Variablen.';
$string['error_expression_syntax'] = 'Der Ausdruck von Prüfung {$a} enthält einen Syntaxfehler.';
$string['error_expression_unknown_variable'] = 'Der Ausdruck von Prüfung {$a} verwendet eine Variable, die nicht zu seinen Eingängen gehört.';
$string['error_forbidden_type'] = 'Die Schaltung verwendet ein Bauteil, das in dieser Frage nicht erlaubt ist: {$a}';
$string['error_locked_node'] = 'Ein gesperrtes Bauteil wurde geändert oder entfernt: {$a}';
$string['error_locked_wire'] = 'Eine gesperrte Leitung wurde entfernt: {$a}';
$string['gates_used'] = 'Verwendete Bauteile: {$a}';
$string['logiclabheader'] = 'LogicLab-Schaltung';
$string['noresponse'] = 'Keine Schaltung eingereicht.';
$string['pleasebuildcircuit'] = 'Bitte bauen Sie die Schaltung auf.';
$string['pluginname'] = 'LogicLab-Schaltung';
$string['pluginname_help'] = 'Lernende bauen, vervollständigen oder reparieren eine digitale Logikschaltung im Browser. Der Server prüft sie gegen Wahrheitstabellen, Ausdrücke, getaktete Sequenzen und Strukturregeln.';
$string['pluginnameadding'] = 'LogicLab-Schaltungsfrage hinzufügen';
$string['pluginnameediting'] = 'LogicLab-Schaltungsfrage bearbeiten';
$string['pluginnamesummary'] = 'Lernende bauen, vervollständigen oder reparieren eine digitale Logikschaltung. Der Server prüft sie gegen Wahrheitstabellen, Ausdrücke, getaktete Sequenzen und Strukturregeln.';
$string['privacy:metadata'] = 'Der Fragetyp LogicLab speichert keine personenbezogenen Daten über die Antworten hinaus, die Moodle für jede Frage speichert.';
$string['rows_expected'] = 'Erwartet';
$string['rows_got'] = 'Erhalten';
$string['rows_inputs'] = 'Eingänge';
$string['showanalyzer'] = 'Wahrheitstabelle und Ausdrücke für Lernende anzeigen';
$string['showanalyzer_help'] = 'Wenn deaktiviert, wird das Analyse-Panel während des Versuchs ausgeblendet, was für Prüfungen sinnvoll ist.';
$string['startcircuit'] = 'Startschaltung (JSON)';
$string['startcircuit_help'] = 'Die logiclab-v1-Schaltung, mit der Lernende beginnen. Als gesperrt markierte Bauteile und Leitungen können nicht geändert oder entfernt werden und werden vom Server bei der Bewertung wiederhergestellt. Die optionale Liste constraints.allowedTypes begrenzt die erlaubten Bauteile. Üblicherweise bearbeiten Sie die Schaltung im Editor oben und dieses Feld folgt automatisch.';
$string['summary'] = 'Schaltung mit {$a->gates} Bauteilen: {$a->passed} von {$a->total} Prüfungen bestanden ({$a->percent}%)';
