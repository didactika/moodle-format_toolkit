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

$string['addsections'] = 'Add section';
$string['currentsection'] = 'This section';
$string['editsection'] = 'Edit section';
$string['editsectionname'] = 'Edit section name';
$string['deletesection'] = 'Delete section';
$string['newsectionname'] = 'New name for section {$a}';
$string['sectionname'] = 'Topic';
$string['newsection'] = 'New section';
$string['pluginname'] = 'VLE format';
$string['plugin_description'] = 'The course uses the VLE course format.';
$string['section0name'] = 'General';
$string['page-course-view-vle'] = 'Any course main page in VLE format';
$string['page-course-view-vle-x'] = 'Any course page in VLE format';
$string['hidefromothers'] = 'Hide section';
$string['showfromothers'] = 'Show section';
$string['privacy:metadata'] = 'The VLE format plugin does not store any personal data.';

$string['restricted'] = 'Restricted';
$string['visibletostudents'] = 'Visible to students';

$string['movecm_error_permission_target'] = 'You do not have permission to move activities to the target section.';
$string['movecm_error_permission_source'] = 'You do not have permission to move activities from the source section.';
$string['movecm_error_btn_ok'] = 'Understood';

$string['setting:indentation'] = 'Allow indentation on course page';
$string['setting:indentation_desc'] = 'Allow teachers, and other users with the manage activities capability, to indent items on the course page.';

$string['settingpage:general'] = 'General settings';

$string['vle:bulkedit'] = 'Enable bulkactions on course format vle';
$string['vle:edit_selected_sections'] = 'Enable to add or edit activities in the indicated sections.';
$string['vle:allow_group_name_view'] = 'Allow to see the grouped name view on the course page.';
$string['vle:allow_section_navigation_view'] = 'Allow to see the section navigation view on the course page.';
$string['vle:allow_standard_view'] = 'Allow to see the standard view on the course page.';

$string['subplugins_overview'] = 'Subplugins overview';
$string['subplugins_overview_desc'] = 'Manage the activation status of each VLE format subplugin. Unchecking a box will completely disable the subplugin\'s features across all courses.';
$string['subplugin_type'] = 'Type';
$string['subplugintype_tool'] = 'Tools';
$string['subplugintype_layout'] = 'Layout';
$string['subplugin_name'] = 'Subplugin';
$string['subplugin_component'] = 'Component';
$string['subplugin_version'] = 'Version';
$string['subplugin_description'] = 'Description';
$string['subplugin_settings'] = 'Settings';
$string['subplugin_status'] = 'Status';
$string['subplugin_enable'] = 'Enable';
$string['subplugin_enabled'] = 'Enabled';
$string['subplugin_disabled'] = 'Disabled';
$string['feature:coursefilters'] = 'Course filters';
$string['feature:coursefilters_desc'] = 'Transforms module contents and URLs dynamically using regular expression rules and HTML templates.';
$string['feature:sectionroles'] = 'Section roles';
$string['feature:sectionroles_desc'] = 'Allows restricting editing permissions of specific sections to designated roles and users.';
$string['settingpage:massive_section_permissions'] = 'Permissions by section';
$string['settingpage:course_sections_management'] = 'Section management by role';
$string['subplugintype_not_installed'] = 'No subplugins of type "{$a}" are currently installed in the system.';
$string['subplugintype_all_disabled'] = 'All subplugins of type "{$a}" are currently disabled.';
$string['feature_not_installed'] = 'The feature "{$a}" is not currently installed in the system.';
$string['feature_disabled'] = 'The feature "{$a}" is currently disabled.';
$string['goto_subplugins_management'] = 'Go to subplugins management';
$string['changes_saved_success'] = 'Changes updated';
$string['subplugin_error_missing_version'] = 'Missing or invalid version.php definition.';
$string['subplugin_error_component_mismatch'] = 'Component mismatch: expected "{$a->expected}", found "{$a->found}".';
$string['subplugin_error_requires_moodle'] = 'Requires Moodle version {$a->required} (current: {$a->current}).';
$string['subplugin_error_missing_dependency'] = 'Missing or outdated dependency "{$a->dependency}" (requires {$a->required}).';
$string['subplugin_error_downgrade'] = 'Cannot downgrade from installed version {$a->installed} to {$a->disk}.';
$string['subplugin_status_new'] = 'To be installed';
$string['subplugin_status_upgrade'] = 'To be upgraded';
$string['subplugin_status_downgrade'] = 'Downgrade blocked';
$string['subplugin_status_incompatible'] = 'Incompatible';
$string['subplugin_version_downgrade_detail'] = 'Installed: {$a->installed} > Disk: {$a->disk}';
$string['subplugins_pending_changes_notice'] = 'There are subplugins pending installation or upgrade. They will remain inactive until the database is updated.';
$string['subplugins_blocked_notice'] = 'One or more subplugins have version conflicts (downgrade or unmet requirements) and have been blocked from executing.';
$string['subplugins_apply_upgrades'] = 'Upgrade subplugins database now';
$string['subplugins_upgrades_applied'] = 'Subplugins updated successfully ({$a} processed).';
$string['feature_pending_upgrade'] = 'The feature "{$a}" has a pending installation or upgrade and must be updated before use.';
$string['feature_version_blocked'] = 'The feature "{$a->name}" is blocked due to a version issue: {$a->error}';

if (!class_exists('\format_vle\features\lang_manager')) {
    require_once(__DIR__ . '/../../classes/features/lang_manager.php');
}

\format_vle\features\lang_manager::load_feature_strings(basename(__DIR__), $string);
