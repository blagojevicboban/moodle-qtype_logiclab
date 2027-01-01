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
 * Strings for component 'qtype_logiclab', language 'sr_cr'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Lab Tutor наговештаји';
$string['aihints_desc'] = 'Дозволи ученицима да траже постепене наговештаје од Lab Tutor-а на овом питању';
$string['aihints_help'] = 'Када је укључено и опциони додатак Lab Tutor (local_labtutor) је активан на сајту, ученици могу тражити постепене наговештаје без готовог решења.';
$string['builder_add_check'] = 'Додај проверу';
$string['builder_add_dc'] = 'Додај проверу DC мерења';
$string['builder_add_expr'] = 'Додај проверу из израза';
$string['builder_add_measure'] = 'Додај мерење';
$string['builder_add_sequence'] = 'Додај проверу тактованог низа';
$string['builder_add_step'] = 'Додај корак';
$string['builder_add_structural'] = 'Додај структурну проверу';
$string['builder_add_table'] = 'Додај проверу таблице истинитости из кола које је сада на табли';
$string['builder_allowed'] = 'Дозвољени типови компоненти за студенте (одвојени зарезом, празно за све)';
$string['builder_check_label'] = 'Назив провере (виде га студенти)';
$string['builder_clock'] = 'Такт';
$string['builder_clock_fall'] = 'Силазна ивица';
$string['builder_clock_node'] = 'Улаз такта';
$string['builder_clock_pulse'] = 'Импулс (горе и доле)';
$string['builder_clock_rise'] = 'Узлазна ивица';
$string['builder_component'] = 'Компонента';
$string['builder_dc_help'] = 'Изаберите шта се мери. Нови редови крећу од вредности у колу које је сада на табли. Закључајте компоненте које се мере, да студенти не могу да их уклоне.';
$string['builder_error_dc'] = 'За DC мерење је на табли потребно исправно DC коло са бар једном компонентом поред масе.';
$string['builder_error_expected'] = 'Изаберите бар један очекивани излаз.';
$string['builder_error_expr'] = 'Израз није исправан ({$a}).';
$string['builder_error_fill'] = 'Вредности не могу да се преузму са табле: коло није исправно, нема масу, у кратком је споју или му недостаје компонента из ове провере.';
$string['builder_error_labels'] = 'Сваки прекидач и свака LED морају имати јединствену ознаку, а израз сме да користи само те ознаке.';
$string['builder_error_measure'] = 'Додајте бар једно мерење и унесите број за сваку очекивану вредност.';
$string['builder_error_number'] = 'Унесите цео број.';
$string['builder_error_sequence'] = 'За тактовани низ је на табли потребно исправно дигитално коло са бар једном LED диодом.';
$string['builder_error_table'] = 'Ово коло нема таблицу истинитости: потребно је један до шест прекидача, бар једна LED, без меморијских елемената и без петљи.';
$string['builder_expected'] = 'Очекивана вредност';
$string['builder_expected_outputs'] = 'Очекивани излази';
$string['builder_expr'] = 'Булов израз (променљиве су ознаке прекидача и LED диода)';
$string['builder_expr_example'] = 'Пример: S = A ^ B; C = A & B';
$string['builder_fill'] = 'Преузми очекиване вредности са табле';
$string['builder_intro'] = 'Овде нацртајте почетно коло и закључајте оно што студенти не смеју да мењају. Провере додајте испод.';
$string['builder_list'] = 'Провере овог питања';
$string['builder_metric'] = 'Величина';
$string['builder_metric_current'] = 'Струја';
$string['builder_metric_led_lit'] = 'LED светли';
$string['builder_metric_led_safe'] = 'Струја кроз LED је у дозвољеној граници';
$string['builder_metric_voltage'] = 'Напон';
$string['builder_no_checks'] = 'Још нема провера.';
$string['builder_number'] = 'Број';
$string['builder_partial'] = 'Делимични бодови према уделу тачних редова';
$string['builder_remove'] = 'Уклони';
$string['builder_save_check'] = 'Сачувај проверу';
$string['builder_sequence_help'] = 'Коло креће од укључења, а кораци иду редом. Празан улаз задржава вредност из претходног корака; празан излаз се не проверава.';
$string['builder_set_inputs'] = 'Постави улазе';
$string['builder_step'] = 'Корак';
$string['builder_structural'] = 'Структурна провера';
$string['builder_test_checks'] = 'Тестирај провере на тренутном колу';
$string['builder_test_fail'] = 'ПАО';
$string['builder_test_pass'] = 'ПРОШАО';
$string['builder_test_summary'] = '{$a->passed} / {$a->total} провера прошло ({$a->percent}%)';
$string['builder_tolerance'] = 'Толеранција';
$string['builder_types'] = 'Типови компоненти, одвојени зарезом';
$string['builder_weight'] = 'Тежина';
$string['check_allowed_gates'] = 'Само дозвољене капије';
$string['check_boolean_expr'] = 'Булов израз';
$string['check_dc_measure'] = 'DC мерење';
$string['check_forbidden_gates'] = 'Забрањене капије';
$string['check_max_depth'] = 'Највећа дубина кола';
$string['check_max_gates'] = 'Највећи број капија';
$string['check_no_floating_inputs'] = 'Нема неповезаних улаза';
$string['check_sequential_vectors'] = 'Тактовани низ';
$string['check_truth_table'] = 'Таблица истинитости';
$string['checks'] = 'Провере (JSON)';
$string['checks_help'] = 'JSON листа провера са тежинама које сервер извршава над предатим колом: truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates и no_floating_inputs. Оцена је пондерисани удео успешних провера. Обично провере додајете у алату изнад, а ово поље их прати.';
$string['circuit_bad_contents'] = 'садржај ROM-а није исправан';
$string['circuit_bad_ic'] = 'дефиниција интегрисаног кола није исправна';
$string['circuit_bad_pin'] = 'жица води до прикључка који не постоји';
$string['circuit_bad_prop'] = 'вредност компоненте је изван дозвољеног опсега';
$string['circuit_bad_width'] = 'ширина магистрале није дозвољена';
$string['circuit_duplicate_id'] = 'две компоненте или жице имају исти id';
$string['circuit_limit'] = 'има превише компоненти или жица';
$string['circuit_multi_driver'] = 'два излаза су повезана на исти улаз';
$string['circuit_recursion'] = 'интегрисано коло садржи само себе';
$string['circuit_schema'] = 'формат података није познат';
$string['circuit_unknown_ic'] = 'недостаје дефиниција интегрисаног кола';
$string['circuit_unknown_type'] = 'има компоненту непознатог типа';
$string['circuit_width'] = 'жица спаја магистралу са прикључком друге ширине';
$string['clock_fall'] = 'опадајућа ивица';
$string['clock_pulse'] = 'импулс';
$string['clock_rise'] = 'растућа ивица';
$string['detail_dc_measures'] = 'Тачних DC мерења: {$a}';
$string['detail_dc_no_ground'] = 'Једносмерно коло нема референтну масу (0 V)';
$string['detail_dc_short_circuit'] = 'У једносмерном колу постоји кратак спој';
$string['detail_depth'] = 'Дубина {$a} (дубина/дозвољено)';
$string['detail_depth_loop'] = 'Коло има повратну петљу па дубина није дефинисана';
$string['detail_expression_error'] = 'Израз ове провере није исправан ({$a})';
$string['detail_floating'] = 'Неповезани улази: {$a}';
$string['detail_floating_none'] = 'Сви улази су повезани';
$string['detail_gates'] = 'Коришћено капија {$a} (коришћено/дозвољено)';
$string['detail_missing_node'] = 'Коло нема одговарајући прекидач или LED са ознаком {$a}';
$string['detail_no_gates'] = 'Коло без капија не добија поене за ово';
$string['detail_rows'] = 'Тачних редова: {$a}';
$string['detail_types_bad'] = 'Компоненте које нису дозвољене: {$a}';
$string['detail_types_ok'] = 'Коришћене су само дозвољене компоненте';
$string['error_answer_size'] = 'Коло је веће од дозвољених 256 KB.';
$string['error_check_node'] = 'Провера {$a} се позива на компоненту коју почетно коло не садржи.';
$string['error_check_params'] = 'Провера {$a} има недостајуће или неисправне параметре.';
$string['error_check_type'] = 'Провера {$a} има непознат тип.';
$string['error_check_weight'] = 'Провера {$a} мора имати тежину већу од 0.';
$string['error_checks_json'] = 'Провере морају бити JSON листа.';
$string['error_circuit'] = 'Ово није исправно LogicLab коло ({$a}).';
$string['error_expression_duplicate'] = 'Израз провере {$a} два пута додељује исти излаз.';
$string['error_expression_limit'] = 'Израз провере {$a} има превише променљивих.';
$string['error_expression_syntax'] = 'Израз провере {$a} има синтаксну грешку.';
$string['error_expression_unknown_variable'] = 'Израз провере {$a} користи променљиву која није међу њеним улазима.';
$string['error_forbidden_type'] = 'Коло користи компоненту која није дозвољена у овом питању: {$a}';
$string['error_locked_node'] = 'Закључана компонента је измењена или уклоњена: {$a}';
$string['error_locked_wire'] = 'Закључана жица је уклоњена: {$a}';
$string['gates_used'] = 'Коришћено компоненти: {$a}';
$string['logiclabheader'] = 'LogicLab коло';
$string['noresponse'] = 'Коло није предато.';
$string['pleasebuildcircuit'] = 'Нацртајте коло.';
$string['pluginname'] = 'LogicLab коло';
$string['pluginname_help'] = 'Студент црта, допуњава или поправља коло дигиталне логике у прегледачу. Сервер га проверава према таблици истинитости, изразима, тактованим низовима и правилима о структури.';
$string['pluginnameadding'] = 'Додавање LogicLab питања са колом';
$string['pluginnameediting'] = 'Измена LogicLab питања са колом';
$string['pluginnamesummary'] = 'Студент црта, допуњава или поправља коло дигиталне логике. Сервер га проверава према таблици истинитости, изразима, тактованим низовима и правилима о структури.';
$string['privacy:metadata'] = 'LogicLab тип питања не чува личне податке осим одговора које Moodle чува за свако питање.';
$string['rows_expected'] = 'Очекивано';
$string['rows_got'] = 'Добијено';
$string['rows_inputs'] = 'Улази';
$string['showanalyzer'] = 'Прикажи студенту таблицу истинитости и изразе';
$string['showanalyzer_help'] = 'Када је искључено, панел анализе је скривен током покушаја, што је потребно на испиту.';
$string['startcircuit'] = 'Почетно коло (JSON)';
$string['startcircuit_help'] = 'Коло logiclab-v1 од ког студент почиње. Компоненте и жице означене као закључане не могу да се мењају ни бришу, а сервер их враћа при оцењивању. Опциона листа constraints.allowedTypes ограничава компоненте које студент сме да користи. Обично коло уређујете у алату изнад, а ово поље га прати.';
$string['summary'] = 'Коло са {$a->gates} компоненти: прошло је {$a->passed} од {$a->total} провера ({$a->percent}%)';
