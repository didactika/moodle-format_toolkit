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

use format_toolkit\features\feature_manager;
use format_toolkit\features\view_manager;

feature_manager::register_autoloader();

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

echo $OUTPUT->header();
echo html_writer::start_div('ftk');

$header = html_writer::start_tag('header', ['data-region' => 'page-header']);
$header .= html_writer::start_div('ftk-header-row');
$header .= html_writer::start_div('ftk-header-main');
$header .= html_writer::span($OUTPUT->pix_icon('i/role', ''), 'icon-box', ['aria-hidden' => 'true']);
$header .= html_writer::div(
    html_writer::tag('h2', get_string('role_views_settings', 'format_toolkit'), ['class' => 'h4 ftk-title'])
        . html_writer::tag('p', get_string('role_views_settings_desc', 'format_toolkit'), ['class' => 'ftk-subtitle'])
);
$header .= html_writer::end_div();
$header .= html_writer::end_div();
$header .= html_writer::end_tag('header');
echo $header;

if (empty($roles)) {
    $empty = html_writer::start_tag('section', ['class' => 'card']);
    $empty .= html_writer::start_div('ftk-empty-dashed', ['data-region' => 'empty']);
    $empty .= html_writer::span($OUTPUT->pix_icon('i/role', ''), 'icon-box', ['aria-hidden' => 'true']);
    $empty .= html_writer::tag('p', get_string('role_views_no_roles', 'format_toolkit'), ['class' => 'ftk-empty-title']);
    $empty .= html_writer::end_div();
    $empty .= html_writer::end_tag('section');
    echo $empty;
    echo html_writer::end_div();
    echo $OUTPUT->footer();
    exit;
}

$formhtml = html_writer::start_tag('section', ['class' => 'card']);
$formhtml .= html_writer::start_tag('form', ['method' => 'post', 'action' => $pageurl->out(false)]);
$formhtml .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);

$sitedefaultselect = html_writer::select(
    $selectableviews,
    'sitedefault',
    $sitedefault,
    false,
    ['id' => 'id_sitedefault', 'class' => 'custom-select w-auto']
);
$sitedefaultbox = html_writer::start_div('ftk-setting-row');
$sitedefaultbox .= html_writer::div(
    html_writer::tag(
        'label',
        get_string('role_views_site_default', 'format_toolkit'),
        ['for' => 'id_sitedefault', 'class' => 'ftk-setting-label']
    ) . html_writer::tag('p', get_string('role_views_site_default_desc', 'format_toolkit'), ['class' => 'ftk-setting-desc']),
    'ftk-setting-info'
);
$sitedefaultbox .= html_writer::div($sitedefaultselect, 'ftk-setting-control');
$sitedefaultbox .= html_writer::end_div();
$formhtml .= $sitedefaultbox;

$dragicon = '<svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">'
    . '<circle cx="5.5" cy="3.5" r="1.35"/><circle cx="10.5" cy="3.5" r="1.35"/>'
    . '<circle cx="5.5" cy="8" r="1.35"/><circle cx="10.5" cy="8" r="1.35"/>'
    . '<circle cx="5.5" cy="12.5" r="1.35"/><circle cx="10.5" cy="12.5" r="1.35"/>'
    . '</svg>';

$dragheadercell = new html_table_cell(
    html_writer::span(get_string('role_views_order_actions', 'format_toolkit'), 'sr-only')
);
$dragheadercell->header = true;
$dragheadercell->attributes['data-column'] = 'drag';

$table = new html_table();
$table->head = [
    $dragheadercell,
    get_string('role_views_role', 'format_toolkit'),
    get_string('role_views_default_view', 'format_toolkit'),
    get_string('role_views_visible', 'format_toolkit'),
];
$table->align = ['center', 'left', 'left', 'center'];
$table->attributes = [
    'class' => 'table table-hover mb-0',
    'data-reorder-table' => '1',
    'data-reorder-url' => $pageurl->out(false),
    'data-reorder-sesskey' => sesskey(),
    'data-reorder-action' => 'reorder_roles',
    'data-reorder-field' => 'order[]',
];
$table->data = [];

$rolekeys = array_keys($roles);
$roledefaultchoices = ['' => get_string('role_views_inherit_site_default', 'format_toolkit')] + $selectableviews;

foreach ($rolekeys as $roleid) {
    $role = $roles[$roleid];
    $isvisible = in_array((int)$roleid, $visibleroleids, true);
    $selecteddefault = $roledefaults[(int)$roleid] ?? '';
    if ($selecteddefault !== '' && !isset($selectableviews[$selecteddefault])) {
        $selecteddefault = '';
    }

    $draglabel = get_string('role_views_drag_handle', 'format_toolkit', $role->localname);
    $dragbtn = html_writer::tag('button', $dragicon, [
        'type' => 'button',
        'class' => 'btn btn-link btn-icon btn-sm ftk-drag-handle',
        'title' => $draglabel,
        'aria-label' => $draglabel,
    ]);
    $dragcell = new html_table_cell($dragbtn);
    $dragcell->attributes['data-column'] = 'drag';

    $roletd = html_writer::tag('strong', s($role->localname))
        . ' ' . html_writer::tag('code', s($role->shortname), ['class' => 'ftk-code'])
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
    $switchlabel = html_writer::span(s($role->localname), 'sr-only');
    $visibletd = html_writer::start_div('custom-control custom-switch d-inline-block')
        . html_writer::empty_tag('input', $checkboxattrs)
        . html_writer::tag('label', $switchlabel, ['class' => 'custom-control-label', 'for' => $checkboxid])
        . html_writer::end_div();

    $row = new html_table_row([$dragcell, $roletd, $roledefaulttd, $visibletd]);
    $row->attributes['data-drag-row'] = '1';
    $row->attributes['data-item-id'] = (string)(int)$roleid;
    $table->data[] = $row;
}

$formhtml .= html_writer::div(html_writer::table($table), 'table-responsive');

$resetbtn = html_writer::tag('button', get_string('role_views_reset_btn', 'format_toolkit'), [
    'type' => 'submit',
    'name' => 'reset_defaults',
    'value' => '1',
    'class' => 'btn btn-outline-secondary',
]);
$savebtn = html_writer::tag('button', get_string('savechanges', 'admin'), [
    'type' => 'submit',
    'name' => 'save_settings',
    'value' => '1',
    'class' => 'btn btn-primary',
]);
$formhtml .= html_writer::tag('footer', $resetbtn . $savebtn, ['class' => 'card-footer ftk-actions']);
$formhtml .= html_writer::end_tag('form');
$formhtml .= html_writer::end_tag('section');

echo $formhtml;

$cohortsection = html_writer::start_tag('section', ['class' => 'card', 'id' => 'cohort-rules']);
$cohorttitle = html_writer::tag(
    'h3',
    html_writer::span(get_string('cohort_rules_heading', 'format_toolkit'))
        . html_writer::span((string)count($cohortrules), 'badge badge-pill badge-secondary'),
    ['class' => 'ftk-panel-title']
);
$cohortdesc = html_writer::tag('p', get_string('cohort_rules_desc', 'format_toolkit'), ['class' => 'ftk-panel-desc']);
$cohortsection .= html_writer::tag(
    'header',
    html_writer::div($cohorttitle . $cohortdesc),
    ['class' => 'card-header ftk-panel-head']
);

if (!empty($cohortrules)) {
    $rulesform = html_writer::start_tag('form', ['method' => 'post', 'action' => $pageurl->out(false)]);
    $rulesform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);

    $cohortdragheader = new html_table_cell(
        html_writer::span(get_string('role_views_order_actions', 'format_toolkit'), 'sr-only')
    );
    $cohortdragheader->header = true;
    $cohortdragheader->attributes['data-column'] = 'drag';

    $cohortactionsheader = new html_table_cell(get_string('actions'));
    $cohortactionsheader->header = true;
    $cohortactionsheader->attributes['data-column'] = 'actions';

    $rulestable = new html_table();
    $rulestable->head = [
        $cohortdragheader,
        get_string('cohort_rules_cohort', 'format_toolkit'),
        get_string('cohort_rules_role', 'format_toolkit'),
        get_string('cohort_rules_category', 'format_toolkit'),
        get_string('cohort_rules_view', 'format_toolkit'),
        $cohortactionsheader,
    ];
    $rulestable->align = ['center', 'left', 'left', 'left', 'left', 'right'];
    $rulestable->attributes = [
        'class' => 'table table-hover mb-0',
        'data-reorder-table' => '1',
        'data-reorder-url' => $pageurl->out(false),
        'data-reorder-sesskey' => sesskey(),
        'data-reorder-action' => 'reorder_cohort_rules',
        'data-reorder-field' => 'cohort_order[]',
    ];
    $rulestable->data = [];

    foreach ($cohortrules as $rule) {
        $cid = (int)$rule['cohortid'];
        if (isset($cohorts[$cid])) {
            $cohortplaintext = format_string($cohorts[$cid]->name, true, ['context' => $systemcontext]);
            $cohortlabel = html_writer::tag('strong', $cohortplaintext);
            if (!empty($cohorts[$cid]->idnumber)) {
                $cohortlabel .= ' ' . html_writer::tag('code', s($cohorts[$cid]->idnumber), ['class' => 'ftk-code']);
            }
        } else {
            $cohortplaintext = get_string('cohort_rules_missing_cohort', 'format_toolkit', $cid);
            $cohortlabel = html_writer::tag(
                'span',
                $cohortplaintext,
                ['class' => 'text-danger']
            );
        }
        $cohortlabel .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'cohort_order[]',
            'value' => s($rule['id']),
        ]);

        $cohortdraglabel = get_string('role_views_drag_handle', 'format_toolkit', $cohortplaintext);
        $cohortdragbtn = html_writer::tag('button', $dragicon, [
            'type' => 'button',
            'class' => 'btn btn-link btn-icon btn-sm ftk-drag-handle',
            'title' => $cohortdraglabel,
            'aria-label' => $cohortdraglabel,
        ]);
        $cohortdragcell = new html_table_cell($cohortdragbtn);
        $cohortdragcell->attributes['data-column'] = 'drag';

        $rid = (int)$rule['roleid'];
        $rolelabel = ($rid > 0 && isset($roles[$rid]))
            ? s($roles[$rid]->localname)
            : get_string('cohort_rules_all_roles', 'format_toolkit');

        $catid = (int)$rule['categoryid'];
        $catlabel = ($catid > 0 && isset($categories[$catid]))
            ? s($categories[$catid])
            : get_string('cohort_rules_entire_site', 'format_toolkit');

        $viewlabel = html_writer::span(s(view_manager::get_view_display_name($rule['viewid'])), 'badge badge-pill badge-info');

        $editruleurl = (new moodle_url($pageurl, ['edit_cohort_rule' => $rule['id']]))->out(false) . '#cohort-rules-form';
        $ruleactions = html_writer::link(
            $editruleurl,
            $OUTPUT->pix_icon('t/edit', get_string('edit'), '', ['class' => 'iconsmall']),
            [
                'class' => 'btn btn-link btn-icon btn-sm',
                'title' => get_string('edit'),
                'aria-label' => get_string('edit'),
            ]
        );
        $ruleactions .= html_writer::tag(
            'button',
            $OUTPUT->pix_icon('t/delete', get_string('delete'), '', ['class' => 'iconsmall']),
            [
                'type' => 'submit',
                'name' => 'delete_cohort_rule',
                'value' => s($rule['id']),
                'class' => 'btn btn-link btn-icon btn-sm text-danger',
                'title' => get_string('delete'),
                'aria-label' => get_string('delete'),
            ]
        );

        $rulerow = new html_table_row([
            $cohortdragcell,
            $cohortlabel,
            $rolelabel,
            $catlabel,
            $viewlabel,
            html_writer::span($ruleactions, 'd-inline-flex align-items-center flex-nowrap', ['data-column' => 'actions']),
        ]);
        $rulerow->attributes['data-drag-row'] = '1';
        $rulerow->attributes['data-item-id'] = (string)$rule['id'];
        if ($editingrule !== null && $editingrule['id'] === $rule['id']) {
            $rulerow->attributes['class'] = 'table-active';
        }
        $rulestable->data[] = $rulerow;
    }

    $rulesform .= html_writer::div(html_writer::table($rulestable), 'table-responsive');
    $rulesform .= html_writer::end_tag('form');
    $cohortsection .= $rulesform;
} else {
    $emptycohort = html_writer::start_div('ftk-empty-inline', ['data-region' => 'empty']);
    $emptycohort .= html_writer::span(
        $OUTPUT->pix_icon('i/cohort', ''),
        'icon-box icon-box-sm',
        ['aria-hidden' => 'true']
    );
    $emptycohort .= html_writer::tag('span', get_string('cohort_rules_none', 'format_toolkit'), ['class' => 'ftk-empty-text']);
    $emptycohort .= html_writer::end_div();
    $cohortsection .= $emptycohort;
}

$cohortfooter = '';
if (empty($cohorts)) {
    $cohortfooter = html_writer::div(
        html_writer::span($OUTPUT->pix_icon('i/info', ''), 'icon-box', ['aria-hidden' => 'true'])
            . html_writer::div(s(get_string('cohort_rules_no_cohorts', 'format_toolkit')), 'ftk-alert-body'),
        'alert alert-primary ftk-alert-rich mb-0',
        ['role' => 'status']
    );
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

    $selectedcohort = $editingrule !== null ? (int)$editingrule['cohortid'] : '';
    if ($selectedcohort !== '' && $selectedcohort > 0 && !isset($cohortoptions[$selectedcohort])) {
        $cohortoptions[$selectedcohort] = get_string('cohort_rules_missing_cohort', 'format_toolkit', $selectedcohort);
    }
    $selectedrole = $editingrule !== null ? (int)$editingrule['roleid'] : 0;
    $selectedcategory = $editingrule !== null ? (int)$editingrule['categoryid'] : 0;
    $selectedview = $editingrule !== null ? (string)$editingrule['viewid'] : '';

    $addform = html_writer::start_tag('form', [
        'id' => 'cohort-rules-form',
        'method' => 'post',
        'action' => $pageurl->out(false),
    ]);
    $addform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    if ($editingrule !== null) {
        $addform .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'edit_rule_id',
            'value' => s($editingrule['id']),
        ]);
        $addform .= html_writer::div(
            html_writer::span(get_string('cohort_rules_editing', 'format_toolkit'), 'badge badge-pill badge-primary'),
            'mb-2'
        );
    }
    $addform .= html_writer::start_div('ftk-rule-form');

    $addform .= html_writer::div(
        html_writer::tag(
            'label',
            get_string('cohort_rules_cohort', 'format_toolkit'),
            ['for' => 'id_cohortid', 'class' => 'ftk-field-label']
        ) . html_writer::select(
            $cohortoptions,
            'cohortid',
            $selectedcohort,
            false,
            ['id' => 'id_cohortid', 'class' => 'custom-select w-100']
        )
    );
    $addform .= html_writer::div(
        html_writer::tag(
            'label',
            get_string('cohort_rules_role', 'format_toolkit'),
            ['for' => 'id_cohort_roleid', 'class' => 'ftk-field-label']
        ) . html_writer::select(
            $rolefilteroptions,
            'cohort_roleid',
            $selectedrole,
            false,
            ['id' => 'id_cohort_roleid', 'class' => 'custom-select w-100']
        )
    );
    $addform .= html_writer::div(
        html_writer::tag(
            'label',
            get_string('cohort_rules_category', 'format_toolkit'),
            ['for' => 'id_cohort_categoryid', 'class' => 'ftk-field-label']
        ) . html_writer::select(
            $scopeoptions,
            'cohort_categoryid',
            $selectedcategory,
            false,
            ['id' => 'id_cohort_categoryid', 'class' => 'custom-select w-100']
        )
    );
    $addform .= html_writer::div(
        html_writer::tag(
            'label',
            get_string('cohort_rules_view', 'format_toolkit'),
            ['for' => 'id_cohort_viewid', 'class' => 'ftk-field-label']
        ) . html_writer::select(
            $selectableviews,
            'cohort_viewid',
            $selectedview,
            false,
            ['id' => 'id_cohort_viewid', 'class' => 'custom-select w-100']
        )
    );
    if ($editingrule !== null) {
        $submitcontrols = html_writer::tag('button', get_string('savechanges', 'admin'), [
            'type' => 'submit',
            'name' => 'update_cohort_rule',
            'value' => '1',
            'class' => 'btn btn-primary mr-2',
        ]) . html_writer::link(
            $pageurl->out(false) . '#cohort-rules',
            get_string('cancel'),
            ['class' => 'btn btn-outline-secondary']
        );
    } else {
        $submitcontrols = html_writer::tag('button', get_string('cohort_rules_add_btn', 'format_toolkit'), [
            'type' => 'submit',
            'name' => 'add_cohort_rule',
            'value' => '1',
            'class' => 'btn btn-primary',
        ]);
    }
    $addform .= html_writer::div($submitcontrols, 'ftk-rule-submit');

    $addform .= html_writer::end_div();
    $addform .= html_writer::end_tag('form');
    $cohortfooter = $addform;
}

$cohortsection .= html_writer::tag('footer', $cohortfooter, ['class' => 'card-footer']);
$cohortsection .= html_writer::end_tag('section');

echo $cohortsection;
echo html_writer::end_div();
echo $OUTPUT->footer();
