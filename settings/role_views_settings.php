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

    $order = array_values(optional_param_array('order', [], PARAM_INT));
    if (empty($order)) {
        $order = view_manager::get_role_priority_order();
    }
    $visible = optional_param_array('visible', [], PARAM_INT);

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

    view_manager::save_role_settings($order, $visible);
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

$roles = view_manager::get_assignable_course_roles();
$visibleroleids = view_manager::get_visible_role_ids();

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('role_views_settings', 'format_toolkit'));
echo html_writer::tag('p', get_string('role_views_settings_desc', 'format_toolkit'), ['class' => 'text-muted mb-4']);

if (empty($roles)) {
    echo $OUTPUT->notification(get_string('role_views_no_roles', 'format_toolkit'), \core\output\notification::NOTIFY_INFO);
    echo $OUTPUT->footer();
    exit;
}

$table = new html_table();
$table->head = [
    get_string('role_views_role', 'format_toolkit'),
    get_string('role_views_visible', 'format_toolkit'),
    get_string('role_views_order_actions', 'format_toolkit'),
];
$table->align = ['left', 'center', 'center'];
$table->attributes['class'] = 'generaltable admintable mt-2 mb-4';
$table->data = [];

$rolekeys = array_keys($roles);
$totalroles = count($rolekeys);
$spacer = $OUTPUT->spacer();

foreach ($rolekeys as $position => $roleid) {
    $role = $roles[$roleid];
    $isfirst = ($position === 0);
    $islast = ($position === $totalroles - 1);
    $isvisible = in_array((int)$roleid, $visibleroleids, true);

    $roletd = html_writer::tag('strong', s($role->localname))
        . ' ' . html_writer::tag('code', s($role->shortname))
        . html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'order[]',
            'value' => (int)$roleid,
        ]);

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

    $btnclasses = 'btn btn-link p-0 border-0 bg-transparent shadow-none';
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
        $visibletd,
        $actionstd,
    ];
}

$formhtml = html_writer::start_tag('form', ['method' => 'post', 'action' => $pageurl->out(false)]);
$formhtml .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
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
echo $OUTPUT->footer();
