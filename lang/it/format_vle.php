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
 * @package   format_vle
 * @copyright 1999 onwards Martin Dougiamas  {@link http://moodle.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['addsections'] = 'Aggiungi sezione';
$string['currentsection'] = 'Questa sezione';
$string['editsection'] = 'Modifica sezione';
$string['editsectionname'] = 'Modifica il nome della sezione';
$string['deletesection'] = 'Elimina sezione';
$string['newsectionname'] = 'Nuovo nome per la sezione {$a}';
$string['sectionname'] = 'Argomento';
$string['newsection'] = 'Nuova sezione';
$string['pluginname'] = 'Formato VLE';
$string['plugin_description'] = 'Il corso utilizza il formato corso VLE.';
$string['section0name'] = 'Generale';
$string['page-course-view-vle'] = 'Qualsiasi pagina principale del corso in formato VLE';
$string['page-course-view-vle-x'] = 'Qualsiasi pagina del corso in formato VLE';
$string['hidefromothers'] = 'Nascondi sezione';
$string['showfromothers'] = 'Mostra sezione';
$string['privacy:metadata'] = 'Il plugin del formato VLE non memorizza alcun dato personale.';

$string['restricted'] = 'Riservato';
$string['visibletostudents'] = 'Visibile agli studenti';

$string['movecm_error_permission_target'] = 'Non hai l\'autorizzazione per spostare le attività nella sezione di destinazione.';
$string['movecm_error_permission_source'] = 'Non hai l\'autorizzazione per spostare le attività dalla sezione di origine.';
$string['movecm_error_btn_ok'] = 'Capito';

$string['setting:indentation'] = 'Consenti l\'indentazione nella pagina del corso';
$string['setting:indentation_desc'] = 'Consenti agli insegnanti e ad altri utenti con il permesso di gestire le attività di rientrare gli elementi nella pagina del corso.';

$string['settingpage:general'] = 'Impostazioni generali';

$string['vle:bulkedit'] = 'Abilita le azioni in blocco sul formato del corso vle';
$string['vle:edit_selected_sections'] = 'Consente di aggiungere o modificare attività nelle sezioni indicate.';
$string['vle:allow_group_name_view'] = 'Consente di visualizzare la vista per nome raggruppato nella pagina del corso.';
$string['vle:allow_section_navigation_view'] = 'Consente di visualizzare la vista di navigazione delle sezioni nella pagina del corso.';
$string['vle:allow_standard_view'] = 'Consente di visualizzare la vista standard nella pagina del corso.';


$string['subplugins_overview'] = 'Panoramica dei sotto-plugin';
$string['subplugins_overview_desc'] = 'Gestisci lo stato di attivazione di ciascun sotto-plugin del formato VLE. Deselezionando la casella si disattiveranno completamente le funzionalità.';
$string['subplugin_type'] = 'Tipo';
$string['subplugintype_tool'] = 'Strumenti';
$string['subplugintype_layout'] = 'Layout';
$string['subplugin_name'] = 'Sotto-plugin';
$string['subplugin_component'] = 'Componente';
$string['subplugin_version'] = 'Versione';
$string['subplugin_description'] = 'Descrizione';
$string['subplugin_settings'] = 'Impostazioni';
$string['subplugin_status'] = 'Stato';
$string['subplugin_enable'] = 'Abilita';
$string['subplugin_enabled'] = 'Abilitato';
$string['subplugin_disabled'] = 'Disabilitato';
$string['feature:coursefilters'] = 'Filtri del corso';
$string['feature:coursefilters_desc'] = 'Trasforma dinamicamente i contenuti e gli URL dei moduli utilizzando regole di espressioni regolari e template HTML.';
$string['feature:sectionroles'] = 'Ruoli per sezione';
$string['feature:sectionroles_desc'] = 'Consente di limitare i permessi di modifica di sezioni specifiche a ruoli e utenti designati.';
$string['settingpage:massive_section_permissions'] = 'Permessi per sezione';
$string['settingpage:course_sections_management'] = 'Gestione delle sezioni per ruolo';
$string['subplugintype_not_installed'] = 'Nessun sotto-plugin di tipo "{$a}" è attualmente installato nel sistema.';
$string['subplugintype_all_disabled'] = 'Tutti i sotto-plugin di tipo "{$a}" sono attualmente disabilitati.';
$string['feature_not_installed'] = 'La funzionalità "{$a}" non è attualmente installata nel sistema.';
$string['feature_disabled'] = 'La funzionalità "{$a}" è attualmente disabilitata.';
$string['goto_subplugins_management'] = 'Vai alla gestione dei sotto-plugin';
$string['changes_saved_success'] = 'Modifiche aggiornate';
$string['subplugin_error_missing_version'] = 'Definizione version.php mancante o non valida.';
$string['subplugin_error_component_mismatch'] = 'Componente non corrispondente: atteso "{$a->expected}", trovato "{$a->found}".';
$string['subplugin_error_requires_moodle'] = 'Richiede la versione di Moodle {$a->required} (attuale: {$a->current}).';
$string['subplugin_error_missing_dependency'] = 'Dipendenza mancante o obsoleta: "{$a->dependency}" (richiede {$a->required}).';
$string['subplugin_error_downgrade'] = 'Impossibile eseguire il downgrade dalla versione installata {$a->installed} alla {$a->disk}.';
$string['subplugin_status_new'] = 'Da installare';
$string['subplugin_status_upgrade'] = 'Da aggiornare';
$string['subplugin_status_downgrade'] = 'Downgrade bloccato';
$string['subplugin_status_incompatible'] = 'Incompatibile';
$string['subplugin_version_downgrade_detail'] = 'Installata: {$a->installed} > Disco: {$a->disk}';
$string['subplugins_pending_changes_notice'] = 'Ci sono sotto-plugin in attesa di installazione o aggiornamento. Resteranno inattivi fino all\'aggiornamento del database.';
$string['subplugins_blocked_notice'] = 'Uno o più sotto-plugin presentano conflitti di versione (downgrade o requisiti non soddisfatti) e sono stati bloccati.';
$string['subplugins_apply_upgrades'] = 'Aggiorna il database dei sotto-plugin ora';
$string['subplugins_upgrades_applied'] = 'Sotto-plugin aggiornati correttamente ({$a} elaborato/i).';
$string['feature_pending_upgrade'] = 'La funzionalità "{$a}" ha un\'installazione o un aggiornamento in sospeso e deve essere aggiornata prima dell\'uso.';
$string['feature_version_blocked'] = 'La funzionalità "{$a->name}" è bloccata a causa di un problema di versione: {$a->error}';

if (!class_exists('\format_vle\features\lang_manager')) {
    require_once(__DIR__ . '/../../classes/features/lang_manager.php');
}

\format_vle\features\lang_manager::load_feature_strings(basename(__DIR__), $string);
