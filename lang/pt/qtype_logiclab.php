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
 * Strings for component 'qtype_logiclab', language 'pt'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Dicas do Lab Tutor';
$string['aihints_desc'] = 'Permitir que os estudantes peçam dicas progressivas ao Lab Tutor nesta questão';
$string['aihints_help'] = 'Quando ativado e o plugin opcional Lab Tutor (local_labtutor) estiver ativo no site, os estudantes podem pedir dicas progressivas sem ver a solução.';
$string['builder_add_check'] = 'Adicionar verificação';
$string['builder_add_dc'] = 'Adicionar verificação de medição CC';
$string['builder_add_expr'] = 'Adicionar verificação a partir de expressão';
$string['builder_add_measure'] = 'Adicionar medição';
$string['builder_add_sequence'] = 'Adicionar verificação de sequência com clock';
$string['builder_add_step'] = 'Adicionar passo';
$string['builder_add_structural'] = 'Adicionar verificação estrutural';
$string['builder_add_table'] = 'Adicionar verificação de tabela-verdade do circuito atual na placa';
$string['builder_allowed'] = 'Tipos de componentes permitidos para estudantes (separados por vírgulas, vazio para todos)';
$string['builder_check_label'] = 'Nome da verificação (exibido aos estudantes)';
$string['builder_clock'] = 'Clock';
$string['builder_clock_fall'] = 'Borda de descida';
$string['builder_clock_node'] = 'Entrada de clock';
$string['builder_clock_pulse'] = 'Pulso (subida e descida)';
$string['builder_clock_rise'] = 'Borda de subida';
$string['builder_component'] = 'Componente';
$string['builder_dc_help'] = 'Escolha o que é medido. Novas linhas começam com o valor do circuito atual na placa. Bloqueie os componentes medidos para que os estudantes não possam removê-los.';
$string['builder_error_dc'] = 'Uma medição CC precisa de um circuito CC válido na placa, com pelo menos um componente além do terra.';
$string['builder_error_expected'] = 'Escolha pelo menos uma saída esperada.';
$string['builder_error_expr'] = 'A expressão não é válida ({$a}).';
$string['builder_error_fill'] = 'Não foi possível obter os valores da placa: o circuito não é válido, não tem terra, está em curto-circuito ou falta um componente desta verificação.';
$string['builder_error_labels'] = 'Cada chave e LED precisa de um rótulo único, e a expressão só pode usar esses rótulos.';
$string['builder_error_measure'] = 'Adicione pelo menos uma medição e informe um número para cada valor esperado.';
$string['builder_error_number'] = 'Informe um número inteiro.';
$string['builder_error_sequence'] = 'Uma sequência com clock precisa de um circuito digital válido com pelo menos um LED na placa.';
$string['builder_error_table'] = 'Este circuito não tem tabela-verdade: ele precisa de uma a seis chaves, pelo menos um LED, sem elementos de memória e sem laços.';
$string['builder_expected'] = 'Valor esperado';
$string['builder_expected_outputs'] = 'Saídas esperadas';
$string['builder_expr'] = 'Expressão booleana (as variáveis são os rótulos das chaves e LEDs)';
$string['builder_expr_example'] = 'Exemplo: S = A ^ B; C = A & B';
$string['builder_fill'] = 'Obter os valores esperados da placa';
$string['builder_intro'] = 'Monte aqui o circuito inicial e bloqueie o que os estudantes não devem alterar. Adicione as verificações abaixo.';
$string['builder_list'] = 'Verificações desta questão';
$string['builder_metric'] = 'Grandeza';
$string['builder_metric_current'] = 'Corrente';
$string['builder_metric_led_lit'] = 'LED aceso';
$string['builder_metric_led_safe'] = 'Corrente do LED dentro do limite';
$string['builder_metric_voltage'] = 'Tensão';
$string['builder_no_checks'] = 'Nenhuma verificação ainda.';
$string['builder_number'] = 'Número';
$string['builder_partial'] = 'Crédito parcial pela proporção de linhas corretas';
$string['builder_remove'] = 'Remover';
$string['builder_save_check'] = 'Salvar verificação';
$string['builder_sequence_help'] = 'O circuito inicia na energização e os passos executam em ordem. Uma entrada vazia mantém o valor do passo anterior; uma saída vazia não é verificada.';
$string['builder_set_inputs'] = 'Definir entradas';
$string['builder_step'] = 'Passo';
$string['builder_structural'] = 'Verificação estrutural';
$string['builder_test_checks'] = 'Testar verificações no circuito atual';
$string['builder_test_fail'] = 'FALHOU';
$string['builder_test_pass'] = 'PASSOU';
$string['builder_test_summary'] = '{$a->passed} / {$a->total} verificações aprovadas ({$a->percent}%)';
$string['builder_tolerance'] = 'Tolerância';
$string['builder_types'] = 'Tipos de componentes, separados por vírgulas';
$string['builder_weight'] = 'Peso';
$string['check_allowed_gates'] = 'Apenas portas permitidas';
$string['check_boolean_expr'] = 'Expressão booleana';
$string['check_dc_measure'] = 'Medição CC';
$string['check_forbidden_gates'] = 'Portas proibidas';
$string['check_max_depth'] = 'Profundidade máxima do circuito';
$string['check_max_gates'] = 'Número máximo de portas';
$string['check_no_floating_inputs'] = 'Sem entradas desconectadas';
$string['check_sequential_vectors'] = 'Sequência com clock';
$string['check_truth_table'] = 'Tabela-verdade';
$string['checks'] = 'Verificações (JSON)';
$string['checks_help'] = 'Uma lista JSON de verificações ponderadas que o servidor executa no circuito enviado: truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates e no_floating_inputs. A nota é a proporção ponderada de verificações aprovadas. Normalmente você adiciona verificações no editor acima e este campo acompanha.';
$string['circuit_bad_contents'] = 'o conteúdo de uma ROM não é válido';
$string['circuit_bad_ic'] = 'a definição de um circuito integrado não é válida';
$string['circuit_bad_pin'] = 'um fio leva a um pino que não existe';
$string['circuit_bad_prop'] = 'um valor de um componente está fora da faixa permitida';
$string['circuit_bad_width'] = 'a largura de um barramento não é permitida';
$string['circuit_duplicate_id'] = 'dois componentes ou fios têm o mesmo id';
$string['circuit_limit'] = 'há componentes ou fios demais';
$string['circuit_multi_driver'] = 'duas saídas estão conectadas à mesma entrada';
$string['circuit_recursion'] = 'um circuito integrado contém a si mesmo';
$string['circuit_schema'] = 'o formato dos dados é desconhecido';
$string['circuit_unknown_ic'] = 'falta a definição de um circuito integrado';
$string['circuit_unknown_type'] = 'há um componente de tipo desconhecido';
$string['circuit_width'] = 'um fio conecta um barramento a um pino de outra largura';
$string['clock_fall'] = 'borda de descida';
$string['clock_pulse'] = 'pulso';
$string['clock_rise'] = 'borda de subida';
$string['detail_dc_measures'] = '{$a} medições CC correspondentes';
$string['detail_dc_no_ground'] = 'O circuito CC não tem nó de referência de terra (0 V)';
$string['detail_dc_short_circuit'] = 'O circuito CC possui um curto-circuito';
$string['detail_depth'] = 'Profundidade {$a} (profundidade/permitida)';
$string['detail_depth_loop'] = 'O circuito tem um laço de realimentação, então sua profundidade é indefinida';
$string['detail_expression_error'] = 'A expressão desta verificação é inválida ({$a})';
$string['detail_floating'] = 'Entradas desconectadas: {$a}';
$string['detail_floating_none'] = 'Todas as entradas estão conectadas';
$string['detail_gates'] = 'Usadas {$a} portas (usadas/permitidas)';
$string['detail_missing_node'] = 'O circuito não tem chave ou LED adequado com o id {$a}';
$string['detail_no_gates'] = 'Um circuito sem portas não recebe pontos por isto';
$string['detail_rows'] = '{$a} linhas corretas';
$string['detail_types_bad'] = 'Componentes não permitidos: {$a}';
$string['detail_types_ok'] = 'Apenas componentes permitidos são usados';
$string['error_answer_size'] = 'O circuito é maior que o limite permitido de 256 KB.';
$string['error_check_node'] = 'A verificação {$a} refere-se a um componente que não existe no circuito inicial.';
$string['error_check_params'] = 'A verificação {$a} tem parâmetros ausentes ou inválidos.';
$string['error_check_type'] = 'A verificação {$a} tem um tipo desconhecido.';
$string['error_check_weight'] = 'A verificação {$a} precisa de um peso maior que 0.';
$string['error_checks_json'] = 'As verificações devem ser uma lista JSON.';
$string['error_circuit'] = 'Este não é um circuito LogicLab válido ({$a}).';
$string['error_expression_duplicate'] = 'A expressão da verificação {$a} atribui a mesma saída duas vezes.';
$string['error_expression_limit'] = 'A expressão da verificação {$a} tem variáveis demais.';
$string['error_expression_syntax'] = 'A expressão da verificação {$a} tem um erro de sintaxe.';
$string['error_expression_unknown_variable'] = 'A expressão da verificação {$a} usa uma variável que não está nas suas entradas.';
$string['error_forbidden_type'] = 'O circuito usa um componente não permitido nesta questão: {$a}';
$string['error_locked_node'] = 'Um componente bloqueado foi alterado ou removido: {$a}';
$string['error_locked_wire'] = 'Um fio bloqueado foi removido: {$a}';
$string['gates_used'] = 'Componentes usados: {$a}';
$string['logiclabheader'] = 'Circuito LogicLab';
$string['noresponse'] = 'Nenhum circuito enviado.';
$string['pleasebuildcircuit'] = 'Por favor, monte o circuito.';
$string['pluginname'] = 'Circuito LogicLab';
$string['pluginname_help'] = 'O estudante monta, completa ou repara um circuito lógico digital no navegador. O servidor o verifica por tabela-verdade, expressões, sequências com clock e regras de estrutura.';
$string['pluginnameadding'] = 'Adicionando uma questão de circuito LogicLab';
$string['pluginnameediting'] = 'Editando uma questão de circuito LogicLab';
$string['pluginnamesummary'] = 'O estudante monta, completa ou repara um circuito lógico digital. O servidor o verifica por tabela-verdade, expressões, sequências com clock e regras de estrutura.';
$string['privacy:metadata'] = 'O tipo de questão LogicLab não armazena nenhum dado pessoal além das respostas que o Moodle armazena para cada questão.';
$string['rows_expected'] = 'Esperado';
$string['rows_got'] = 'Obtido';
$string['rows_inputs'] = 'Entradas';
$string['showanalyzer'] = 'Mostrar a tabela-verdade e as expressões ao estudante';
$string['showanalyzer_help'] = 'Quando desativado, o painel do analisador fica oculto durante a tentativa, ideal para provas.';
$string['startcircuit'] = 'Circuito inicial (JSON)';
$string['startcircuit_help'] = 'O circuito logiclab-v1 do qual o estudante parte. Componentes e fios marcados como bloqueados não podem ser alterados ou removidos, e o servidor os restaura ao avaliar. A lista opcional constraints.allowedTypes limita os componentes permitidos. Normalmente você edita o circuito no editor acima e este campo acompanha.';
$string['summary'] = 'Circuito com {$a->gates} componentes: {$a->passed} de {$a->total} verificações aprovadas ({$a->percent}%)';
