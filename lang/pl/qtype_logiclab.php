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
 * Strings for component 'qtype_logiclab', language 'pl'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Wskazówki Lab Tutor';
$string['aihints_desc'] = 'Pozwól studentom prosić Lab Tutor o stopniowe wskazówki w tym pytaniu';
$string['aihints_help'] = 'Po włączeniu i gdy opcjonalna wtyczka Lab Tutor (local_labtutor) jest aktywna w witrynie, studenci mogą prosić o stopniowe wskazówki bez oglądania rozwiązania.';
$string['builder_add_check'] = 'Dodaj test';
$string['builder_add_dc'] = 'Dodaj test pomiaru DC';
$string['builder_add_expr'] = 'Dodaj test z wyrażenia';
$string['builder_add_measure'] = 'Dodaj pomiar';
$string['builder_add_sequence'] = 'Dodaj test sekwencji taktowanej';
$string['builder_add_step'] = 'Dodaj krok';
$string['builder_add_structural'] = 'Dodaj test strukturalny';
$string['builder_add_table'] = 'Dodaj test tablicy prawdy z bieżącego układu na płytce';
$string['builder_allowed'] = 'Dozwolone typy elementów dla studentów (rozdzielone przecinkami, puste = wszystkie)';
$string['builder_check_label'] = 'Nazwa testu (widoczna dla studentów)';
$string['builder_clock'] = 'Zegar';
$string['builder_clock_fall'] = 'Zbocze opadające';
$string['builder_clock_node'] = 'Wejście zegarowe';
$string['builder_clock_pulse'] = 'Impuls (narastające i opadające)';
$string['builder_clock_rise'] = 'Zbocze narastające';
$string['builder_component'] = 'Element';
$string['builder_dc_help'] = 'Wybierz, co jest mierzone. Nowe wiersze zaczynają od wartości z bieżącego układu na płytce. Zablokuj mierzone elementy, aby studenci nie mogli ich usunąć.';
$string['builder_error_dc'] = 'Pomiar DC wymaga poprawnego obwodu DC na płytce z co najmniej jednym elementem poza masą.';
$string['builder_error_expected'] = 'Wybierz co najmniej jedno oczekiwane wyjście.';
$string['builder_error_expr'] = 'Wyrażenie jest nieprawidłowe ({$a}).';
$string['builder_error_fill'] = 'Nie można pobrać wartości z płytki: układ jest nieprawidłowy, nie ma masy, ma zwarcie albo brakuje elementu tego testu.';
$string['builder_error_labels'] = 'Każdy przełącznik i każda dioda LED musi mieć unikalną etykietę, a wyrażenie może używać wyłącznie tych etykiet.';
$string['builder_error_measure'] = 'Dodaj co najmniej jeden pomiar i wpisz liczbę dla każdej oczekiwanej wartości.';
$string['builder_error_number'] = 'Wpisz liczbę całkowitą.';
$string['builder_error_sequence'] = 'Sekwencja taktowana wymaga poprawnego układu cyfrowego z co najmniej jedną diodą LED na płytce.';
$string['builder_error_table'] = 'Ten układ nie ma tablicy prawdy: wymaga od jednego do sześciu przełączników, co najmniej jednej diody LED, braku elementów pamięciowych i braku pętli.';
$string['builder_expected'] = 'Oczekiwana wartość';
$string['builder_expected_outputs'] = 'Oczekiwane wyjścia';
$string['builder_expr'] = 'Wyrażenie boolowskie (zmiennymi są etykiety przełączników i diod LED)';
$string['builder_expr_example'] = 'Przykład: S = A ^ B; C = A & B';
$string['builder_fill'] = 'Pobierz oczekiwane wartości z płytki';
$string['builder_intro'] = 'Zbuduj tutaj układ początkowy i zablokuj to, czego studenci nie mogą zmieniać. Dodaj testy poniżej.';
$string['builder_list'] = 'Testy tego pytania';
$string['builder_metric'] = 'Wielkość';
$string['builder_metric_current'] = 'Prąd';
$string['builder_metric_led_lit'] = 'Dioda LED świeci';
$string['builder_metric_led_safe'] = 'Prąd diody LED mieści się w limicie';
$string['builder_metric_voltage'] = 'Napięcie';
$string['builder_no_checks'] = 'Brak testów.';
$string['builder_number'] = 'Liczba';
$string['builder_partial'] = 'Częściowa punktacja według udziału poprawnych wierszy';
$string['builder_remove'] = 'Usuń';
$string['builder_save_check'] = 'Zapisz test';
$string['builder_sequence_help'] = 'Układ startuje od włączenia zasilania, a kroki wykonują się po kolei. Puste wejście zachowuje wartość z poprzedniego kroku; puste wyjście nie jest sprawdzane.';
$string['builder_set_inputs'] = 'Ustaw wejścia';
$string['builder_step'] = 'Krok';
$string['builder_structural'] = 'Test strukturalny';
$string['builder_test_checks'] = 'Przetestuj testy na bieżącym układzie';
$string['builder_test_fail'] = 'BŁĄD';
$string['builder_test_pass'] = 'OK';
$string['builder_test_summary'] = 'Zaliczono {$a->passed} / {$a->total} testów ({$a->percent}%)';
$string['builder_tolerance'] = 'Tolerancja';
$string['builder_types'] = 'Typy elementów, rozdzielone przecinkami';
$string['builder_weight'] = 'Waga';
$string['check_allowed_gates'] = 'Tylko dozwolone bramki';
$string['check_boolean_expr'] = 'Wyrażenie boolowskie';
$string['check_dc_measure'] = 'Pomiar DC';
$string['check_forbidden_gates'] = 'Zabronione bramki';
$string['check_max_depth'] = 'Maksymalna głębokość układu';
$string['check_max_gates'] = 'Maksymalna liczba bramek';
$string['check_no_floating_inputs'] = 'Brak niepodłączonych wejść';
$string['check_sequential_vectors'] = 'Sekwencja taktowana';
$string['check_truth_table'] = 'Tablica prawdy';
$string['checks'] = 'Testy (JSON)';
$string['checks_help'] = 'Lista JSON ważonych testów uruchamianych przez serwer na przesłanym układzie: truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates i no_floating_inputs. Ocena to ważony udział zaliczonych testów. Zazwyczaj dodajesz testy w edytorze powyżej, a to pole aktualizuje się automatycznie.';
$string['circuit_bad_contents'] = 'zawartość pamięci ROM jest nieprawidłowa';
$string['circuit_bad_ic'] = 'definicja układu scalonego jest nieprawidłowa';
$string['circuit_bad_pin'] = 'przewód prowadzi do nieistniejącego wyprowadzenia';
$string['circuit_bad_prop'] = 'wartość elementu wykracza poza dozwolony zakres';
$string['circuit_bad_width'] = 'szerokość magistrali jest niedozwolona';
$string['circuit_duplicate_id'] = 'dwa elementy lub przewody mają ten sam identyfikator';
$string['circuit_limit'] = 'zawiera zbyt wiele elementów lub przewodów';
$string['circuit_multi_driver'] = 'dwa wyjścia są podłączone do tego samego wejścia';
$string['circuit_recursion'] = 'układ scalony zawiera sam siebie';
$string['circuit_schema'] = 'format danych jest nieznany';
$string['circuit_unknown_ic'] = 'brakuje definicji układu scalonego';
$string['circuit_unknown_type'] = 'zawiera element nieznanego typu';
$string['circuit_width'] = 'przewód łączy magistralę z wyprowadzeniem o innej szerokości';
$string['clock_fall'] = 'zbocze opadające';
$string['clock_pulse'] = 'impuls';
$string['clock_rise'] = 'zbocze narastające';
$string['detail_dc_measures'] = '{$a} zgodnych pomiarów DC';
$string['detail_dc_no_ground'] = 'Obwód DC nie ma węzła odniesienia masy (0 V)';
$string['detail_dc_short_circuit'] = 'W obwodzie DC występuje zwarcie';
$string['detail_depth'] = 'Głębokość {$a} (głębokość/dozwolona)';
$string['detail_depth_loop'] = 'Układ ma pętlę sprzężenia zwrotnego, więc jego głębokość jest nieokreślona';
$string['detail_expression_error'] = 'Wyrażenie tego testu jest nieprawidłowe ({$a})';
$string['detail_floating'] = 'Niepodłączone wejścia: {$a}';
$string['detail_floating_none'] = 'Wszystkie wejścia są podłączone';
$string['detail_gates'] = 'Użyto {$a} bramek (użyto/dozwolono)';
$string['detail_missing_node'] = 'Układ nie zawiera odpowiedniego przełącznika ani diody LED o id {$a}';
$string['detail_no_gates'] = 'Układ bez bramek nie otrzymuje za to punktów';
$string['detail_rows'] = '{$a} poprawnych wierszy';
$string['detail_types_bad'] = 'Niedozwolone elementy: {$a}';
$string['detail_types_ok'] = 'Użyto wyłącznie dozwolonych elementów';
$string['error_answer_size'] = 'Układ przekracza dozwolony limit 256 KB.';
$string['error_check_node'] = 'Test {$a} odwołuje się do elementu, którego nie ma w układzie początkowym.';
$string['error_check_params'] = 'Test {$a} ma brakujące lub nieprawidłowe parametry.';
$string['error_check_type'] = 'Test {$a} ma nieznany typ.';
$string['error_check_weight'] = 'Test {$a} wymaga wagi większej niż 0.';
$string['error_checks_json'] = 'Testy muszą być listą JSON.';
$string['error_circuit'] = 'To nie jest prawidłowy układ LogicLab ({$a}).';
$string['error_expression_duplicate'] = 'Wyrażenie testu {$a} przypisuje to samo wyjście dwa razy.';
$string['error_expression_limit'] = 'Wyrażenie testu {$a} ma zbyt wiele zmiennych.';
$string['error_expression_syntax'] = 'Wyrażenie testu {$a} zawiera błąd składni.';
$string['error_expression_unknown_variable'] = 'Wyrażenie testu {$a} używa zmiennej spoza jego wejść.';
$string['error_forbidden_type'] = 'Układ używa elementu niedozwolonego w tym pytaniu: {$a}';
$string['error_locked_node'] = 'Zablokowany element został zmieniony lub usunięty: {$a}';
$string['error_locked_wire'] = 'Zablokowany przewód został usunięty: {$a}';
$string['gates_used'] = 'Użyte elementy: {$a}';
$string['logiclabheader'] = 'Układ LogicLab';
$string['noresponse'] = 'Nie przesłano układu.';
$string['pleasebuildcircuit'] = 'Zbuduj układ.';
$string['pluginname'] = 'Układ LogicLab';
$string['pluginname_help'] = 'Student buduje, uzupełnia lub naprawia cyfrowy układ logiczny w przeglądarce. Serwer sprawdza go na podstawie tablicy prawdy, wyrażeń, sekwencji taktowanych i reguł struktury.';
$string['pluginnameadding'] = 'Dodawanie pytania z układem LogicLab';
$string['pluginnameediting'] = 'Edycja pytania z układem LogicLab';
$string['pluginnamesummary'] = 'Student buduje, uzupełnia lub naprawia cyfrowy układ logiczny. Serwer sprawdza go na podstawie tablicy prawdy, wyrażeń, sekwencji taktowanych i reguł struktury.';
$string['privacy:metadata'] = 'Typ pytania LogicLab nie przechowuje żadnych danych osobowych poza odpowiedziami zapisywanymi przez Moodle dla każdego pytania.';
$string['rows_expected'] = 'Oczekiwano';
$string['rows_got'] = 'Otrzymano';
$string['rows_inputs'] = 'Wejścia';
$string['showanalyzer'] = 'Pokaż studentowi tablicę prawdy i wyrażenia';
$string['showanalyzer_help'] = 'Po wyłączeniu panel analizatora jest ukryty podczas podejścia, co jest zalecane na egzaminie.';
$string['startcircuit'] = 'Układ początkowy (JSON)';
$string['startcircuit_help'] = 'Układ logiclab-v1, od którego student zaczyna. Elementy i przewody oznaczone jako zablokowane nie mogą być zmieniane ani usuwane, a serwer przywraca je podczas oceniania. Opcjonalna lista constraints.allowedTypes ogranicza dozwolone elementy. Zazwyczaj edytujesz układ w edytorze powyżej, a to pole aktualizuje się automatycznie.';
$string['summary'] = 'Układ z {$a->gates} elementami: zaliczono {$a->passed} z {$a->total} testów ({$a->percent}%)';
