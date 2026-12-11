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
 * Management and overview of format_toolkit subplugins.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

\format_toolkit\features\feature_manager::register_autoloader();

admin_externalpage_setup('format_toolkit_subplugins');
$PAGE->set_pagetype('admin-setting-format_toolkit_subplugins');

$pageurl = new moodle_url('/course/format/toolkit/settings/subplugins_management.php');

$data = data_submitted();
if ($data && confirm_sesskey()) {
    $action = optional_param('action', '', PARAM_ALPHAEXT);

    if ($action === 'upgrade_subplugins') {
        $summary = \format_toolkit\features\feature_manager::apply_pending_upgrades();
        if (!empty($summary['errors'])) {
            redirect(
                $pageurl,
                implode("\n", $summary['errors']),
                null,
                \core\output\notification::NOTIFY_ERROR
            );
        }
        redirect(
            $pageurl,
            get_string('subplugins_upgrades_applied', 'format_toolkit', $summary['updated']),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }

    $allsubs = \format_toolkit\features\feature_manager::get_all_subplugins();
    $subplugins = optional_param_array('subplugins', [], PARAM_INT);
    $changed = false;

    $blockedstatuses = [
        \format_toolkit\features\feature_manager::VERSION_STATUS_DOWNGRADE,
        \format_toolkit\features\feature_manager::VERSION_STATUS_INCOMPATIBLE,
    ];

    foreach ($allsubs as $component => $sub) {
        $vinfo = \format_toolkit\features\feature_manager::get_version_info($component);
        if (in_array($vinfo->versionstatus, $blockedstatuses, true)) {
            continue;
        }

        $oldval = \format_toolkit\features\feature_manager::is_feature_enabled($component) ? 1 : 0;
        $newval = !empty($subplugins[$component]) ? 1 : 0;
        if ($oldval !== $newval) {
            $changed = true;
        }
        set_config("enable_subplugin_{$component}", $newval, 'format_toolkit');
        set_config("enable_feature_{$sub->name}", $newval, 'format_toolkit');
    }

    \format_toolkit\features\feature_manager::sync_all_features_schema(false);
    \format_toolkit\features\feature_manager::reset_cache();

    if ($changed) {
        redirect(
            $pageurl,
            get_string('changes_saved_success', 'format_toolkit'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    } else {
        redirect($pageurl);
    }
}

echo $OUTPUT->header();

$features = \format_toolkit\features\feature_manager::get_all_features_info();

echo html_writer::start_div('ftk');

$countbadge = !empty($features)
    ? html_writer::span((string)count($features), 'badge badge-pill badge-secondary')
    : '';
$header = html_writer::start_tag('header', ['data-region' => 'page-header']);
$header .= html_writer::start_div('ftk-header-row');
$header .= html_writer::start_div('ftk-header-main');
$header .= html_writer::span($OUTPUT->pix_icon('i/settings', ''), 'icon-box', ['aria-hidden' => 'true']);
$header .= html_writer::div(
    html_writer::div(
        html_writer::tag('h2', get_string('subplugins_overview', 'format_toolkit'), ['class' => 'h4 ftk-title'])
            . $countbadge,
        'ftk-title-row'
    ) . html_writer::tag('p', get_string('subplugins_overview_desc', 'format_toolkit'), ['class' => 'ftk-subtitle'])
);
$header .= html_writer::end_div();
$header .= html_writer::end_div();
$header .= html_writer::end_tag('header');
echo $header;

if (empty($features)) {
    $empty = html_writer::start_tag('section', ['class' => 'card']);
    $empty .= html_writer::start_div('ftk-empty-dashed', ['data-region' => 'empty']);
    $empty .= html_writer::span($OUTPUT->pix_icon('i/settings', ''), 'icon-box', ['aria-hidden' => 'true']);
    $empty .= html_writer::tag('p', get_string('subplugins_none_installed', 'format_toolkit'), ['class' => 'ftk-empty-title']);
    $empty .= html_writer::end_div();
    $empty .= html_writer::end_tag('section');
    echo $empty;
    echo html_writer::end_div();
    echo $OUTPUT->footer();
    exit;
}

$haspending = false;
$hasblocked = false;
$pendingstatuses = [
    \format_toolkit\features\feature_manager::VERSION_STATUS_NEW,
    \format_toolkit\features\feature_manager::VERSION_STATUS_UPGRADE,
];
$blockedstatuses = [
    \format_toolkit\features\feature_manager::VERSION_STATUS_DOWNGRADE,
    \format_toolkit\features\feature_manager::VERSION_STATUS_INCOMPATIBLE,
];
foreach ($features as $feature) {
    if (in_array($feature->versionstatus, $pendingstatuses, true)) {
        $haspending = true;
    } else if (in_array($feature->versionstatus, $blockedstatuses, true)) {
        $hasblocked = true;
    }
}

if ($hasblocked) {
    echo html_writer::div(
        html_writer::span($OUTPUT->pix_icon('i/risk_xss', ''), 'icon-box', ['aria-hidden' => 'true'])
            . html_writer::div(s(get_string('subplugins_blocked_notice', 'format_toolkit')), 'ftk-alert-body'),
        'alert alert-danger ftk-alert-rich mb-0',
        ['role' => 'alert']
    );
}

if ($haspending) {
    $upgradeform = html_writer::start_tag('form', [
        'method' => 'post',
        'action' => $pageurl->out(false),
        'class' => 'ftk-alert-actions',
    ]);
    $upgradeform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    $upgradeform .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'action', 'value' => 'upgrade_subplugins']);
    $upgradeform .= html_writer::tag('button', get_string('subplugins_apply_upgrades', 'format_toolkit'), [
        'type' => 'submit',
        'class' => 'btn btn-sm btn-warning',
    ]);
    $upgradeform .= html_writer::end_tag('form');

    echo html_writer::div(
        html_writer::span($OUTPUT->pix_icon('i/warning', ''), 'icon-box', ['aria-hidden' => 'true'])
            . html_writer::div(s(get_string('subplugins_pending_changes_notice', 'format_toolkit')), 'ftk-alert-body')
            . $upgradeform,
        'alert alert-warning ftk-alert-rich mb-0',
        ['role' => 'alert']
    );
}

$table = new html_table();
$table->head = [
    get_string('subplugin_type', 'format_toolkit'),
    get_string('subplugin_name', 'format_toolkit'),
    get_string('subplugin_component', 'format_toolkit'),
    get_string('subplugin_version', 'format_toolkit'),
    get_string('subplugin_description', 'format_toolkit'),
    get_string('subplugin_status', 'format_toolkit'),
    get_string('subplugin_enable', 'format_toolkit'),
];
$table->align = ['left', 'left', 'left', 'center', 'left', 'center', 'center'];
$table->attributes['class'] = 'table table-hover mb-0 subplugins-overview-table';
$table->data = [];

foreach ($features as $feature) {
    $vstatus = $feature->versionstatus;
    $isblocked = in_array($vstatus, [
        \format_toolkit\features\feature_manager::VERSION_STATUS_DOWNGRADE,
        \format_toolkit\features\feature_manager::VERSION_STATUS_INCOMPATIBLE,
    ], true);
    $isactive = $feature->enabled && !$isblocked;
    $rowclass = ($isactive && $vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_UPTODATE) ? '' : 'dimmed_text';

    if ($feature->type === 'layout' && !empty($feature->iscourseview)) {
        $typedisplay = get_string('subplugintype_layout_view', 'format_toolkit');
        $typetd = html_writer::span($typedisplay, 'badge badge-pill badge-info');
    } else if ($feature->type === 'layout') {
        $typedisplay = get_string('subplugintype_layout_extension', 'format_toolkit');
        $typetd = html_writer::span($typedisplay, 'badge badge-pill badge-primary');
    } else {
        $typekey = "subplugintype_{$feature->type}";
        $typedisplay = get_string_manager()->string_exists($typekey, 'format_toolkit')
            ? get_string($typekey, 'format_toolkit')
            : ucfirst($feature->type);
        $typetd = html_writer::span($typedisplay, 'badge badge-pill badge-primary');
    }

    $nametd = html_writer::tag('strong', s($feature->displayname));

    $componenttd = html_writer::tag('code', s($feature->component), ['class' => 'ftk-code']);

    $versiontd = html_writer::span($feature->version, 'text-monospace');
    if ($vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_NEW) {
        $versiontd .= html_writer::empty_tag('br')
            . html_writer::span(get_string('subplugin_status_new', 'format_toolkit'), 'badge badge-pill badge-info mt-1');
    } else if ($vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_UPGRADE) {
        $versiontd = html_writer::span("{$feature->installedversion} &rarr; {$feature->version}", 'text-monospace')
            . html_writer::empty_tag('br')
            . html_writer::span(get_string('subplugin_status_upgrade', 'format_toolkit'), 'badge badge-pill badge-info mt-1');
    } else if ($vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_DOWNGRADE) {
        $detail = get_string('subplugin_version_downgrade_detail', 'format_toolkit', (object)[
            'installed' => $feature->installedversion,
            'disk' => $feature->version,
        ]);
        $versiontd = html_writer::span($detail, 'text-monospace text-danger')
            . html_writer::empty_tag('br')
            . html_writer::span(
                get_string('subplugin_status_downgrade', 'format_toolkit'),
                'badge badge-pill badge-danger mt-1'
            );
    } else if ($vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_INCOMPATIBLE) {
        $versiontd .= html_writer::empty_tag('br')
            . html_writer::span(
                get_string('subplugin_status_incompatible', 'format_toolkit'),
                'badge badge-pill badge-danger mt-1'
            );
        if (!empty($feature->versionerror)) {
            $versiontd .= html_writer::div(s($feature->versionerror), 'small text-danger mt-1');
        }
    }

    $desctd = html_writer::span(s($feature->description), 'text-muted small');

    if ($vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_DOWNGRADE) {
        $badgetd = html_writer::span(get_string('subplugin_status_downgrade', 'format_toolkit'), 'badge badge-pill badge-danger');
    } else if ($vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_INCOMPATIBLE) {
        $badgetd = html_writer::span(
            get_string('subplugin_status_incompatible', 'format_toolkit'),
            'badge badge-pill badge-danger'
        );
    } else if ($vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_NEW) {
        $badgetd = html_writer::span(get_string('subplugin_status_new', 'format_toolkit'), 'badge badge-pill badge-info');
    } else if ($vstatus === \format_toolkit\features\feature_manager::VERSION_STATUS_UPGRADE) {
        $badgetd = html_writer::span(get_string('subplugin_status_upgrade', 'format_toolkit'), 'badge badge-pill badge-info');
    } else if ($isactive) {
        $badgetd = html_writer::span(get_string('subplugin_enabled', 'format_toolkit'), 'badge badge-pill badge-success');
    } else {
        $badgetd = html_writer::span(get_string('subplugin_disabled', 'format_toolkit'), 'badge badge-pill badge-secondary');
    }

    $checkboxid = "subplugin_enable_{$feature->component}";
    $checkboxattrs = [
        'type' => 'checkbox',
        'name' => "subplugins[{$feature->component}]",
        'value' => '1',
        'id' => $checkboxid,
        'class' => 'custom-control-input',
    ];
    if ($isactive) {
        $checkboxattrs['checked'] = 'checked';
    }
    if ($isblocked) {
        $checkboxattrs['disabled'] = 'disabled';
    }

    $switchlabel = html_writer::span(s($feature->displayname), 'sr-only');
    $checkboxhtml = html_writer::start_div('custom-control custom-switch d-inline-block')
        . html_writer::empty_tag('input', $checkboxattrs)
        . html_writer::tag('label', $switchlabel, ['class' => 'custom-control-label', 'for' => $checkboxid])
        . html_writer::end_div();

    $row = new html_table_row([
        $typetd,
        $nametd,
        $componenttd,
        $versiontd,
        $desctd,
        $badgetd,
        $checkboxhtml,
    ]);
    if ($rowclass !== '') {
        $row->attributes['class'] = $rowclass;
    }
    $table->data[] = $row;
}

$formhtml = html_writer::start_tag('section', ['class' => 'card']);
$formhtml .= html_writer::start_tag('form', ['method' => 'post', 'action' => $pageurl->out(false)]);
$formhtml .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
$formhtml .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'subplugins[__sent]', 'value' => '1']);
$formhtml .= html_writer::div(html_writer::table($table), 'table-responsive');

$savebutton = html_writer::tag('button', get_string('savechanges', 'admin'), [
    'type' => 'submit',
    'class' => 'btn btn-primary',
]);
$formhtml .= html_writer::tag('footer', $savebutton, ['class' => 'card-footer ftk-actions']);
$formhtml .= html_writer::end_tag('form');
$formhtml .= html_writer::end_tag('section');

echo $formhtml;
echo html_writer::end_div();
echo $OUTPUT->footer();
