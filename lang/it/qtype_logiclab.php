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
 * Strings for component 'qtype_logiclab', language 'it'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Suggerimenti Lab Tutor';
$string['aihints_desc'] = 'Consenti agli studenti di chiedere suggerimenti progressivi a Lab Tutor per questa domanda';
$string['aihints_help'] = 'Quando è attivo e il plugin facoltativo Lab Tutor (local_labtutor) è abilitato sul sito, gli studenti possono chiedere suggerimenti progressivi senza vedere la soluzione.';
$string['builder_add_check'] = 'Aggiungi controllo';
$string['builder_add_dc'] = 'Aggiungi controllo di misura CC';
$string['builder_add_expr'] = 'Aggiungi controllo da espressione';
$string['builder_add_measure'] = 'Aggiungi misura';
$string['builder_add_sequence'] = 'Aggiungi controllo di sequenza sincronizzata';
$string['builder_add_step'] = 'Aggiungi passo';
$string['builder_add_structural'] = 'Aggiungi controllo strutturale';
$string['builder_add_table'] = 'Aggiungi controllo tavola di verità dal circuito attuale sulla scheda';
$string['builder_allowed'] = 'Tipi di componenti consentiti per gli studenti (separati da virgole, vuoto per tutti)';
$string['builder_check_label'] = 'Nome del controllo (mostrato agli studenti)';
$string['builder_clock'] = 'Clock';
$string['builder_clock_fall'] = 'Fronte di discesa';
$string['builder_clock_node'] = 'Ingresso di clock';
$string['builder_clock_pulse'] = 'Impulso (salita e discesa)';
$string['builder_clock_rise'] = 'Fronte di salita';
$string['builder_component'] = 'Componente';
$string['builder_dc_help'] = 'Scegli cosa misurare. Le nuove righe partono dal valore nel circuito attuale sulla scheda. Blocca i componenti misurati in modo che gli studenti non possano rimuoverli.';
$string['builder_error_dc'] = 'Una misura CC richiede un circuito CC valido sulla scheda, con almeno un componente oltre alla massa.';
$string['builder_error_expected'] = 'Scegli almeno un\'uscita attesa.';
$string['builder_error_expr'] = 'L\'espressione non è valida ({$a}).';
$string['builder_error_fill'] = 'Impossibile prelevare i valori dalla scheda: il circuito non è valido, non ha massa, è in cortocircuito o manca un componente di questo controllo.';
$string['builder_error_labels'] = 'Ogni interruttore e LED deve avere un\'etichetta univoca e l\'espressione può usare solo tali etichette.';
$string['builder_error_measure'] = 'Aggiungi almeno una misura e inserisci un numero per ciascun valore atteso.';
$string['builder_error_number'] = 'Inserisci un numero intero.';
$string['builder_error_sequence'] = 'Una sequenza sincronizzata richiede un circuito digitale valido con almeno un LED sulla scheda.';
$string['builder_error_table'] = 'Questo circuito non ha tavola di verità: servono da uno a sei interruttori, almeno un LED, nessun elemento di memoria e nessun ciclo.';
$string['builder_expected'] = 'Valore atteso';
$string['builder_expected_outputs'] = 'Uscite attese';
$string['builder_expr'] = 'Espressione booleana (le variabili sono le etichette degli interruttori e dei LED)';
$string['builder_expr_example'] = 'Esempio: S = A ^ B; C = A & B';
$string['builder_fill'] = 'Prendi i valori attesi dalla scheda';
$string['builder_intro'] = 'Costruisci qui il circuito iniziale e blocca ciò che gli studenti non devono modificare. Aggiungi i controlli qui sotto.';
$string['builder_list'] = 'Controlli di questa domanda';
$string['builder_metric'] = 'Grandezza';
$string['builder_metric_current'] = 'Corrente';
$string['builder_metric_led_lit'] = 'LED acceso';
$string['builder_metric_led_safe'] = 'Corrente del LED entro il limite';
$string['builder_metric_voltage'] = 'Tensione';
$string['builder_no_checks'] = 'Nessun controllo ancora.';
$string['builder_number'] = 'Numero';
$string['builder_partial'] = 'Punteggio parziale in base alla quota di righe corrette';
$string['builder_remove'] = 'Rimuovi';
$string['builder_save_check'] = 'Salva controllo';
$string['builder_sequence_help'] = 'Il circuito parte dall\'accensione e i passi vengono eseguiti in ordine. Un ingresso vuoto mantiene il valore del passo precedente; un\'uscita vuota non viene controllata.';
$string['builder_set_inputs'] = 'Imposta ingressi';
$string['builder_step'] = 'Passo';
$string['builder_structural'] = 'Controllo strutturale';
$string['builder_test_checks'] = 'Testa i controlli sul circuito corrente';
$string['builder_test_fail'] = 'FALLITO';
$string['builder_test_pass'] = 'SUPERATO';
$string['builder_test_summary'] = '{$a->passed} / {$a->total} controlli superati ({$a->percent}%)';
$string['builder_tolerance'] = 'Tolleranza';
$string['builder_types'] = 'Tipi di componenti, separati da virgole';
$string['builder_weight'] = 'Peso';
$string['check_allowed_gates'] = 'Solo porte consentite';
$string['check_boolean_expr'] = 'Espressione booleana';
$string['check_dc_measure'] = 'Misura CC';
$string['check_forbidden_gates'] = 'Porte vietate';
$string['check_max_depth'] = 'Profondità massima del circuito';
$string['check_max_gates'] = 'Numero massimo di porte';
$string['check_no_floating_inputs'] = 'Nessun ingresso scollegato';
$string['check_sequential_vectors'] = 'Sequenza sincronizzata';
$string['check_truth_table'] = 'Tavola di verità';
$string['checks'] = 'Controlli (JSON)';
$string['checks_help'] = 'Un elenco JSON di controlli ponderati che il server esegue sul circuito inviato: truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates e no_floating_inputs. Il voto è la quota ponderata di controlli superati. Di norma si aggiungono i controlli con l\'editor sopra e questo campo si aggiorna.';
$string['circuit_bad_contents'] = 'il contenuto di una ROM non è valido';
$string['circuit_bad_ic'] = 'la definizione di un circuito integrato non è valida';
$string['circuit_bad_pin'] = 'un filo conduce a un pin inesistente';
$string['circuit_bad_prop'] = 'un valore di un componente è fuori dall\'intervallo consentito';
$string['circuit_bad_width'] = 'la larghezza di un bus non è consentita';
$string['circuit_duplicate_id'] = 'due componenti o fili hanno lo stesso id';
$string['circuit_limit'] = 'contiene troppi componenti o fili';
$string['circuit_multi_driver'] = 'due uscite sono collegate allo stesso ingresso';
$string['circuit_recursion'] = 'un circuito integrato contiene se stesso';
$string['circuit_schema'] = 'il formato dei dati è sconosciuto';
$string['circuit_unknown_ic'] = 'manca la definizione di un circuito integrato';
$string['circuit_unknown_type'] = 'contiene un componente di tipo sconosciuto';
$string['circuit_width'] = 'un filo collega un bus a un pin di larghezza diversa';
$string['clock_fall'] = 'fronte di discesa';
$string['clock_pulse'] = 'impulso';
$string['clock_rise'] = 'fronte di salita';
$string['detail_dc_measures'] = '{$a} misure CC corrispondenti';
$string['detail_dc_no_ground'] = 'Il circuito CC non ha un nodo di riferimento di massa (0 V)';
$string['detail_dc_short_circuit'] = 'Il circuito CC presenta un cortocircuito';
$string['detail_depth'] = 'Profondità {$a} (profondità/consentita)';
$string['detail_depth_loop'] = 'Il circuito ha un ciclo di retroazione, quindi la sua profondità non è definita';
$string['detail_expression_error'] = 'L\'espressione di questo controllo non è valida ({$a})';
$string['detail_floating'] = 'Ingressi scollegati: {$a}';
$string['detail_floating_none'] = 'Tutti gli ingressi sono collegati';
$string['detail_gates'] = 'Usate {$a} porte (usate/consentite)';
$string['detail_missing_node'] = 'Il circuito non contiene alcun interruttore o LED adatto con id {$a}';
$string['detail_no_gates'] = 'Un circuito senza porte non ottiene punti per questo';
$string['detail_rows'] = '{$a} righe corrette';
$string['detail_types_bad'] = 'Componenti non consentiti: {$a}';
$string['detail_types_ok'] = 'Sono usati solo componenti consentiti';
$string['error_answer_size'] = 'Il circuito supera il limite consentito di 256 KB.';
$string['error_check_node'] = 'Il controllo {$a} fa riferimento a un componente non presente nel circuito iniziale.';
$string['error_check_params'] = 'Il controllo {$a} ha parametri mancanti o non validi.';
$string['error_check_type'] = 'Il controllo {$a} ha un tipo sconosciuto.';
$string['error_check_weight'] = 'Il controllo {$a} richiede un peso maggiore di 0.';
$string['error_checks_json'] = 'I controlli devono essere un elenco JSON.';
$string['error_circuit'] = 'Questo non è un circuito LogicLab valido ({$a}).';
$string['error_expression_duplicate'] = 'L\'espressione del controllo {$a} assegna due volte la stessa uscita.';
$string['error_expression_limit'] = 'L\'espressione del controllo {$a} ha troppe variabili.';
$string['error_expression_syntax'] = 'L\'espressione del controllo {$a} contiene un errore di sintassi.';
$string['error_expression_unknown_variable'] = 'L\'espressione del controllo {$a} usa una variabile non presente tra i suoi ingressi.';
$string['error_forbidden_type'] = 'Il circuito usa un componente non consentito in questa domanda: {$a}';
$string['error_locked_node'] = 'Un componente bloccato è stato modificato o rimosso: {$a}';
$string['error_locked_wire'] = 'Un collegamento bloccato è stato rimosso: {$a}';
$string['gates_used'] = 'Componenti usati: {$a}';
$string['logiclabheader'] = 'Circuito LogicLab';
$string['noresponse'] = 'Nessun circuito inviato.';
$string['pleasebuildcircuit'] = 'Costruisci il circuito.';
$string['pluginname'] = 'Circuito LogicLab';
$string['pluginname_help'] = 'Lo studente costruisce, completa o ripara un circuito logico digitale nel browser. Il server lo verifica rispetto a tavola di verità, espressioni, sequenze sincronizzate e regole strutturali.';
$string['pluginnameadding'] = 'Aggiunta di una domanda di circuito LogicLab';
$string['pluginnameediting'] = 'Modifica di una domanda di circuito LogicLab';
$string['pluginnamesummary'] = 'Lo studente costruisce, completa o ripara un circuito logico digitale. Il server lo verifica rispetto a tavola di verità, espressioni, sequenze sincronizzate e regole strutturali.';
$string['privacy:metadata'] = 'Il tipo di domanda LogicLab non memorizza alcun dato personale oltre alle risposte che Moodle salva per ogni domanda.';
$string['rows_expected'] = 'Atteso';
$string['rows_got'] = 'Ottenuto';
$string['rows_inputs'] = 'Ingressi';
$string['showanalyzer'] = 'Mostra la tavola di verità e le espressioni allo studente';
$string['showanalyzer_help'] = 'Quando è disattivato, il pannello dell\'analizzatore è nascosto durante il tentativo, ideale per un esame.';
$string['startcircuit'] = 'Circuito iniziale (JSON)';
$string['startcircuit_help'] = 'Il circuito logiclab-v1 da cui parte lo studente. I componenti e i fili bloccati non possono essere modificati né rimossi e il server li ripristina durante la valutazione. L\'elenco facoltativo constraints.allowedTypes limita i componenti utilizzabili. Di norma si modifica il circuito nell\'editor sopra e questo campo segue.';
$string['summary'] = 'Circuito con {$a->gates} componenti: {$a->passed} su {$a->total} controlli superati ({$a->percent}%)';
