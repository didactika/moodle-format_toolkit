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

$string['addsections'] = 'Ajouter une section';
$string['changes_saved_success'] = 'Modifications mises à jour';
$string['courseoption:defaultlayout'] = 'Vue par défaut du cours';
$string['courseoption:defaultlayout_help'] = 'Sélectionnez la vue de mise en page par défaut utilisée pour ce cours lorsqu\'aucune surcharge spécifique par rôle ne s\'applique.';
$string['courseoption:rolelayout'] = 'Vue pour le rôle : {$a}';
$string['courseoption:rolelayout_help'] = 'Remplace éventuellement la vue du cours pour les utilisateurs ayant ce rôle. L\'ordre de priorité des rôles (configuré dans les paramètres du plugin) détermine quelle vue s\'applique si un utilisateur possède plusieurs rôles.';
$string['currentsection'] = 'Cette section';
$string['deletesection'] = 'Supprimer la section';
$string['editsection'] = 'Modifier la section';
$string['editsectionname'] = 'Modifier le nom de la section';
$string['feature_disabled'] = 'La fonctionnalité "{$a}" est actuellement désactivée.';
$string['feature_not_installed'] = 'La fonctionnalité "{$a}" n\'est pas installée actuellement sur le système.';
$string['feature_pending_upgrade'] = 'La fonctionnalité "{$a}" a une installation ou mise à jour en attente et doit être mise à jour avant utilisation.';
$string['feature_version_blocked'] = 'La fonctionnalité "{$a->name}" est bloquée en raison d\'un problème de version : {$a->error}';
$string['goto_subplugins_management'] = 'Aller à la gestion des sous-plugins';
$string['hidefromothers'] = 'Masquer la section';
$string['movecm_error_btn_ok'] = 'Compris';
$string['movecm_error_permission_source'] = 'Vous n\'êtes pas autorisé à déplacer des activités depuis la section source.';
$string['movecm_error_permission_target'] = 'Vous n\'êtes pas autorisé à déplacer des activités vers la section cible.';
$string['newsection'] = 'Nouvelle section';
$string['newsectionname'] = 'Nouveau nom pour la section {$a}';
$string['page-course-view-toolkit'] = 'Toute page principale du cours au format Toolkit';
$string['page-course-view-toolkit-x'] = 'Toute page du cours au format Toolkit';
$string['plugin_description'] = 'Le cours utilise le format de cours Toolkit.';
$string['pluginname'] = 'Format Toolkit';
$string['privacy:metadata'] = 'Le plugin de format Toolkit ne stocke aucune donnée personnelle.';
$string['restricted'] = 'Restreint';
$string['role_views_no_roles'] = 'Aucun rôle attribuable au niveau du cours n\'a été trouvé.';
$string['role_views_order_actions'] = 'Ordre';
$string['role_views_reset_btn'] = 'Réinitialiser par défaut';
$string['role_views_reset_success'] = 'Paramètres des vues par rôle réinitialisés.';
$string['role_views_role'] = 'Rôle';
$string['role_views_settings'] = 'Vues par rôle et priorité';
$string['role_views_settings_desc'] = 'Configurez les rôles affichés dans les listes de sélection des paramètres du cours et définissez leur ordre de priorité de haut en bas lorsqu\'un utilisateur possède plusieurs rôles dans le même cours.';
$string['role_views_visible'] = 'Afficher dans le cours';
$string['section0name'] = 'Général';
$string['sectionname'] = 'Thème';
$string['setting:indentation'] = 'Autoriser l\'indentation sur la page du cours';
$string['setting:indentation_desc'] = 'Permettre aux enseignants et aux autres utilisateurs disposant de la capacité de gérer les activités d\'indenter des éléments sur la page du cours.';
$string['settingpage:general'] = 'Paramètres généraux';
$string['showfromothers'] = 'Afficher la section';
$string['subplugin_component'] = 'Composant';
$string['subplugin_description'] = 'Description';
$string['subplugin_disabled'] = 'Désactivé';
$string['subplugin_enable'] = 'Activer';
$string['subplugin_enabled'] = 'Activé';
$string['subplugin_error_component_mismatch'] = 'Incohérence de composant : "{$a->expected}" attendu, "{$a->found}" trouvé.';
$string['subplugin_error_downgrade'] = 'Impossible de rétrograder de la version installée {$a->installed} vers {$a->disk}.';
$string['subplugin_error_missing_dependency'] = 'Dépendance manquante ou obsolète : "{$a->dependency}" (requiert {$a->required}).';
$string['subplugin_error_missing_version'] = 'Définition version.php manquante ou invalide.';
$string['subplugin_error_requires_moodle'] = 'Nécessite la version de Moodle {$a->required} (actuelle : {$a->current}).';
$string['subplugin_name'] = 'Sous-plugin';
$string['subplugin_settings'] = 'Paramètres';
$string['subplugin_status'] = 'État';
$string['subplugin_status_downgrade'] = 'Rétrogradation bloquée';
$string['subplugin_status_incompatible'] = 'Incompatible';
$string['subplugin_status_new'] = 'À installer';
$string['subplugin_status_upgrade'] = 'Mise à jour requise';
$string['subplugin_type'] = 'Type';
$string['subplugin_version'] = 'Version';
$string['subplugin_version_downgrade_detail'] = 'Installée : {$a->installed} > Disque : {$a->disk}';
$string['subplugins_apply_upgrades'] = 'Mettre à jour les sous-plugins maintenant';
$string['subplugins_blocked_notice'] = 'Un ou plusieurs sous-plugins présentent des conflits de version (rétrogradation ou prérequis non satisfaits) et ont été bloqués.';
$string['subplugins_none_installed'] = 'Aucun sous-plugin n\'est actuellement installé.';
$string['subplugins_overview'] = 'Vue d\'ensemble des sous-plugins';
$string['subplugins_overview_desc'] = 'Gérez l\'état d\'activation de chaque sous-plugin du format Toolkit. Décocher la case désactivera complètement les fonctionnalités du sous-plugin.';
$string['subplugins_pending_changes_notice'] = 'Des sous-plugins sont en attente d\'installation ou de mise à jour. Ils resteront inactifs jusqu\'à la mise à jour de leur base de données.';
$string['subplugins_upgrades_applied'] = 'Sous-plugins mis à jour avec succès ({$a} traité(s)).';
$string['subplugintype_all_disabled'] = 'Tous les sous-plugins de type "{$a}" sont actuellement désactivés.';
$string['subplugintype_layout'] = 'Mise en page';
$string['subplugintype_layout_extension'] = 'Mise en page (Extension)';
$string['subplugintype_layout_plural'] = 'Mises en page';
$string['subplugintype_layout_view'] = 'Mise en page (Vue)';
$string['subplugintype_not_installed'] = 'Aucun sous-plugin de type "{$a}" n\'est actuellement installé sur le système.';
$string['subplugintype_tool'] = 'Outils';
$string['subplugintype_tool_plural'] = 'Outils';
$string['toolkit:bulkedit'] = 'Activer les actions groupées sur le format de cours toolkit';
$string['toolkit:edit_selected_sections'] = 'Autoriser l\'ajout ou la modification d\'activités dans les sections indiquées.';
$string['toolkit:selectlayout'] = 'Sélectionner et configurer les vues de mise en page du cours';
$string['view_inherit_default'] = 'Utiliser la vue par défaut du cours';
$string['view_standard'] = 'Vue standard';
$string['visibletostudents'] = 'Visible pour les étudiants';
