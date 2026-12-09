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
require_once($CFG->dirroot . '/course/format/toolkit/classes/features/feature_base.php');
require_once($CFG->dirroot . '/course/format/toolkit/classes/features/feature_manager.php');

use format_toolkit\features\feature_manager;
use format_toolkit\features\view_manager;

feature_manager::register_autoloader();

admin_externalpage_setup('format_toolkit_role_views');
$PAGE->set_pagetype('admin-setting-format_toolkit_role_views');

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

    $moveupcohortid = optional_param('moveup_cohort_rule', '', PARAM_ALPHANUMEXT);
    $movedowncohortid = optional_param('movedown_cohort_rule', '', PARAM_ALPHANUMEXT);
    if ($moveupcohortid !== '') {
        view_manager::move_cohort_rule($moveupcohortid, -1);
        redirect($pageurl);
    } else if ($movedowncohortid !== '') {
        view_manager::move_cohort_rule($movedowncohortid, 1);
        redirect($pageurl);
    }

    $order = array_values(optional_param_array('order', [], PARAM_INT));
    if (empty($order)) {
        $order = view_manager::get_role_priority_order();
    }
    $visible = optional_param_array('visible', [], PARAM_INT);
    $rawroledefaults = optional_param_array('roledefault', [], PARAM_ALPHANUMEXT);
    $sitedefault = optional_param('sitedefault', view_manager::VIEW_STANDARD, PARAM_ALPHANUMEXT);

    $moveupid = optional_param('moveup', 0, PARAM_INT);
    $movedownid = optional_param('movedown', 0, PARAM_INT);

    if ($moveupid > 0) {
        $idx = array_search($moveupid, $order, true);
        if ($idx !== false && $idx > 0) {
            $tmp = $order[$idx - 1];
            $order[$idx - 1] = $order[$idx];
            $order[$idx] = $tmp;
        }
    } else if ($movedownid > 0) {
        $idx = array_search($movedownid, $order, true);
        if ($idx !== false && $idx < count($order) - 1) {
            $tmp = $order[$idx + 1];
            $order[$idx + 1] = $order[$idx];
            $order[$idx] = $tmp;
        }
    }

    view_manager::save_role_settings($order, $visible, $rawroledefaults, $sitedefault);
    if ($moveupid > 0 || $movedownid > 0) {
        redirect($pageurl);
    }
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

$cohorts = $DB->get_records('cohort', null, 'name ASC', 'id, name, idnumber');
$categories = class_exists('core_course_category') ? \core_course_category::make_categories_list() : [];

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('role_views_settings', 'format_toolkit'));
echo html_writer::tag('p', get_string('role_views_settings_desc', 'format_toolkit'), ['class' => 'text-muted mb-4']);

if (empty($roles)) {
    echo $OUTPUT->notification(get_string('role_views_no_roles', 'format_toolkit'), \core\output\notification::NOTIFY_INFO);
    echo $OUTPUT->footer();
    exit;
}

$formhtml = html_writer::start_tag('form', ['method' => 'post', 'action' => $pageurl->out(false)]);
$formhtml .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);

$sitedefaultselect = html_writer::select(
    $selectableviews,
    'sitedefault',
    $sitedefault,
    false,
    ['id' => 'id_sitedefault', 'class' => 'custom-select w-auto']
);
$sitedefaultbox = html_writer::start_div('form-group row align-items-center mb-4 p-3 border rounded bg-light');
$sitedefaultbox .= html_writer::tag(
    'label',
    html_writer::tag('strong', get_string('role_views_site_default', 'format_toolkit')),
    ['for' => 'id_sitedefault', 'class' => 'col-md-4 col-form-label']
);
$sitedefaultdesc = html_writer::tag(
    'div',
    get_string('role_views_site_default_desc', 'format_toolkit'),
    ['class' => 'form-text text-muted small mt-1']
);
$sitedefaultbox .= html_writer::div($sitedefaultselect . $sitedefaultdesc, 'col-md-8');
$sitedefaultbox .= html_writer::end_div();
$formhtml .= $sitedefaultbox;

$table = new html_table();
$table->head = [
    get_string('role_views_role', 'format_toolkit'),
    get_string('role_views_default_view', 'format_toolkit'),
    get_string('role_views_visible', 'format_toolkit'),
    get_string('role_views_order_actions', 'format_toolkit'),
];
$table->align = ['left', 'left', 'center', 'center'];
$table->attributes['class'] = 'generaltable admintable mt-2 mb-4';
$table->data = [];

$rolekeys = array_keys($roles);
$totalroles = count($rolekeys);
$spacer = $OUTPUT->spacer();
$roledefaultchoices = ['' => get_string('role_views_inherit_site_default', 'format_toolkit')] + $selectableviews;
$btnclasses = 'btn btn-link p-0 border-0 bg-transparent shadow-none';

foreach ($rolekeys as $position => $roleid) {
    $role = $roles[$roleid];
    $isfirst = ($position === 0);
    $islast = ($position === $totalroles - 1);
    $isvisible = in_array((int)$roleid, $visibleroleids, true);
    $selecteddefault = $roledefaults[(int)$roleid] ?? '';
    if ($selecteddefault !== '' && !isset($selectableviews[$selecteddefault])) {
        $selecteddefault = '';
    }

    $roletd = html_writer::tag('strong', s($role->localname))
        . ' ' . html_writer::tag('code', s($role->shortname))
        . html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'order[]',
            'value' => (int)$roleid,
        ]);

    $roledefaulttd = html_writer::select(
        $roledefaultchoices,
        'roledefault[' . (int)$roleid . ']',
        $selecteddefault,
        false,
        ['class' => 'custom-select custom-select-sm w-auto']
    );

    $checkboxid = 'role_visible_' . (int)$roleid;
    $checkboxattrs = [
        'type' => 'checkbox',
        'name' => 'visible[]',
        'value' => (int)$roleid,
        'id' => $checkboxid,
        'class' => 'custom-control-input',
    ];
    if ($isvisible) {
        $checkboxattrs['checked'] = 'checked';
    }
    $visibletd = html_writer::start_div('custom-control custom-switch d-inline-block')
        . html_writer::empty_tag('input', $checkboxattrs)
        . html_writer::tag('label', '', ['class' => 'custom-control-label', 'for' => $checkboxid])
        . html_writer::end_div();

    $actionstd = '';
    if (!$isfirst) {
        $actionstd .= html_writer::tag(
            'button',
            $OUTPUT->pix_icon('t/up', get_string('moveup'), '', ['class' => 'iconsmall']),
            [
                'type' => 'submit',
                'name' => 'moveup',
                'value' => (int)$roleid,
                'class' => $btnclasses,
                'title' => get_string('moveup'),
            ]
        );
    } else {
        $actionstd .= $spacer;
    }

    if (!$islast) {
        $actionstd .= html_writer::tag(
            'button',
            $OUTPUT->pix_icon('t/down', get_string('movedown'), '', ['class' => 'iconsmall']),
            [
                'type' => 'submit',
                'name' => 'movedown',
                'value' => (int)$roleid,
                'class' => $btnclasses,
                'title' => get_string('movedown'),
            ]
        );
    } else {
        $actionstd .= $spacer;
    }

    $table->data[] = [
        $roletd,
        $roledefaulttd,
        $visibletd,
        $actionstd,
    ];
}

$formhtml .= html_writer::table($table);

$savebtn = html_writer::tag('button', get_string('savechanges', 'admin'), [
    'type' => 'submit',
    'name' => 'save_settings',
    'value' => '1',
    'class' => 'btn btn-primary',
]);
$resetbtn = html_writer::tag('button', get_string('role_views_reset_btn', 'format_toolkit'), [
    'type' => 'submit',
    'name' => 'reset_defaults',
    'value' => '1',
    'class' => 'btn btn-secondary ml-2',
]);
$formhtml .= html_writer::div($savebtn . $resetbtn, 'text-center my-4');
$formhtml .= html_writer::end_tag('form');

echo $formhtml;

echo html_writer::empty_tag('hr', ['class' => 'my-5']);
echo $OUTPUT->heading(get_string('cohort_rules_heading', 'format_toolkit'), 3);
echo html_writer::tag('p', get_string('cohort_rules_desc', 'format_toolkit'), ['class' => 'text-muted mb-3']);

if (!empty($cohortrules)) {
    $rulesform = html_writer::start_tag('form', ['method' => 'post', 'action' => $pageurl->out(false)]);
    $rulesform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);

    $rulestable = new html_table();
    $rulestable->head = [
        get_string('cohort_rules_cohort', 'format_toolkit'),
        get_string('cohort_rules_role', 'format_toolkit'),
        get_string('cohort_rules_category', 'format_toolkit'),
        get_string('cohort_rules_view', 'format_toolkit'),
        get_string('role_views_order_actions', 'format_toolkit'),
    ];
    $rulestable->align = ['left', 'left', 'left', 'left', 'center'];
    $rulestable->attributes['class'] = 'generaltable admintable mt-2 mb-4';
    $rulestable->data = [];

    $totalrules = count($cohortrules);
    foreach ($cohortrules as $idx => $rule) {
        $cid = (int)$rule['cohortid'];
        if (isset($cohorts[$cid])) {
            $cohortlabel = format_string($cohorts[$cid]->name, true, ['context' => $systemcontext]);
            if (!empty($cohorts[$cid]->idnumber)) {
                $cohortlabel .= ' ' . html_writer::tag('code', s($cohorts[$cid]->idnumber));
            }
        } else {
            $cohortlabel = html_writer::tag(
                'span',
                get_string('cohort_rules_missing_cohort', 'format_toolkit', $cid),
                ['class' => 'text-danger']
            );
        }

        $rid = (int)$rule['roleid'];
        $rolelabel = ($rid > 0 && isset($roles[$rid]))
            ? s($roles[$rid]->localname)
            : get_string('cohort_rules_all_roles', 'format_toolkit');

        $catid = (int)$rule['categoryid'];
        $catlabel = ($catid > 0 && isset($categories[$catid]))
            ? s($categories[$catid])
            : get_string('cohort_rules_entire_site', 'format_toolkit');

        $viewlabel = s(view_manager::get_view_display_name($rule['viewid']));

        $ruleactions = '';
        if ($idx > 0) {
            $ruleactions .= html_writer::tag(
                'button',
                $OUTPUT->pix_icon('t/up', get_string('moveup'), '', ['class' => 'iconsmall']),
                [
                    'type' => 'submit',
                    'name' => 'moveup_cohort_rule',
                    'value' => s($rule['id']),
                    'class' => $btnclasses,
                    'title' => get_string('moveup'),
                ]
            );
        } else {
            $ruleactions .= $spacer;
        }

        if ($idx < $totalrules - 1) {
            $ruleactions .= html_writer::tag(
                'button',
                $OUTPUT->pix_icon('t/down', get_string('movedown'), '', ['class' => 'iconsmall']),
                [
                    'type' => 'submit',
                    'name' => 'movedown_cohort_rule',
                    'value' => s($rule['id']),
                    'class' => $btnclasses,
                    'title' => get_string('movedown'),
                ]
            );
        } else {
            $ruleactions .= $spacer;
        }

        $ruleactions .= html_writer::tag(
            'button',
            $OUTPUT->pix_icon('t/delete', get_string('delete'), '', ['class' => 'iconsmall']),
            [
                'type' => 'submit',
                'name' => 'delete_cohort_rule',
                'value' => s($rule['id']),
                'class' => $btnclasses . ' ml-2',
                'title' => get_string('delete'),
            ]
        );

        $rulestable->data[] = [
            $cohortlabel,
            $rolelabel,
            $catlabel,
            $viewlabel,
            $ruleactions,
        ];
    }

    $rulesform .= html_writer::table($rulestable);
    $rulesform .= html_writer::end_tag('form');
    echo $rulesform;
} else {
    echo html_writer::tag('p', get_string('cohort_rules_none', 'format_toolkit'), ['class' => 'text-muted font-italic']);
}

if (empty($cohorts)) {
    echo $OUTPUT->notification(get_string('cohort_rules_no_cohorts', 'format_toolkit'), \core\output\notification::NOTIFY_INFO);
} else {
    $cohortoptions = [];
    foreach ($cohorts as $cohort) {
        $label = format_string($cohort->name, true, ['context' => $systemcontext]);
        if (!empty($cohort->idnumber)) {
            $label .= ' (' . $cohort->idnumber . ')';
        }
        $cohortoptions[(int)$cohort->id] = $label;
    }

    $rolefilteroptions = [0 => get_string('cohort_rules_all_roles', 'format_toolkit')];
    foreach ($roles as $roleid => $role) {
        $rolefilteroptions[(int)$roleid] = $role->localname;
    }

    $scopeoptions = [0 => get_string('cohort_rules_entire_site', 'format_toolkit')] + $categories;

    $addform = html_writer::start_tag('form', [
        'method' => 'post',
        'action' => $pageurl->out(false),
        'class' => 'p-3 border rounded bg-light mt-3',
    ]);
    $addform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    $addform .= html_writer::start_div('form-row align-items-end');

    $addform .= html_writer::div(
        html_writer::tag('label', get_string('cohort_rules_cohort', 'format_toolkit'), ['for' => 'id_cohortid'])
        . html_writer::select($cohortoptions, 'cohortid', '', false, ['id' => 'id_cohortid', 'class' => 'custom-select']),
        'form-group col-md-3'
    );
    $addform .= html_writer::div(
        html_writer::tag('label', get_string('cohort_rules_role', 'format_toolkit'), ['for' => 'id_cohort_roleid'])
        . html_writer::select(
            $rolefilteroptions,
            'cohort_roleid',
            0,
            false,
            ['id' => 'id_cohort_roleid', 'class' => 'custom-select']
        ),
        'form-group col-md-3'
    );
    $addform .= html_writer::div(
        html_writer::tag('label', get_string('cohort_rules_category', 'format_toolkit'), ['for' => 'id_cohort_categoryid'])
        . html_writer::select(
            $scopeoptions,
            'cohort_categoryid',
            0,
            false,
            ['id' => 'id_cohort_categoryid', 'class' => 'custom-select']
        ),
        'form-group col-md-3'
    );
    $addform .= html_writer::div(
        html_writer::tag('label', get_string('cohort_rules_view', 'format_toolkit'), ['for' => 'id_cohort_viewid'])
        . html_writer::select(
            $selectableviews,
            'cohort_viewid',
            '',
            false,
            ['id' => 'id_cohort_viewid', 'class' => 'custom-select']
        ),
        'form-group col-md-2'
    );
    $addform .= html_writer::div(
        html_writer::tag('button', get_string('cohort_rules_add_btn', 'format_toolkit'), [
            'type' => 'submit',
            'name' => 'add_cohort_rule',
            'value' => '1',
            'class' => 'btn btn-primary btn-block',
        ]),
        'form-group col-md-1'
    );

    $addform .= html_writer::end_div();
    $addform .= html_writer::end_tag('form');
    echo $addform;
}

echo $OUTPUT->footer();
