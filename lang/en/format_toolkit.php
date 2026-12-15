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

$string['addsections'] = 'Add section';
$string['changes_saved_success'] = 'Changes updated';
$string['cohort_rules_add_btn'] = 'Add rule';
$string['cohort_rules_added_success'] = 'Cohort rule added.';
$string['cohort_rules_all_roles'] = 'All roles';
$string['cohort_rules_category'] = 'Category scope';
$string['cohort_rules_cohort'] = 'Cohort';
$string['cohort_rules_deleted_success'] = 'Cohort rule removed.';
$string['cohort_rules_desc'] = 'Assign course views dynamically to members of a cohort (Scenario A). Rules are evaluated from top to bottom and take precedence over site-level role defaults, unless explicitly overridden in the course.';
$string['cohort_rules_duplicate'] = 'A rule already exists for this cohort, role, and category combination.';
$string['cohort_rules_editing'] = 'Editing cohort rule';
$string['cohort_rules_entire_site'] = 'Entire site (all categories)';
$string['cohort_rules_heading'] = 'Cohort rules';
$string['cohort_rules_invalid'] = 'Could not add cohort rule. Select a valid cohort and view.';
$string['cohort_rules_missing_cohort'] = 'Missing cohort (#{$a})';
$string['cohort_rules_no_cohorts'] = 'No cohorts exist in the system yet.';
$string['cohort_rules_none'] = 'No cohort rules configured yet.';
$string['cohort_rules_role'] = 'Role filter';
$string['cohort_rules_updated_success'] = 'Cohort rule updated.';
$string['cohort_rules_view'] = 'View';
$string['courseoption:defaultlayout'] = 'Default course view';
$string['courseoption:defaultlayout_help'] = 'Optionally override the layout view for this course. Leaving it set to inherit uses cohort rules and site defaults automatically.';
$string['courseoption:rolelayout'] = 'View for role: {$a}';
$string['courseoption:rolelayout_help'] = 'Optionally override the course view for users assigned this role. Role priority order (configured in plugin settings) determines which view wins if a user holds multiple roles.';
$string['currentsection'] = 'This section';
$string['deletesection'] = 'Delete section';
$string['editsection'] = 'Edit section';
$string['editsectionname'] = 'Edit section name';
$string['feature_disabled'] = 'The feature "{$a}" is currently disabled.';
$string['feature_not_installed'] = 'The feature "{$a}" is not currently installed in the system.';
$string['feature_pending_upgrade'] = 'The feature "{$a}" has a pending installation or upgrade and must be updated before use.';
$string['feature_version_blocked'] = 'The feature "{$a->name}" is blocked due to a version issue: {$a->error}';
$string['goto_subplugins_management'] = 'Go to subplugins management';
$string['hidefromothers'] = 'Hide section';
$string['movecm_error_btn_ok'] = 'Understood';
$string['movecm_error_permission_source'] = 'You do not have permission to move activities from the source section.';
$string['movecm_error_permission_target'] = 'You do not have permission to move activities to the target section.';
$string['newsection'] = 'New section';
$string['newsectionname'] = 'New name for section {$a}';
$string['page-course-view-toolkit'] = 'Any course main page in Toolkit format';
$string['page-course-view-toolkit-x'] = 'Any course page in Toolkit format';
$string['plugin_description'] = 'The course uses the Toolkit course format.';
$string['pluginname'] = 'Toolkit format';
$string['privacy:metadata'] = 'The Toolkit format plugin does not store any personal data.';
$string['restricted'] = 'Restricted';
$string['role_views_default_view'] = 'Default view (Site)';
$string['role_views_drag_handle'] = 'Drag to reorder {$a}';
$string['role_views_inherit_site_default'] = 'Inherit site default';
$string['role_views_no_roles'] = 'No course-assignable roles were found.';
$string['role_views_order_actions'] = 'Order';
$string['role_views_reset_btn'] = 'Reset to defaults';
$string['role_views_reset_success'] = 'Role view settings reset to defaults.';
$string['role_views_role'] = 'Role';
$string['role_views_settings'] = 'Role views & priority';
$string['role_views_settings_desc'] = 'Define default course views across the entire site by role, control which role overrides can be configured per course, and set role priority order from top to bottom.';
$string['role_views_site_default'] = 'Site fallback default view';
$string['role_views_site_default_desc'] = 'Used for all Toolkit courses when no course override, cohort rule, or site role default applies.';
$string['role_views_visible'] = 'Configurable per course';
$string['section0name'] = 'General';
$string['sectionname'] = 'Topic';
$string['setting:indentation'] = 'Allow indentation on course page';
$string['setting:indentation_desc'] = 'Allow teachers, and other users with the manage activities capability, to indent items on the course page.';
$string['settingpage:general'] = 'General settings';
$string['showfromothers'] = 'Show section';
$string['subplugin_component'] = 'Component';
$string['subplugin_description'] = 'Description';
$string['subplugin_disabled'] = 'Disabled';
$string['subplugin_enable'] = 'Enable';
$string['subplugin_enabled'] = 'Enabled';
$string['subplugin_error_component_mismatch'] = 'Component mismatch: expected "{$a->expected}", found "{$a->found}".';
$string['subplugin_error_downgrade'] = 'Cannot downgrade from installed version {$a->installed} to {$a->disk}.';
$string['subplugin_error_missing_dependency'] = 'Missing or outdated dependency "{$a->dependency}" (requires {$a->required}).';
$string['subplugin_error_missing_version'] = 'Missing or invalid version.php definition.';
$string['subplugin_error_requires_moodle'] = 'Requires Moodle version {$a->required} (current: {$a->current}).';
$string['subplugin_name'] = 'Subplugin';
$string['subplugin_settings'] = 'Settings';
$string['subplugin_status'] = 'Status';
$string['subplugin_status_downgrade'] = 'Downgrade blocked';
$string['subplugin_status_incompatible'] = 'Incompatible';
$string['subplugin_status_new'] = 'To be installed';
$string['subplugin_status_upgrade'] = 'To be upgraded';
$string['subplugin_type'] = 'Type';
$string['subplugin_version'] = 'Version';
$string['subplugin_version_downgrade_detail'] = 'Installed: {$a->installed} > Disk: {$a->disk}';
$string['subplugins_apply_upgrades'] = 'Upgrade subplugins database now';
$string['subplugins_blocked_notice'] = 'One or more subplugins have version conflicts (downgrade or unmet requirements) and have been blocked from executing.';
$string['subplugins_none_installed'] = 'No subplugins are currently installed.';
$string['subplugins_overview'] = 'Subplugins overview';
$string['subplugins_overview_desc'] = 'Manage the activation status of each Toolkit format subplugin. Unchecking a box will completely disable the subplugin\'s features across all courses.';
$string['subplugins_pending_changes_notice'] = 'There are subplugins pending installation or upgrade. They will remain inactive until the database is updated.';
$string['subplugins_upgrades_applied'] = 'Subplugins updated successfully ({$a} processed).';
$string['subplugintype_all_disabled'] = 'All subplugins of type "{$a}" are currently disabled.';
$string['subplugintype_layout'] = 'Layout';
$string['subplugintype_layout_extension'] = 'Layout (Extension)';
$string['subplugintype_layout_plural'] = 'Layouts';
$string['subplugintype_layout_view'] = 'Layout (View)';
$string['subplugintype_not_installed'] = 'No subplugins of type "{$a}" are currently installed in the system.';
$string['subplugintype_tool'] = 'Tools';
$string['subplugintype_tool_plural'] = 'Tools';
$string['toolkit:bulkedit'] = 'Enable bulkactions on course format toolkit';
$string['toolkit:edit_selected_sections'] = 'Enable to add or edit activities in the indicated sections.';
$string['toolkit:selectlayout'] = 'Select and configure course layout views';
$string['view_inherit_default'] = 'Use course default view';
$string['view_inherit_role_site'] = 'Inherit (site role default: {$a})';
$string['view_inherit_site'] = 'Inherit (site/cohort rules — fallback: {$a})';
$string['view_standard'] = 'Standard view';
$string['visibletostudents'] = 'Visible to students';
