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
 * Administration page for role priority order and visible roles in course view dropdowns.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use format_toolkit\features\view_manager;

admin_externalpage_setup('format_toolkit_role_views');
$PAGE->set_pagetype('admin-setting-format_toolkit_role_views');
$PAGE->requires->js_call_amd('format_toolkit/select_menu', 'init');
$PAGE->requires->js_call_amd('format_toolkit/table_reorder', 'init');

$pageurl = new moodle_url('/course/format/toolkit/settings/role_views_settings.php');

if (data_submitted() && confirm_sesskey()) {
    if (optional_param('reset_defaults', 0, PARAM_BOOL)) {
        view_manager::reset_role_settings();
        redirect(
            $pageurl,
            get_string('role_views_reset_success', 'format_toolkit'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }

    if (optional_param('add_cohort_rule', 0, PARAM_BOOL)) {
        $cohortid = optional_param('cohortid', 0, PARAM_INT);
        $cohortroleid = optional_param('cohort_roleid', 0, PARAM_INT);
        $cohortcategoryid = optional_param('cohort_categoryid', 0, PARAM_INT);
        $cohortviewid = optional_param('cohort_viewid', '', PARAM_ALPHANUMEXT);

        if (view_manager::cohort_rule_exists($cohortid, $cohortroleid, $cohortcategoryid)) {
            redirect(
                $pageurl,
                get_string('cohort_rules_duplicate', 'format_toolkit'),
                null,
                \core\output\notification::NOTIFY_WARNING
            );
        }

        if (view_manager::add_cohort_rule($cohortid, $cohortroleid, $cohortcategoryid, $cohortviewid)) {
            redirect(
                $pageurl,
                get_string('cohort_rules_added_success', 'format_toolkit'),
                null,
                \core\output\notification::NOTIFY_SUCCESS
            );
        }
        redirect(
            $pageurl,
            get_string('cohort_rules_invalid', 'format_toolkit'),
            null,
            \core\output\notification::NOTIFY_WARNING
        );
    }

    if (optional_param('update_cohort_rule', 0, PARAM_BOOL)) {
        $editruleid = optional_param('edit_rule_id', '', PARAM_ALPHANUMEXT);
        $cohortid = optional_param('cohortid', 0, PARAM_INT);
        $cohortroleid = optional_param('cohort_roleid', 0, PARAM_INT);
        $cohortcategoryid = optional_param('cohort_categoryid', 0, PARAM_INT);
        $cohortviewid = optional_param('cohort_viewid', '', PARAM_ALPHANUMEXT);

        if (view_manager::cohort_rule_exists($cohortid, $cohortroleid, $cohortcategoryid, $editruleid)) {
            redirect(
                new moodle_url($pageurl, ['edit_cohort_rule' => $editruleid]),
                get_string('cohort_rules_duplicate', 'format_toolkit'),
                null,
                \core\output\notification::NOTIFY_WARNING
            );
        }

        if (view_manager::update_cohort_rule($editruleid, $cohortid, $cohortroleid, $cohortcategoryid, $cohortviewid)) {
            redirect(
                $pageurl,
                get_string('cohort_rules_updated_success', 'format_toolkit'),
                null,
                \core\output\notification::NOTIFY_SUCCESS
            );
        }
        redirect(
            new moodle_url($pageurl, ['edit_cohort_rule' => $editruleid]),
            get_string('cohort_rules_invalid', 'format_toolkit'),
            null,
            \core\output\notification::NOTIFY_WARNING
        );
    }

    $deletecohortid = optional_param('delete_cohort_rule', '', PARAM_ALPHANUMEXT);
    if ($deletecohortid !== '') {
        view_manager::delete_cohort_rule($deletecohortid);
        redirect(
            $pageurl,
            get_string('cohort_rules_deleted_success', 'format_toolkit'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }

    if (optional_param('reorder_cohort_rules', 0, PARAM_BOOL)) {
        $cohortorder = array_values(optional_param_array('cohort_order', [], PARAM_ALPHANUMEXT));
        view_manager::reorder_cohort_rules($cohortorder);
        if (optional_param('ajax', 0, PARAM_BOOL)) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => 'ok']);
            exit;
        }
        redirect($pageurl);
    }

    if (optional_param('reorder_roles', 0, PARAM_BOOL)) {
        $order = array_values(optional_param_array('order', [], PARAM_INT));
        view_manager::save_role_priority_order($order);
        if (optional_param('ajax', 0, PARAM_BOOL)) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => 'ok']);
            exit;
        }
        redirect($pageurl);
    }

    $order = array_values(optional_param_array('order', [], PARAM_INT));
    if (empty($order)) {
        $order = view_manager::get_role_priority_order();
    }
    $visible = optional_param_array('visible', [], PARAM_INT);
    $rawroledefaults = optional_param_array('roledefault', [], PARAM_ALPHANUMEXT);
    $sitedefault = optional_param('sitedefault', view_manager::VIEW_STANDARD, PARAM_ALPHANUMEXT);

    view_manager::save_role_settings($order, $visible, $rawroledefaults, $sitedefault);
    redirect(
        $pageurl,
        get_string('changes_saved_success', 'format_toolkit'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

$systemcontext = context_system::instance();
$roles = view_manager::get_assignable_course_roles();
$visibleroleids = view_manager::get_visible_role_ids();
$sitedefault = view_manager::get_site_default_view();
$roledefaults = view_manager::get_role_default_views();
$selectableviews = view_manager::get_selectable_views($systemcontext);
$cohortrules = view_manager::get_cohort_rules();

$editcohortruleid = optional_param('edit_cohort_rule', '', PARAM_ALPHANUMEXT);
$editingrule = null;
if ($editcohortruleid !== '') {
    foreach ($cohortrules as $rule) {
        if ($rule['id'] === $editcohortruleid) {
            $editingrule = $rule;
            break;
        }
    }
}

$cohorts = $DB->get_records('cohort', null, 'name ASC', 'id, name, idnumber');
$categories = class_exists('core_course_category') ? \core_course_category::make_categories_list() : [];

$buildoptions = static function(array $choices, mixed $selected): array {
    $result = [];
    foreach ($choices as $value => $label) {
        $result[] = [
            'value' => (string)$value,
            'label' => $label,
            'selected' => (string)$value === (string)$selected,
        ];
    }
    return $result;
};

$roledefaultchoices = ['' => get_string('role_views_inherit_site_default', 'format_toolkit')] + $selectableviews;
$roleitems = [];
foreach ($roles as $roleid => $role) {
    $selecteddefault = $roledefaults[(int)$roleid] ?? '';
    if ($selecteddefault !== '' && !isset($selectableviews[$selecteddefault])) {
        $selecteddefault = '';
    }
    $roleitems[] = [
        'id' => (int)$roleid,
        'localname' => $role->localname,
        'shortname' => $role->shortname,
        'draglabel' => get_string('role_views_drag_handle', 'format_toolkit', $role->localname),
        'visible' => in_array((int)$roleid, $visibleroleids, true),
        'defaultoptions' => $buildoptions($roledefaultchoices, $selecteddefault),
    ];
}

$cohortruleitems = [];
$allrolesstr = get_string('cohort_rules_all_roles', 'format_toolkit');
$entiresitestr = get_string('cohort_rules_entire_site', 'format_toolkit');

foreach ($cohortrules as $rule) {
    $cid = (int)$rule['cohortid'];
    $cohortmissing = !isset($cohorts[$cid]);
    $cohortidnumber = '';
    if (!$cohortmissing) {
        $cohortplaintext = format_string($cohorts[$cid]->name, true, ['context' => $systemcontext]);
        $cohortidnumber = $cohorts[$cid]->idnumber ?? '';
    } else {
        $cohortplaintext = get_string('cohort_rules_missing_cohort', 'format_toolkit', $cid);
    }

    $rid = (int)$rule['roleid'];
    $rolelabel = ($rid > 0 && isset($roles[$rid])) ? $roles[$rid]->localname : $allrolesstr;

    $catid = (int)$rule['categoryid'];
    $catlabel = ($catid > 0 && isset($categories[$catid])) ? $categories[$catid] : $entiresitestr;

    $cohortruleitems[] = [
        'id' => $rule['id'],
        'cohortmissing' => $cohortmissing,
        'cohortname' => $cohortplaintext,
        'hasidnumber' => $cohortidnumber !== '',
        'idnumber' => $cohortidnumber,
        'draglabel' => get_string('role_views_drag_handle', 'format_toolkit', $cohortplaintext),
        'rolelabel' => $rolelabel,
        'catlabel' => $catlabel,
        'viewname' => view_manager::get_view_display_name($rule['viewid']),
        'editurl' => (new moodle_url($pageurl, ['edit_cohort_rule' => $rule['id']]))->out(false) . '#cohort-rules-form',
        'isediting' => $editingrule !== null && $editingrule['id'] === $rule['id'],
    ];
}

$cohortoptions = [];
$rolefilteroptions = [];
$scopeoptions = [];
$cohortviewoptions = [];

if (!empty($cohorts)) {
    $cohortchoices = [];
    foreach ($cohorts as $cohort) {
        $label = format_string($cohort->name, true, ['context' => $systemcontext]);
        if (!empty($cohort->idnumber)) {
            $label .= ' (' . $cohort->idnumber . ')';
        }
        $cohortchoices[(int)$cohort->id] = $label;
    }

    $selectedcohort = $editingrule !== null ? (int)$editingrule['cohortid'] : '';
    if ($selectedcohort !== '' && $selectedcohort > 0 && !isset($cohortchoices[$selectedcohort])) {
        $cohortchoices[$selectedcohort] = get_string('cohort_rules_missing_cohort', 'format_toolkit', $selectedcohort);
    }

    $rolefilterchoices = [0 => $allrolesstr];
    foreach ($roles as $roleid => $role) {
        $rolefilterchoices[(int)$roleid] = $role->localname;
    }

    $scopechoices = [0 => $entiresitestr] + $categories;

    $selectedrole = $editingrule !== null ? (int)$editingrule['roleid'] : 0;
    $selectedcategory = $editingrule !== null ? (int)$editingrule['categoryid'] : 0;
    $selectedview = $editingrule !== null ? (string)$editingrule['viewid'] : '';

    $cohortoptions = $buildoptions($cohortchoices, $selectedcohort);
    $rolefilteroptions = $buildoptions($rolefilterchoices, $selectedrole);
    $scopeoptions = $buildoptions($scopechoices, $selectedcategory);
    $cohortviewoptions = $buildoptions($selectableviews, $selectedview);
}

$context = [
    'actionurl' => $pageurl->out(false),
    'cancelruleurl' => $pageurl->out(false) . '#cohort-rules',
    'sesskey' => sesskey(),
    'hasroles' => !empty($roleitems),
    'sitedefaultoptions' => $buildoptions($selectableviews, $sitedefault),
    'roles' => $roleitems,
    'hascohortrules' => !empty($cohortruleitems),
    'cohortrulecount' => count($cohortruleitems),
    'cohortrules' => $cohortruleitems,
    'hascohorts' => !empty($cohorts),
    'iseditingrule' => $editingrule !== null,
    'editruleid' => $editingrule !== null ? $editingrule['id'] : '',
    'cohortoptions' => $cohortoptions,
    'rolefilteroptions' => $rolefilteroptions,
    'scopeoptions' => $scopeoptions,
    'cohortviewoptions' => $cohortviewoptions,
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('format_toolkit/settings/role_views_settings', $context);
echo $OUTPUT->footer();
