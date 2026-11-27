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
$string['editsectionroles'] = 'Select editing roles';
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
$string['settingpage:massive_section_permissions'] = 'Permissions by section';
$string['settingpage:course_sections_management'] = 'Section management by role';

$string['massive_section_permissions:title'] = 'Massive section permissions';
$string['massive_section_permissions:only_vle_courses_apply_info'] = 'These changes will be applied exclusively to courses using the VLE format.';
$string['massive_section_permissions:action_on_permission'] = 'Action on permissions';
$string['massive_section_permissions:grant_permission'] = 'Grant permission';
$string['massive_section_permissions:revoke_permission'] = 'Revoke permission';
$string['massive_section_permissions:apply_to_all_categories'] = 'Apply to all categories';
$string['massive_section_permissions:specific_categories'] = 'Apply to specific categories';
$string['massive_section_permissions:apply_to_all_courses'] = 'Apply to all courses';
$string['massive_section_permissions:specific_courses'] = 'Specific courses';
$string['massive_section_permissions:section_names_to_apply_permissions'] = 'Section names to apply permissions to edit';
$string['massive_section_permissions:section_names_to_apply_permissions_help'] = 'Comma-separated section names (",") where permissions to add activities apply.';
$string['massive_section_permissions:applicable_roles'] = 'Applicable roles';

$string['course_sections_management:title'] = 'Course Section Management (VLE Format)';
$string['course_sections_management:courses'] = 'Courses';
$string['course_sections_management:selected_course_sections'] = 'Sections of the Selected Course';
$string['course_sections_management:add_remove_sections'] = 'Add/Remove Allowed Roles to Edit This Section';
$string['course_sections_management:select_course_and_section'] = 'Select Course and Section First';

$string['section_management_roles_selection:title'] = 'Allowed Roles';
$string['section_management_roles_selection:heading'] = 'Allowed Roles';
$string['section_management_roles_selection:page_heading'] = 'Roles allowed to edit the section: {$a}';
$string['section_management_roles_selection:roles_with_permission'] = 'Roles with permission to edit this section';
$string['section_management_roles_selection:roles_without_permission'] = 'Roles with permission to edit this section';
$string['section_management_roles_selection:add'] = '◄ Add';
$string['section_management_roles_selection:remove'] = 'Remove ►';
$string['section_management_roles_selection:back_to_menu'] = 'Back to the sections menu';

$string['course_modules_filters:course_filters'] = 'Course filter management';
$string['course_modules_filters:enable_course_filters'] = 'Enable course module filters';
$string['course_modules_filters:enable_course_filters_desc'] = 'Allows scanning and transforming specific aspects of modules in the course view based on dynamic filters.';
$string['course_modules_filters:filter_disabled_warning'] = 'Warning: The course filter engine is disabled in the general settings.';
$string['course_modules_filters:filter_management_desc'] = 'Configure the snippets to be replaced and the parameters the plugin should detect to automatically transform them into interactive elements.';
$string['course_modules_filters:addnewfilter'] = 'Add new filter';
$string['course_modules_filters:import_filters'] = 'Import filters';
$string['course_modules_filters:conflict_action'] = 'Action on conflict';
$string['course_modules_filters:conflict_rename'] = 'Rename (keep both)';
$string['course_modules_filters:conflict_overwrite'] = 'Overwrite existing';
$string['course_modules_filters:conflict_skip'] = 'Skip existing';
$string['course_modules_filters:import_success'] = 'Successfully imported {$a->imported} filter(s), {$a->skipped} skipped.';
$string['course_modules_filters:selected_count'] = '{$a} selected';
$string['course_modules_filters:deletecheckbulk'] = 'Are you sure you want to delete the selected filters?';
$string['course_modules_filters:export_all'] = 'Export all';
$string['course_modules_filters:filter_configuration'] = 'Filter configuration';
$string['course_modules_filters:filter_name'] = 'Filter name';
$string['course_modules_filters:filter_match_pattern'] = 'Matching Pattern (Regex)';
$string['course_modules_filters:target_modules'] = 'Target modules';
$string['course_modules_filters:target_fields'] = 'Target fields';
$string['course_modules_filters:url_options'] = 'URL options';
$string['course_modules_filters:type_replace_name'] = 'Replace name';
$string['course_modules_filters:filter_match_pattern_help'] = 'Regular expression that will trigger the filter. You don\'t need to add delimiters (like / or #). You can use classic capture groups () or named groups, for example: ^https:\/\/www\.youtube\.com\/watch\?v=(?P<id_video>[a-zA-Z0-9_-]+)$';
$string['course_modules_filters:filter_match_type'] = 'Course module type to apply';
$string['course_modules_filters:match_type_text'] = 'Text-type module';
$string['course_modules_filters:match_type_url'] = 'URL-type module';
$string['course_modules_filters:filter_replace_type'] = 'Output Format';
$string['course_modules_filters:hide_name'] = 'Hide module name';
$string['course_modules_filters:hide_name_desc'] = 'Hide the name of the modules affected by the filter.';
$string['course_modules_filters:align'] = 'Resource alignment';
$string['course_modules_filters:align_center'] = 'Center';
$string['course_modules_filters:width'] = 'Maximum width';
$string['course_modules_filters:width_help'] = 'Defines the horizontal size of the element. You can use pixels (e.g., 320px, 600px) or percentages (e.g., 100%, 50%). The default is 320px.';
$string['course_modules_filters:type_preview'] = 'Embedded thumbnail preview';
$string['course_modules_filters:type_html'] = 'HTML Snippet / Text';
$string['course_modules_filters:type_iframe_embed'] = 'Iframe embedded';
$string['course_modules_filters:filter_template'] = 'Replacement Template';
$string['course_modules_filters:filter_template_help'] = 'Resulting HTML code. Use curly braces or the dollar sign to inject the capture groups for your Regular Expression. You can use numbers for regular groups ({1}, $1) or names for named groups ({id_video}, $id_video). Example: <iframe src="https://youtube.com/embed/{id_video}"></iframe>';
$string['course_modules_filters:ignore_display'] = 'Ignore Moodle display settings (allows interaction with embeds like iframes)';
$string['course_modules_filters:filter_status'] = 'Filter status';
$string['course_modules_filters:test_header'] = 'Real-Time Tester';
$string['course_modules_filters:test_desc'] = 'Test your Regular Expression and your Template before saving.';
$string['course_modules_filters:test_input'] = 'Test Text / URL';
$string['course_modules_filters:test_initial'] = 'The template result will appear here...';
$string['course_modules_filters:test_waiting'] = 'Waiting for test data... Enter the Regex Pattern and a test URL/Text.';
$string['course_modules_filters:test_success'] = 'Match successful! HTML Result:';
$string['course_modules_filters:test_nomatch'] = 'The test text does not match your Regex Pattern.';
$string['course_modules_filters:test_error'] = 'Syntax error in the Regular Expression:';
$string['course_modules_filters:test_warn'] = 'VLE Filter: Not all tester items were found.';
$string['course_modules_filters:editfilter'] = 'Edit filter';
$string['course_modules_filters:invalidregex'] = 'The regular expression is invalid. Please check the parentheses and regex syntax.';
$string['course_modules_filters:filtersaved'] = 'The filter has been saved successfully.';
$string['course_modules_filters:filteradded'] = 'New filter added successfully.';
$string['course_modules_filters:filterdeleted'] = 'The filter has been deleted successfully.';
$string['course_modules_filters:nofilters'] = 'No filters have been configured yet. Click "Add new filter" to get started.';
$string['course_modules_filters:no_file_uploaded'] = 'No file was uploaded.';
$string['course_modules_filters:invalid_yaml_file'] = 'The uploaded file does not contain valid YAML or JSON data.';
$string['course_modules_filters:item_missing_required_fields'] = 'Item #{$a} is missing required fields (name, match_pattern, or template).';

$string['vle:bulkedit'] = 'Enable bulkactions on course format vle';
$string['vle:edit_selected_sections'] = 'Enable to add or edit activities in the indicated sections.';
$string['vle:allow_group_name_view'] = 'Allow to see the grouped name view on the course page.';
$string['vle:allow_section_navigation_view'] = 'Allow to see the section navigation view on the course page.';
$string['vle:allow_standard_view'] = 'Allow to see the standard view on the course page.';

$string['subplugins_overview'] = 'Subplugins overview';
$string['subplugins_overview_desc'] = 'Manage the activation status of each VLE format subplugin. Unchecking a box will completely disable the subplugin\'s features across all courses.';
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
$string['sectionroles:disabled_warning'] = 'The section roles subplugin is currently disabled. Section restrictions will not apply to courses until re-enabled.';
$string['changes_saved_success'] = 'Changes updated';

if (!class_exists('\format_vle\feature_lang_manager')) {
    require_once(__DIR__ . '/../../classes/feature_lang_manager.php');
}

\format_vle\feature_lang_manager::load_feature_strings(basename(__DIR__), $string);
