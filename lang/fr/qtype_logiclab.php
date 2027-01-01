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
 * Strings for component 'qtype_logiclab', language 'fr'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Indices Lab Tutor';
$string['aihints_desc'] = 'Autoriser les étudiants à demander des indices progressifs à Lab Tutor sur cette question';
$string['aihints_help'] = 'Lorsque cette option est activée et que le plugin facultatif Lab Tutor (local_labtutor) est actif sur le site, les étudiants peuvent demander des indices progressifs sans voir la solution.';
$string['builder_add_check'] = 'Ajouter une vérification';
$string['builder_add_dc'] = 'Ajouter une vérification de mesure CC';
$string['builder_add_expr'] = 'Ajouter une vérification depuis une expression';
$string['builder_add_measure'] = 'Ajouter une mesure';
$string['builder_add_sequence'] = 'Ajouter une vérification de séquence cadencée';
$string['builder_add_step'] = 'Ajouter une étape';
$string['builder_add_structural'] = 'Ajouter une vérification structurelle';
$string['builder_add_table'] = 'Ajouter une vérification de table de vérité depuis le circuit actuel';
$string['builder_allowed'] = 'Types de composants autorisés pour les étudiants (séparés par des virgules, vide pour tous)';
$string['builder_check_label'] = 'Nom de la vérification (affiché aux étudiants)';
$string['builder_clock'] = 'Horloge';
$string['builder_clock_fall'] = 'Front descendant';
$string['builder_clock_node'] = 'Entrée d\'horloge';
$string['builder_clock_pulse'] = 'Impulsion (montée puis descente)';
$string['builder_clock_rise'] = 'Front montant';
$string['builder_component'] = 'Composant';
$string['builder_dc_help'] = 'Choisissez ce qui est mesuré. Les nouvelles lignes partent de la valeur du circuit actuel. Verrouillez les composants mesurés afin que les étudiants ne puissent pas les supprimer.';
$string['builder_error_dc'] = 'Une mesure CC nécessite un circuit CC valide sur la plaque, avec au moins un composant en plus de la masse.';
$string['builder_error_expected'] = 'Choisissez au moins une sortie attendue.';
$string['builder_error_expr'] = 'L\'expression n\'est pas valide ({$a}).';
$string['builder_error_fill'] = 'Impossible de récupérer les valeurs depuis la plaque : le circuit n\'est pas valide, n\'a pas de masse, présente un court-circuit ou manque d\'un composant de cette vérification.';
$string['builder_error_labels'] = 'Chaque interrupteur et chaque LED doit avoir un libellé unique, et l\'expression ne peut utiliser que ces libellés.';
$string['builder_error_measure'] = 'Ajoutez au moins une mesure et saisissez un nombre pour chaque valeur attendue.';
$string['builder_error_number'] = 'Saisissez un nombre entier.';
$string['builder_error_sequence'] = 'Une séquence cadencée nécessite un circuit numérique valide avec au moins une LED sur la plaque.';
$string['builder_error_table'] = 'Ce circuit n\'a pas de table de vérité : il lui faut de un à six interrupteurs, au moins une LED, aucun élément mémoire et aucune boucle.';
$string['builder_expected'] = 'Valeur attendue';
$string['builder_expected_outputs'] = 'Sorties attendues';
$string['builder_expr'] = 'Expression booléenne (les variables sont les libellés des interrupteurs et des LED)';
$string['builder_expr_example'] = 'Exemple : S = A ^ B; C = A & B';
$string['builder_fill'] = 'Prendre les valeurs attendues depuis la plaque';
$string['builder_intro'] = 'Construisez ici le circuit de départ et verrouillez ce que les étudiants ne doivent pas modifier. Ajoutez les vérifications ci-dessous.';
$string['builder_list'] = 'Vérifications de cette question';
$string['builder_metric'] = 'Grandeur';
$string['builder_metric_current'] = 'Courant';
$string['builder_metric_led_lit'] = 'LED allumée';
$string['builder_metric_led_safe'] = 'Courant de la LED dans sa limite';
$string['builder_metric_voltage'] = 'Tension';
$string['builder_no_checks'] = 'Aucune vérification pour le moment.';
$string['builder_number'] = 'Nombre';
$string['builder_partial'] = 'Points partiels selon la proportion de lignes correctes';
$string['builder_remove'] = 'Supprimer';
$string['builder_save_check'] = 'Enregistrer la vérification';
$string['builder_sequence_help'] = 'Le circuit démarre à la mise sous tension et les étapes s\'exécutent dans l\'ordre. Une entrée vide conserve sa valeur de l\'étape précédente ; une sortie vide n\'est pas vérifiée.';
$string['builder_set_inputs'] = 'Définir les entrées';
$string['builder_step'] = 'Étape';
$string['builder_structural'] = 'Vérification structurelle';
$string['builder_test_checks'] = 'Tester les vérifications sur le circuit actuel';
$string['builder_test_fail'] = 'ÉCHEC';
$string['builder_test_pass'] = 'RÉUSSI';
$string['builder_test_summary'] = '{$a->passed} / {$a->total} vérifications réussies ({$a->percent}%)';
$string['builder_tolerance'] = 'Tolérance';
$string['builder_types'] = 'Types de composants, séparés par des virgules';
$string['builder_weight'] = 'Coefficient';
$string['check_allowed_gates'] = 'Uniquement les portes autorisées';
$string['check_boolean_expr'] = 'Expression booléenne';
$string['check_dc_measure'] = 'Mesure CC';
$string['check_forbidden_gates'] = 'Portes interdites';
$string['check_max_depth'] = 'Profondeur maximale du circuit';
$string['check_max_gates'] = 'Nombre maximal de portes';
$string['check_no_floating_inputs'] = 'Aucune entrée non connectée';
$string['check_sequential_vectors'] = 'Séquence cadencée';
$string['check_truth_table'] = 'Table de vérité';
$string['checks'] = 'Vérifications (JSON)';
$string['checks_help'] = 'Une liste JSON de vérifications pondérées exécutées par le serveur sur le circuit soumis : truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates et no_floating_inputs. La note est la part pondérée des vérifications réussies. Normalement, vous ajoutez les vérifications dans l\'éditeur ci-dessus et ce champ suit.';
$string['circuit_bad_contents'] = 'le contenu d\'une ROM n\'est pas valide';
$string['circuit_bad_ic'] = 'la définition d\'un circuit intégré n\'est pas valide';
$string['circuit_bad_pin'] = 'un fil mène à une broche qui n\'existe pas';
$string['circuit_bad_prop'] = 'une valeur d\'un composant est hors de la plage autorisée';
$string['circuit_bad_width'] = 'la largeur d\'un bus n\'est pas autorisée';
$string['circuit_duplicate_id'] = 'deux composants ou fils ont le même identifiant';
$string['circuit_limit'] = 'il contient trop de composants ou de fils';
$string['circuit_multi_driver'] = 'deux sorties sont connectées à la même entrée';
$string['circuit_recursion'] = 'un circuit intégré se contient lui-même';
$string['circuit_schema'] = 'le format des données est inconnu';
$string['circuit_unknown_ic'] = 'la définition d\'un circuit intégré est manquante';
$string['circuit_unknown_type'] = 'il contient un composant de type inconnu';
$string['circuit_width'] = 'un fil relie un bus à une broche d\'une autre largeur';
$string['clock_fall'] = 'front descendant';
$string['clock_pulse'] = 'impulsion';
$string['clock_rise'] = 'front montant';
$string['detail_dc_measures'] = '{$a} mesures CC conformes';
$string['detail_dc_no_ground'] = 'Le circuit CC n\'a pas de nœud de référence de masse (0 V)';
$string['detail_dc_short_circuit'] = 'Le circuit CC présente un court-circuit';
$string['detail_depth'] = 'Profondeur {$a} (profondeur/autorisée)';
$string['detail_depth_loop'] = 'Le circuit comporte une boucle de rétroaction, sa profondeur est donc indéfinie';
$string['detail_expression_error'] = 'L\'expression de cette vérification est invalide ({$a})';
$string['detail_floating'] = 'Entrées non connectées : {$a}';
$string['detail_floating_none'] = 'Toutes les entrées sont connectées';
$string['detail_gates'] = '{$a} portes utilisées (utilisées/autorisées)';
$string['detail_missing_node'] = 'Le circuit ne contient aucun interrupteur ni LED approprié avec l\'identifiant {$a}';
$string['detail_no_gates'] = 'Un circuit sans portes n\'obtient aucun point pour ceci';
$string['detail_rows'] = '{$a} lignes correctes';
$string['detail_types_bad'] = 'Composants non autorisés : {$a}';
$string['detail_types_ok'] = 'Seuls les composants autorisés sont utilisés';
$string['error_answer_size'] = 'Le circuit dépasse la limite autorisée de 256 Ko.';
$string['error_check_node'] = 'La vérification {$a} fait référence à un composant absent du circuit de départ.';
$string['error_check_params'] = 'La vérification {$a} comporte des paramètres manquants ou invalides.';
$string['error_check_type'] = 'La vérification {$a} a un type inconnu.';
$string['error_check_weight'] = 'La vérification {$a} nécessite un coefficient supérieur à 0.';
$string['error_checks_json'] = 'Les vérifications doivent être une liste JSON.';
$string['error_circuit'] = 'Ce n\'est pas un circuit LogicLab valide ({$a}).';
$string['error_expression_duplicate'] = 'L\'expression de la vérification {$a} affecte deux fois la même sortie.';
$string['error_expression_limit'] = 'L\'expression de la vérification {$a} comporte trop de variables.';
$string['error_expression_syntax'] = 'L\'expression de la vérification {$a} contient une erreur de syntaxe.';
$string['error_expression_unknown_variable'] = 'L\'expression de la vérification {$a} utilise une variable absente de ses entrées.';
$string['error_forbidden_type'] = 'Le circuit utilise un composant interdit dans cette question : {$a}';
$string['error_locked_node'] = 'Un composant verrouillé a été modifié ou supprimé : {$a}';
$string['error_locked_wire'] = 'Un fil verrouillé a été supprimé : {$a}';
$string['gates_used'] = 'Composants utilisés : {$a}';
$string['logiclabheader'] = 'Circuit LogicLab';
$string['noresponse'] = 'Aucun circuit soumis.';
$string['pleasebuildcircuit'] = 'Veuillez construire le circuit.';
$string['pluginname'] = 'Circuit LogicLab';
$string['pluginname_help'] = 'L\'étudiant construit, complète ou répare un circuit logique numérique dans le navigateur. Le serveur le vérifie par rapport à une table de vérité, des expressions, des séquences cadencées et des règles structurelles.';
$string['pluginnameadding'] = 'Ajout d\'une question de circuit LogicLab';
$string['pluginnameediting'] = 'Modification d\'une question de circuit LogicLab';
$string['pluginnamesummary'] = 'L\'étudiant construit, complète ou répare un circuit logique numérique. Le serveur le vérifie par rapport à une table de vérité, des expressions, des séquences cadencées et des règles structurelles.';
$string['privacy:metadata'] = 'Le type de question LogicLab ne stocke aucune donnée personnelle au-delà des réponses enregistrées par Moodle pour chaque question.';
$string['rows_expected'] = 'Attendu';
$string['rows_got'] = 'Obtenu';
$string['rows_inputs'] = 'Entrées';
$string['showanalyzer'] = 'Afficher la table de vérité et les expressions à l\'étudiant';
$string['showanalyzer_help'] = 'Lorsque cette option est désactivée, le panneau d\'analyse est masqué pendant la tentative, ce qui est souhaitable lors d\'un examen.';
$string['startcircuit'] = 'Circuit de départ (JSON)';
$string['startcircuit_help'] = 'Le circuit logiclab-v1 dont part l\'étudiant. Les composants et fils verrouillés ne peuvent pas être modifiés ni supprimés, et le serveur les restaure lors de la notation. La liste facultative constraints.allowedTypes limite les composants autorisés. Normalement, vous éditez le circuit dans l\'éditeur ci-dessus et ce champ suit.';
$string['summary'] = 'Circuit avec {$a->gates} composants : {$a->passed} sur {$a->total} vérifications réussies ({$a->percent}%)';
