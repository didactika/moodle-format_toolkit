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

$string['addsections'] = 'Ajouter une section';
$string['currentsection'] = 'Cette section';
$string['editsection'] = 'Modifier la section';
$string['editsectionname'] = 'Modifier le nom de la section';
$string['deletesection'] = 'Supprimer la section';
$string['newsectionname'] = 'Nouveau nom pour la section {$a}';
$string['sectionname'] = 'Thème';
$string['newsection'] = 'Nouvelle section';
$string['pluginname'] = 'Format Toolkit';
$string['plugin_description'] = 'Le cours utilise le format de cours Toolkit.';
$string['section0name'] = 'Général';
$string['page-course-view-toolkit'] = 'Toute page principale du cours au format Toolkit';
$string['page-course-view-toolkit-x'] = 'Toute page du cours au format Toolkit';
$string['hidefromothers'] = 'Masquer la section';
$string['showfromothers'] = 'Afficher la section';
$string['privacy:metadata'] = 'Le plugin de format Toolkit ne stocke aucune donnée personnelle.';

$string['restricted'] = 'Restreint';
$string['visibletostudents'] = 'Visible pour les étudiants';

$string['movecm_error_permission_target'] = 'Vous n\'êtes pas autorisé à déplacer des activités vers la section cible.';
$string['movecm_error_permission_source'] = 'Vous n\'êtes pas autorisé à déplacer des activités depuis la section source.';
$string['movecm_error_btn_ok'] = 'Compris';

$string['setting:indentation'] = 'Autoriser l\'indentation sur la page du cours';
$string['setting:indentation_desc'] = 'Permettre aux enseignants et aux autres utilisateurs disposant de la capacité de gérer les activités d\'indenter des éléments sur la page du cours.';

$string['settingpage:general'] = 'Paramètres généraux';

$string['toolkit:bulkedit'] = 'Activer les actions groupées sur le format de cours toolkit';
$string['toolkit:edit_selected_sections'] = 'Autoriser l\'ajout ou la modification d\'activités dans les sections indiquées.';
$string['toolkit:allow_group_name_view'] = 'Autoriser l\'affichage par nom groupé sur la page du cours.';
$string['toolkit:allow_section_navigation_view'] = 'Autoriser l\'affichage de la navigation par section sur la page du cours.';
$string['toolkit:allow_standard_view'] = 'Autoriser l\'affichage standard sur la page du cours.';

$string['subplugins_overview'] = 'Vue d\'ensemble des sous-plugins';
$string['subplugins_overview_desc'] = 'Gérez l\'état d\'activation de chaque sous-plugin du format Toolkit. Décocher la case désactivera complètement les fonctionnalités du sous-plugin.';
$string['subplugin_type'] = 'Type';
$string['subplugintype_tool'] = 'Outils';
$string['subplugintype_layout'] = 'Mise en page';
$string['subplugin_name'] = 'Sous-plugin';
$string['subplugin_component'] = 'Composant';
$string['subplugin_version'] = 'Version';
$string['subplugin_description'] = 'Description';
$string['subplugin_settings'] = 'Paramètres';
$string['subplugin_status'] = 'État';
$string['subplugin_enable'] = 'Activer';
$string['subplugin_enabled'] = 'Activé';
$string['subplugin_disabled'] = 'Désactivé';
$string['subplugins_none_installed'] = 'Aucun sous-plugin n\'est actuellement installé.';
$string['subplugintype_not_installed'] = 'Aucun sous-plugin de type "{$a}" n\'est actuellement installé sur le système.';
$string['subplugintype_all_disabled'] = 'Tous les sous-plugins de type "{$a}" sont actuellement désactivés.';
$string['feature_not_installed'] = 'La fonctionnalité "{$a}" n\'est pas installée actuellement sur le système.';
$string['feature_disabled'] = 'La fonctionnalité "{$a}" est actuellement désactivée.';
$string['goto_subplugins_management'] = 'Aller à la gestion des sous-plugins';
$string['changes_saved_success'] = 'Modifications mises à jour';
$string['subplugin_error_missing_version'] = 'Définition version.php manquante ou invalide.';
$string['subplugin_error_component_mismatch'] = 'Incohérence de composant : "{$a->expected}" attendu, "{$a->found}" trouvé.';
$string['subplugin_error_requires_moodle'] = 'Nécessite la version de Moodle {$a->required} (actuelle : {$a->current}).';
$string['subplugin_error_missing_dependency'] = 'Dépendance manquante ou obsolète : "{$a->dependency}" (requiert {$a->required}).';
$string['subplugin_error_downgrade'] = 'Impossible de rétrograder de la version installée {$a->installed} vers {$a->disk}.';
$string['subplugin_status_new'] = 'À installer';
$string['subplugin_status_upgrade'] = 'Mise à jour requise';
$string['subplugin_status_downgrade'] = 'Rétrogradation bloquée';
$string['subplugin_status_incompatible'] = 'Incompatible';
$string['subplugin_version_downgrade_detail'] = 'Installée : {$a->installed} > Disque : {$a->disk}';
$string['subplugins_pending_changes_notice'] = 'Des sous-plugins sont en attente d\'installation ou de mise à jour. Ils resteront inactifs jusqu\'à la mise à jour de leur base de données.';
$string['subplugins_blocked_notice'] = 'Un ou plusieurs sous-plugins présentent des conflits de version (rétrogradation ou prérequis non satisfaits) et ont été bloqués.';
$string['subplugins_apply_upgrades'] = 'Mettre à jour les sous-plugins maintenant';
$string['subplugins_upgrades_applied'] = 'Sous-plugins mis à jour avec succès ({$a} traité(s)).';
$string['feature_pending_upgrade'] = 'La fonctionnalité "{$a}" a une installation ou mise à jour en attente et doit être mise à jour avant utilisation.';
$string['feature_version_blocked'] = 'La fonctionnalité "{$a->name}" est bloquée en raison d\'un problème de version : {$a->error}';

if (!class_exists('\format_toolkit\features\lang_manager')) {
    require_once(__DIR__ . '/../../classes/features/lang_manager.php');
}

\format_toolkit\features\lang_manager::load_feature_strings(basename(__DIR__), $string);
