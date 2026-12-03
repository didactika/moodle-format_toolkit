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
$string['courseoption:defaultlayout'] = 'Vista predefinita del corso';
$string['courseoption:defaultlayout_help'] = 'Seleziona la vista di layout predefinita utilizzata per questo corso quando non si applica alcuna sostituzione specifica per ruolo.';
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
$string['role_views_no_roles'] = 'Nessun ruolo assegnabile a livello di corso trovato.';
$string['role_views_order_actions'] = 'Ordine';
$string['role_views_reset_btn'] = 'Ripristina predefiniti';
$string['role_views_reset_success'] = 'Impostazioni delle viste per ruolo ripristinate.';
$string['role_views_role'] = 'Ruolo';
$string['role_views_settings'] = 'Viste per ruolo e priorità';
$string['role_views_settings_desc'] = 'Configura quali ruoli appaiono nei menu a discesa delle impostazioni del corso e definisci il loro ordine di priorità dall\'alto verso il basso quando un utente ha più ruoli nello stesso corso.';
$string['role_views_visible'] = 'Mostra nel corso';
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
$string['view_standard'] = 'Vista standard';
$string['visibletostudents'] = 'Visibile agli studenti';
