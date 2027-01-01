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
 * Strings for component 'qtype_logiclab', language 'es'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Pistas de Lab Tutor';
$string['aihints_desc'] = 'Permitir que los estudiantes pidan pistas progresivas a Lab Tutor en esta pregunta';
$string['aihints_help'] = 'Cuando está activado y la extensión opcional Lab Tutor (local_labtutor) está activa en el sitio, los estudiantes pueden pedir pistas progresivas sin ver la solución.';
$string['builder_add_check'] = 'Añadir comprobación';
$string['builder_add_dc'] = 'Añadir comprobación de medida CC';
$string['builder_add_expr'] = 'Añadir comprobación desde expresión';
$string['builder_add_measure'] = 'Añadir medida';
$string['builder_add_sequence'] = 'Añadir comprobación de secuencia sincronizada';
$string['builder_add_step'] = 'Añadir paso';
$string['builder_add_structural'] = 'Añadir comprobación estructural';
$string['builder_add_table'] = 'Añadir comprobación de tabla de verdad desde el circuito actual';
$string['builder_allowed'] = 'Tipos de componentes permitidos para estudiantes (separados por comas, vacío para todos)';
$string['builder_check_label'] = 'Nombre de la comprobación (visible para estudiantes)';
$string['builder_clock'] = 'Reloj';
$string['builder_clock_fall'] = 'Flanco de bajada';
$string['builder_clock_node'] = 'Entrada de reloj';
$string['builder_clock_pulse'] = 'Pulso (subida y bajada)';
$string['builder_clock_rise'] = 'Flanco de subida';
$string['builder_component'] = 'Componente';
$string['builder_dc_help'] = 'Elija qué se mide. Las nuevas filas parten del valor en el circuito actual. Bloquee los componentes medidos para que los estudiantes no puedan eliminarlos.';
$string['builder_error_dc'] = 'Una medida de CC necesita un circuito de CC válido en la placa, con al menos un componente además de la masa.';
$string['builder_error_expected'] = 'Elija al menos una salida esperada.';
$string['builder_error_expr'] = 'La expresión no es válida ({$a}).';
$string['builder_error_fill'] = 'No se pueden tomar los valores de la placa: el circuito no es válido, no tiene masa, tiene un cortocircuito o falta un componente de esta comprobación.';
$string['builder_error_labels'] = 'Cada interruptor y LED necesita una etiqueta única, y la expresión solo puede usar esas etiquetas.';
$string['builder_error_measure'] = 'Añada al menos una medida e introduzca un número para cada valor esperado.';
$string['builder_error_number'] = 'Introduzca un número entero.';
$string['builder_error_sequence'] = 'Una secuencia sincronizada necesita un circuito digital válido con al menos un LED en la placa.';
$string['builder_error_table'] = 'Este circuito no tiene tabla de verdad: necesita de uno a seis interruptores, al menos un LED, sin elementos de memoria ni bucles.';
$string['builder_expected'] = 'Valor esperado';
$string['builder_expected_outputs'] = 'Salidas esperadas';
$string['builder_expr'] = 'Expresión booleana (las variables son las etiquetas de los interruptores y LED)';
$string['builder_expr_example'] = 'Ejemplo: S = A ^ B; C = A & B';
$string['builder_fill'] = 'Tomar los valores esperados de la placa';
$string['builder_intro'] = 'Construya aquí el circuito inicial y bloquee lo que los estudiantes no deben cambiar. Añada las comprobaciones debajo.';
$string['builder_list'] = 'Comprobaciones de esta pregunta';
$string['builder_metric'] = 'Magnitud';
$string['builder_metric_current'] = 'Corriente';
$string['builder_metric_led_lit'] = 'LED encendido';
$string['builder_metric_led_safe'] = 'Corriente del LED dentro de su límite';
$string['builder_metric_voltage'] = 'Tensión';
$string['builder_no_checks'] = 'Todavía no hay comprobaciones.';
$string['builder_number'] = 'Número';
$string['builder_partial'] = 'Puntuación parcial según la proporción de filas correctas';
$string['builder_remove'] = 'Eliminar';
$string['builder_save_check'] = 'Guardar comprobación';
$string['builder_sequence_help'] = 'El circuito parte del encendido y los pasos se ejecutan en orden. Una entrada vacía mantiene su valor del paso anterior; una salida vacía no se comprueba.';
$string['builder_set_inputs'] = 'Fijar entradas';
$string['builder_step'] = 'Paso';
$string['builder_structural'] = 'Comprobación estructural';
$string['builder_test_checks'] = 'Probar comprobaciones en el circuito actual';
$string['builder_test_fail'] = 'FALLO';
$string['builder_test_pass'] = 'OK';
$string['builder_test_summary'] = '{$a->passed} / {$a->total} comprobaciones superadas ({$a->percent}%)';
$string['builder_tolerance'] = 'Tolerancia';
$string['builder_types'] = 'Tipos de componentes, separados por comas';
$string['builder_weight'] = 'Peso';
$string['check_allowed_gates'] = 'Solo puertas permitidas';
$string['check_boolean_expr'] = 'Expresión booleana';
$string['check_dc_measure'] = 'Medida CC';
$string['check_forbidden_gates'] = 'Puertas prohibidas';
$string['check_max_depth'] = 'Profundidad máxima del circuito';
$string['check_max_gates'] = 'Número máximo de puertas';
$string['check_no_floating_inputs'] = 'Sin entradas desconectadas';
$string['check_sequential_vectors'] = 'Secuencia sincronizada';
$string['check_truth_table'] = 'Tabla de verdad';
$string['checks'] = 'Comprobaciones (JSON)';
$string['checks_help'] = 'Una lista JSON de comprobaciones ponderadas que el servidor ejecuta sobre el circuito enviado: truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates y no_floating_inputs. La nota es la proporción ponderada de comprobaciones superadas. Normalmente se añaden con el editor superior y este campo se actualiza solo.';
$string['circuit_bad_contents'] = 'el contenido de una ROM no es válido';
$string['circuit_bad_ic'] = 'la definición de un circuito integrado no es válida';
$string['circuit_bad_pin'] = 'un cable lleva a un pin que no existe';
$string['circuit_bad_prop'] = 'un valor de un componente está fuera del rango permitido';
$string['circuit_bad_width'] = 'el ancho de un bus no está permitido';
$string['circuit_duplicate_id'] = 'dos componentes o cables tienen el mismo id';
$string['circuit_limit'] = 'tiene demasiados componentes o cables';
$string['circuit_multi_driver'] = 'dos salidas están conectadas a la misma entrada';
$string['circuit_recursion'] = 'un circuito integrado se contiene a sí mismo';
$string['circuit_schema'] = 'se desconoce el formato de los datos';
$string['circuit_unknown_ic'] = 'falta la definición de un circuito integrado';
$string['circuit_unknown_type'] = 'tiene un componente de un tipo desconocido';
$string['circuit_width'] = 'un cable conecta un bus con un pin de otro ancho';
$string['clock_fall'] = 'flanco de bajada';
$string['clock_pulse'] = 'pulso';
$string['clock_rise'] = 'flanco de subida';
$string['detail_dc_measures'] = '{$a} medidas CC coincidentes';
$string['detail_dc_no_ground'] = 'El circuito CC no tiene nodo de referencia de masa (0 V)';
$string['detail_dc_short_circuit'] = 'El circuito CC tiene un cortocircuito';
$string['detail_depth'] = 'Profundidad {$a} (profundidad/permitida)';
$string['detail_depth_loop'] = 'El circuito tiene un lazo de realimentación, por lo que su profundidad no está definida';
$string['detail_expression_error'] = 'La expresión de esta comprobación no es válida ({$a})';
$string['detail_floating'] = 'Entradas desconectadas: {$a}';
$string['detail_floating_none'] = 'Todas las entradas están conectadas';
$string['detail_gates'] = 'Usadas {$a} puertas (usadas/permitidas)';
$string['detail_missing_node'] = 'El circuito no tiene ningún interruptor o LED adecuado con el id {$a}';
$string['detail_no_gates'] = 'Un circuito sin puertas no obtiene puntos por esto';
$string['detail_rows'] = '{$a} filas correctas';
$string['detail_types_bad'] = 'Componentes no permitidos: {$a}';
$string['detail_types_ok'] = 'Solo se utilizan componentes permitidos';
$string['error_answer_size'] = 'El circuito supera el límite permitido de 256 KB.';
$string['error_check_node'] = 'La comprobación {$a} hace referencia a un componente que no está en el circuito inicial.';
$string['error_check_params'] = 'La comprobación {$a} tiene parámetros faltantes o no válidos.';
$string['error_check_type'] = 'La comprobación {$a} tiene un tipo desconocido.';
$string['error_check_weight'] = 'La comprobación {$a} necesita un peso mayor que 0.';
$string['error_checks_json'] = 'Las comprobaciones deben ser una lista JSON.';
$string['error_circuit'] = 'Este no es un circuito LogicLab válido ({$a}).';
$string['error_expression_duplicate'] = 'La expresión de la comprobación {$a} asigna dos veces la misma salida.';
$string['error_expression_limit'] = 'La expresión de la comprobación {$a} tiene demasiadas variables.';
$string['error_expression_syntax'] = 'La expresión de la comprobación {$a} tiene un error de sintaxis.';
$string['error_expression_unknown_variable'] = 'La expresión de la comprobación {$a} usa una variable que no está en sus entradas.';
$string['error_forbidden_type'] = 'El circuito utiliza un componente no permitido en esta pregunta: {$a}';
$string['error_locked_node'] = 'Se modificó o eliminó un componente bloqueado: {$a}';
$string['error_locked_wire'] = 'Se eliminó un cable bloqueado: {$a}';
$string['gates_used'] = 'Componentes usados: {$a}';
$string['logiclabheader'] = 'Circuito LogicLab';
$string['noresponse'] = 'No se envió ningún circuito.';
$string['pleasebuildcircuit'] = 'Por favor, construya el circuito.';
$string['pluginname'] = 'Circuito LogicLab';
$string['pluginname_help'] = 'El estudiante construye, completa o repara un circuito lógico digital en el navegador. El servidor lo comprueba mediante tablas de verdad, expresiones, secuencias sincronizadas y reglas de estructura.';
$string['pluginnameadding'] = 'Añadir una pregunta de circuito LogicLab';
$string['pluginnameediting'] = 'Editar una pregunta de circuito LogicLab';
$string['pluginnamesummary'] = 'El estudiante construye, completa o repara un circuito lógico digital. El servidor lo comprueba mediante tablas de verdad, expresiones, secuencias sincronizadas y reglas de estructura.';
$string['privacy:metadata'] = 'El tipo de pregunta LogicLab no almacena ningún dato personal más allá de las respuestas que Moodle guarda para cada pregunta.';
$string['rows_expected'] = 'Esperado';
$string['rows_got'] = 'Obtenido';
$string['rows_inputs'] = 'Entradas';
$string['showanalyzer'] = 'Mostrar la tabla de verdad y las expresiones al estudiante';
$string['showanalyzer_help'] = 'Cuando está desactivado, el panel del analizador se oculta durante el intento, lo ideal para un examen.';
$string['startcircuit'] = 'Circuito inicial (JSON)';
$string['startcircuit_help'] = 'El circuito logiclab-v1 del que parte el estudiante. Los componentes y cables bloqueados no se pueden cambiar ni eliminar, y el servidor los restaura al calificar. La lista opcional constraints.allowedTypes limita los componentes permitidos. Normalmente se edita en el editor superior y este campo se actualiza solo.';
$string['summary'] = 'Circuito con {$a->gates} componentes: {$a->passed} de {$a->total} comprobaciones superadas ({$a->percent}%)';
