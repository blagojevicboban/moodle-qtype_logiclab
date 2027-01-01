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
 * Strings for component 'qtype_logiclab', language 'sr_lt'.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Lab Tutor nagoveštaji';
$string['aihints_desc'] = 'Dozvoli učenicima da traže postepene nagoveštaje od Lab Tutora na ovom pitanju';
$string['aihints_help'] = 'Kada je uključeno i opcioni plugin Lab Tutor (local_labtutor) je aktivan na sajtu, učenici mogu tražiti postepene nagoveštaje bez gotovog rešenja.';
$string['builder_add_check'] = 'Dodaj proveru';
$string['builder_add_dc'] = 'Dodaj proveru DC merenja';
$string['builder_add_expr'] = 'Dodaj proveru iz izraza';
$string['builder_add_measure'] = 'Dodaj merenje';
$string['builder_add_sequence'] = 'Dodaj proveru taktovanog niza';
$string['builder_add_step'] = 'Dodaj korak';
$string['builder_add_structural'] = 'Dodaj strukturnu proveru';
$string['builder_add_table'] = 'Dodaj proveru tablice istinitosti iz kola koje je sada na tabli';
$string['builder_allowed'] = 'Dozvoljeni tipovi komponenti za studente (odvojeni zarezom, prazno za sve)';
$string['builder_check_label'] = 'Naziv provere (vide ga studenti)';
$string['builder_clock'] = 'Takt';
$string['builder_clock_fall'] = 'Silazna ivica';
$string['builder_clock_node'] = 'Ulaz takta';
$string['builder_clock_pulse'] = 'Impuls (gore i dole)';
$string['builder_clock_rise'] = 'Uzlazna ivica';
$string['builder_component'] = 'Komponenta';
$string['builder_dc_help'] = 'Izaberite šta se meri. Novi redovi kreću od vrednosti u kolu koje je sada na tabli. Zaključajte komponente koje se mere, da studenti ne mogu da ih uklone.';
$string['builder_error_dc'] = 'Za DC merenje je na tabli potrebno ispravno DC kolo sa bar jednom komponentom pored mase.';
$string['builder_error_expected'] = 'Izaberite bar jedan očekivani izlaz.';
$string['builder_error_expr'] = 'Izraz nije ispravan ({$a}).';
$string['builder_error_fill'] = 'Vrednosti ne mogu da se preuzmu sa table: kolo nije ispravno, nema masu, u kratkom je spoju ili mu nedostaje komponenta iz ove provere.';
$string['builder_error_labels'] = 'Svaki prekidač i svaka LED moraju imati jedinstvenu oznaku, a izraz sme da koristi samo te oznake.';
$string['builder_error_measure'] = 'Dodajte bar jedno merenje i unesite broj za svaku očekivanu vrednost.';
$string['builder_error_number'] = 'Unesite ceo broj.';
$string['builder_error_sequence'] = 'Za taktovani niz je na tabli potrebno ispravno digitalno kolo sa bar jednom LED diodom.';
$string['builder_error_table'] = 'Ovo kolo nema tablicu istinitosti: potrebno je jedan do šest prekidača, bar jedna LED, bez memorijskih elemenata i bez petlji.';
$string['builder_expected'] = 'Očekivana vrednost';
$string['builder_expected_outputs'] = 'Očekivani izlazi';
$string['builder_expr'] = 'Bulov izraz (promenljive su oznake prekidača i LED dioda)';
$string['builder_expr_example'] = 'Primer: S = A ^ B; C = A & B';
$string['builder_fill'] = 'Preuzmi očekivane vrednosti sa table';
$string['builder_intro'] = 'Ovde nacrtajte početno kolo i zaključajte ono što studenti ne smeju da menjaju. Provere dodajte ispod.';
$string['builder_list'] = 'Provere ovog pitanja';
$string['builder_metric'] = 'Veličina';
$string['builder_metric_current'] = 'Struja';
$string['builder_metric_led_lit'] = 'LED svetli';
$string['builder_metric_led_safe'] = 'Struja kroz LED je u dozvoljenoj granici';
$string['builder_metric_voltage'] = 'Napon';
$string['builder_no_checks'] = 'Još nema provera.';
$string['builder_number'] = 'Broj';
$string['builder_partial'] = 'Delimični bodovi prema udelu tačnih redova';
$string['builder_remove'] = 'Ukloni';
$string['builder_save_check'] = 'Sačuvaj proveru';
$string['builder_sequence_help'] = 'Kolo kreće od uključenja, a koraci idu redom. Prazan ulaz zadržava vrednost iz prethodnog koraka; prazan izlaz se ne proverava.';
$string['builder_set_inputs'] = 'Postavi ulaze';
$string['builder_step'] = 'Korak';
$string['builder_structural'] = 'Strukturna provera';
$string['builder_test_checks'] = 'Testiraj provere na trenutnom kolu';
$string['builder_test_fail'] = 'PAO';
$string['builder_test_pass'] = 'PROŠAO';
$string['builder_test_summary'] = '{$a->passed} / {$a->total} provera prošlo ({$a->percent}%)';
$string['builder_tolerance'] = 'Tolerancija';
$string['builder_types'] = 'Tipovi komponenti, odvojeni zarezom';
$string['builder_weight'] = 'Težina';
$string['check_allowed_gates'] = 'Samo dozvoljene kapije';
$string['check_boolean_expr'] = 'Bulov izraz';
$string['check_dc_measure'] = 'DC merenje';
$string['check_forbidden_gates'] = 'Zabranjene kapije';
$string['check_max_depth'] = 'Najveća dubina kola';
$string['check_max_gates'] = 'Najveći broj kapija';
$string['check_no_floating_inputs'] = 'Nema nepovezanih ulaza';
$string['check_sequential_vectors'] = 'Taktovani niz';
$string['check_truth_table'] = 'Tablica istinitosti';
$string['checks'] = 'Provere (JSON)';
$string['checks_help'] = 'JSON lista provera sa težinama koje server izvršava nad predatim kolom: truth_table, boolean_expr, sequential_vectors, max_gates, max_depth, allowed_gates, forbidden_gates i no_floating_inputs. Ocena je ponderisani udeo uspešnih provera. Obično provere dodajete u alatu iznad, a ovo polje ih prati.';
$string['circuit_bad_contents'] = 'sadržaj ROM-a nije ispravan';
$string['circuit_bad_ic'] = 'definicija integrisanog kola nije ispravna';
$string['circuit_bad_pin'] = 'žica vodi do priključka koji ne postoji';
$string['circuit_bad_prop'] = 'vrednost komponente je izvan dozvoljenog opsega';
$string['circuit_bad_width'] = 'širina magistrale nije dozvoljena';
$string['circuit_duplicate_id'] = 'dve komponente ili žice imaju isti id';
$string['circuit_limit'] = 'ima previše komponenti ili žica';
$string['circuit_multi_driver'] = 'dva izlaza su povezana na isti ulaz';
$string['circuit_recursion'] = 'integrisano kolo sadrži samo sebe';
$string['circuit_schema'] = 'format podataka nije poznat';
$string['circuit_unknown_ic'] = 'nedostaje definicija integrisanog kola';
$string['circuit_unknown_type'] = 'ima komponentu nepoznatog tipa';
$string['circuit_width'] = 'žica spaja magistralu sa priključkom druge širine';
$string['clock_fall'] = 'opadajuća ivica';
$string['clock_pulse'] = 'impuls';
$string['clock_rise'] = 'rastuća ivica';
$string['detail_dc_measures'] = 'Tačnih DC merenja: {$a}';
$string['detail_dc_no_ground'] = 'Jednosmerno kolo nema referentnu masu (0 V)';
$string['detail_dc_short_circuit'] = 'U jednosmernom kolu postoji kratak spoj';
$string['detail_depth'] = 'Dubina {$a} (dubina/dozvoljeno)';
$string['detail_depth_loop'] = 'Kolo ima povratnu petlju pa dubina nije definisana';
$string['detail_expression_error'] = 'Izraz ove provere nije ispravan ({$a})';
$string['detail_floating'] = 'Nepovezani ulazi: {$a}';
$string['detail_floating_none'] = 'Svi ulazi su povezani';
$string['detail_gates'] = 'Korišćeno kapija {$a} (korišćeno/dozvoljeno)';
$string['detail_missing_node'] = 'Kolo nema odgovarajući prekidač ili LED sa oznakom {$a}';
$string['detail_no_gates'] = 'Kolo bez kapija ne dobija poene za ovo';
$string['detail_rows'] = 'Tačnih redova: {$a}';
$string['detail_types_bad'] = 'Komponente koje nisu dozvoljene: {$a}';
$string['detail_types_ok'] = 'Korišćene su samo dozvoljene komponente';
$string['error_answer_size'] = 'Kolo je veće od dozvoljenih 256 KB.';
$string['error_check_node'] = 'Provera {$a} se poziva na komponentu koju početno kolo ne sadrži.';
$string['error_check_params'] = 'Provera {$a} ima nedostajuće ili neispravne parametre.';
$string['error_check_type'] = 'Provera {$a} ima nepoznat tip.';
$string['error_check_weight'] = 'Provera {$a} mora imati težinu veću od 0.';
$string['error_checks_json'] = 'Provere moraju biti JSON lista.';
$string['error_circuit'] = 'Ovo nije ispravno LogicLab kolo ({$a}).';
$string['error_expression_duplicate'] = 'Izraz provere {$a} dva puta dodeljuje isti izlaz.';
$string['error_expression_limit'] = 'Izraz provere {$a} ima previše promenljivih.';
$string['error_expression_syntax'] = 'Izraz provere {$a} ima sintaksnu grešku.';
$string['error_expression_unknown_variable'] = 'Izraz provere {$a} koristi promenljivu koja nije među njenim ulazima.';
$string['error_forbidden_type'] = 'Kolo koristi komponentu koja nije dozvoljena u ovom pitanju: {$a}';
$string['error_locked_node'] = 'Zaključana komponenta je izmenjena ili uklonjena: {$a}';
$string['error_locked_wire'] = 'Zaključana žica je uklonjena: {$a}';
$string['gates_used'] = 'Korišćeno komponenti: {$a}';
$string['logiclabheader'] = 'LogicLab kolo';
$string['noresponse'] = 'Kolo nije predato.';
$string['pleasebuildcircuit'] = 'Nacrtajte kolo.';
$string['pluginname'] = 'LogicLab kolo';
$string['pluginname_help'] = 'Student crta, dopunjava ili popravlja kolo digitalne logike u pregledaču. Server ga proverava prema tablici istinitosti, izrazima, taktovanim nizovima i pravilima o strukturi.';
$string['pluginnameadding'] = 'Dodavanje LogicLab pitanja sa kolom';
$string['pluginnameediting'] = 'Izmena LogicLab pitanja sa kolom';
$string['pluginnamesummary'] = 'Student crta, dopunjava ili popravlja kolo digitalne logike. Server ga proverava prema tablici istinitosti, izrazima, taktovanim nizovima i pravilima o strukturi.';
$string['privacy:metadata'] = 'LogicLab tip pitanja ne čuva lične podatke osim odgovora koje Moodle čuva za svako pitanje.';
$string['rows_expected'] = 'Očekivano';
$string['rows_got'] = 'Dobijeno';
$string['rows_inputs'] = 'Ulazi';
$string['showanalyzer'] = 'Prikaži studentu tablicu istinitosti i izraze';
$string['showanalyzer_help'] = 'Kada je isključeno, panel analize je skriven tokom pokušaja, što je potrebno na ispitu.';
$string['startcircuit'] = 'Početno kolo (JSON)';
$string['startcircuit_help'] = 'Kolo logiclab-v1 od kog student počinje. Komponente i žice označene kao zaključane ne mogu da se menjaju ni brišu, a server ih vraća pri ocenjivanju. Opciona lista constraints.allowedTypes ograničava komponente koje student sme da koristi. Obično kolo uređujete u alatu iznad, a ovo polje ga prati.';
$string['summary'] = 'Kolo sa {$a->gates} komponenti: prošlo je {$a->passed} od {$a->total} provera ({$a->percent}%)';
