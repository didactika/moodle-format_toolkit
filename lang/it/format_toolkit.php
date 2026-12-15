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
 * Strings for component Topics course format.
 *
 * @package   format_toolkit
 * @copyright 1999 onwards Martin Dougiamas  {@link http://moodle.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addsections'] = 'Aggiungi sezione';
$string['changes_saved_success'] = 'Modifiche aggiornate';
$string['cohort_rules_add_btn'] = 'Aggiungi regola';
$string['cohort_rules_added_success'] = 'Regola di coorte aggiunta.';
$string['cohort_rules_all_roles'] = 'Tutti i ruoli';
$string['cohort_rules_category'] = 'Ambito categoria';
$string['cohort_rules_cohort'] = 'Coorte';
$string['cohort_rules_deleted_success'] = 'Regola di coorte rimossa.';
$string['cohort_rules_desc'] = 'Assegna dinamicamente le viste del corso ai membri di una coorte. Le regole vengono valutate dall\'alto verso il basso e prevalgono sui valori predefiniti del sito, salvo eccezioni nel corso.';
$string['cohort_rules_duplicate'] = 'Esiste già una regola per questa combinazione di coorte, ruolo e categoria.';
$string['cohort_rules_editing'] = 'Modifica regola di coorte';
$string['cohort_rules_entire_site'] = 'Intero sito (tutte le categorie)';
$string['cohort_rules_heading'] = 'Regole per coorte';
$string['cohort_rules_invalid'] = 'Impossibile aggiungere la regola. Seleziona una coorte e una vista valide.';
$string['cohort_rules_missing_cohort'] = 'Coorte non trovata (#{$a})';
$string['cohort_rules_no_cohorts'] = 'Non ci sono ancora coorti nel sistema.';
$string['cohort_rules_none'] = 'Nessuna regola di coorte configurata.';
$string['cohort_rules_role'] = 'Filtro ruolo';
$string['cohort_rules_updated_success'] = 'Regola di coorte aggiornata.';
$string['cohort_rules_view'] = 'Vista';
$string['courseoption:defaultlayout'] = 'Vista predefinita del corso';
$string['courseoption:defaultlayout_help'] = 'Sostituisce facoltativamente la vista di questo corso. Lasciando su eredita verranno applicate automaticamente le regole di coorte e i valori predefiniti del sito.';
$string['courseoption:rolelayout'] = 'Vista per il ruolo: {$a}';
$string['courseoption:rolelayout_help'] = 'Sostituisce facoltativamente la vista del corso per gli utenti con questo ruolo. L\'ordine di priorità dei ruoli (configurato nelle impostazioni del plugin) determina quale vista prevale se un utente ha più ruoli.';
$string['currentsection'] = 'Questa sezione';
$string['deletesection'] = 'Elimina sezione';
$string['editsection'] = 'Modifica sezione';
$string['editsectionname'] = 'Modifica il nome della sezione';
$string['feature_disabled'] = 'La funzionalità "{$a}" è attualmente disabilitata.';
$string['feature_not_installed'] = 'La funzionalità "{$a}" non è attualmente installata nel sistema.';
$string['feature_pending_upgrade'] = 'La funzionalità "{$a}" ha un\'installazione o un aggiornamento in sospeso e deve essere aggiornata prima dell\'uso.';
$string['feature_version_blocked'] = 'La funzionalità "{$a->name}" è bloccata a causa di un problema di versione: {$a->error}';
$string['goto_subplugins_management'] = 'Vai alla gestione dei sotto-plugin';
$string['hidefromothers'] = 'Nascondi sezione';
$string['movecm_error_btn_ok'] = 'Capito';
$string['movecm_error_permission_source'] = 'Non hai l\'autorizzazione per spostare le attività dalla sezione di origine.';
$string['movecm_error_permission_target'] = 'Non hai l\'autorizzazione per spostare le attività nella sezione di destinazione.';
$string['newsection'] = 'Nuova sezione';
$string['newsectionname'] = 'Nuovo nome per la sezione {$a}';
$string['page-course-view-toolkit'] = 'Qualsiasi pagina principale del corso in formato Toolkit';
$string['page-course-view-toolkit-x'] = 'Qualsiasi pagina del corso in formato Toolkit';
$string['plugin_description'] = 'Il corso utilizza il formato corso Toolkit.';
$string['pluginname'] = 'Formato Toolkit';
$string['privacy:metadata'] = 'Il plugin del formato Toolkit non memorizza alcun dato personale.';
$string['restricted'] = 'Riservato';
$string['role_views_default_view'] = 'Vista predefinita (Sito)';
$string['role_views_drag_handle'] = 'Trascina per riordinare {$a}';
$string['role_views_inherit_site_default'] = 'Eredita vista del sito';
$string['role_views_no_roles'] = 'Nessun ruolo assegnabile a livello di corso trovato.';
$string['role_views_order_actions'] = 'Ordine';
$string['role_views_reset_btn'] = 'Ripristina predefiniti';
$string['role_views_reset_success'] = 'Impostazioni delle viste per ruolo ripristinate.';
$string['role_views_role'] = 'Ruolo';
$string['role_views_settings'] = 'Viste per ruolo e priorità';
$string['role_views_settings_desc'] = 'Definisci le viste predefinite del sito per ruolo, controlla quali ruoli sono configurabili per singolo corso e imposta la priorità dall\'alto verso il basso.';
$string['role_views_site_default'] = 'Vista predefinita del sito';
$string['role_views_site_default_desc'] = 'Utilizzata per tutti i corsi Toolkit quando non si applica nessuna eccezione del corso, regola di coorte o vista globale del ruolo.';
$string['role_views_visible'] = 'Configurabile per corso';
$string['section0name'] = 'Generale';
$string['sectionname'] = 'Argomento';
$string['setting:indentation'] = 'Consenti l\'indentazione nella pagina del corso';
$string['setting:indentation_desc'] = 'Consenti agli insegnanti e ad altri utenti con il permesso di gestire le attività di rientrare gli elementi nella pagina del corso.';
$string['settingpage:general'] = 'Impostazioni generali';
$string['showfromothers'] = 'Mostra sezione';
$string['subplugin_component'] = 'Componente';
$string['subplugin_description'] = 'Descrizione';
$string['subplugin_disabled'] = 'Disabilitato';
$string['subplugin_enable'] = 'Abilita';
$string['subplugin_enabled'] = 'Abilitato';
$string['subplugin_error_component_mismatch'] = 'Componente non corrispondente: atteso "{$a->expected}", trovato "{$a->found}".';
$string['subplugin_error_downgrade'] = 'Impossibile eseguire il downgrade dalla versione installata {$a->installed} alla {$a->disk}.';
$string['subplugin_error_missing_dependency'] = 'Dipendenza mancante o obsoleta: "{$a->dependency}" (richiede {$a->required}).';
$string['subplugin_error_missing_version'] = 'Definizione version.php mancante o non valida.';
$string['subplugin_error_requires_moodle'] = 'Richiede la versione di Moodle {$a->required} (attuale: {$a->current}).';
$string['subplugin_name'] = 'Sotto-plugin';
$string['subplugin_settings'] = 'Impostazioni';
$string['subplugin_status'] = 'Stato';
$string['subplugin_status_downgrade'] = 'Downgrade bloccato';
$string['subplugin_status_incompatible'] = 'Incompatibile';
$string['subplugin_status_new'] = 'Da installare';
$string['subplugin_status_upgrade'] = 'Da aggiornare';
$string['subplugin_type'] = 'Tipo';
$string['subplugin_version'] = 'Versione';
$string['subplugin_version_downgrade_detail'] = 'Installata: {$a->installed} > Disco: {$a->disk}';
$string['subplugins_apply_upgrades'] = 'Aggiorna il database dei sotto-plugin ora';
$string['subplugins_blocked_notice'] = 'Uno o più sotto-plugin presentano conflitti di versione (downgrade o requisiti non soddisfatti) e sono stati bloccati.';
$string['subplugins_none_installed'] = 'Nessun sotto-plugin è attualmente installato.';
$string['subplugins_overview'] = 'Panoramica dei sotto-plugin';
$string['subplugins_overview_desc'] = 'Gestisci lo stato di attivazione di ciascun sotto-plugin del formato Toolkit. Deselezionando la casella si disattiveranno completamente le funzionalità.';
$string['subplugins_pending_changes_notice'] = 'Ci sono sotto-plugin in attesa di installazione o aggiornamento. Resteranno inattivi fino all\'aggiornamento del database.';
$string['subplugins_upgrades_applied'] = 'Sotto-plugin aggiornati correttamente ({$a} elaborato/i).';
$string['subplugintype_all_disabled'] = 'Tutti i sotto-plugin di tipo "{$a}" sono attualmente disabilitati.';
$string['subplugintype_layout'] = 'Layout';
$string['subplugintype_layout_extension'] = 'Layout (Estensione)';
$string['subplugintype_layout_plural'] = 'Layout';
$string['subplugintype_layout_view'] = 'Layout (Vista)';
$string['subplugintype_not_installed'] = 'Nessun sotto-plugin di tipo "{$a}" è attualmente installato nel sistema.';
$string['subplugintype_tool'] = 'Strumenti';
$string['subplugintype_tool_plural'] = 'Strumenti';
$string['toolkit:bulkedit'] = 'Abilita le azioni in blocco sul formato del corso toolkit';
$string['toolkit:edit_selected_sections'] = 'Consente di aggiungere o modificare attività nelle sezioni indicate.';
$string['toolkit:selectlayout'] = 'Seleziona e configura le viste di layout del corso';
$string['view_inherit_default'] = 'Usa vista predefinita del corso';
$string['view_inherit_role_site'] = 'Eredita (predefinita sito per ruolo: {$a})';
$string['view_inherit_site'] = 'Eredita (regole coorte/sito — predefinita: {$a})';
$string['view_standard'] = 'Vista standard';
$string['visibletostudents'] = 'Visibile agli studenti';
