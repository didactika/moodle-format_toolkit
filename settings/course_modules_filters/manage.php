<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('format_vle_content_rules');

$action = optional_param('action', '', PARAM_ALPHANUMEXT);
$id = optional_param('id', 0, PARAM_INT);
$manageurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php');

use format_vle\course_filters\manager;

if ($id && $action) {
    require_sesskey();

    if ($action === 'delete') {
        manager::delete_filter($id);
        redirect($manageurl, get_string('course_modules_filters:filterdeleted', 'format_vle'), null, \core\output\notification::NOTIFY_SUCCESS);

    } elseif ($action === 'toggle') {
        manager::toggle_filter_status($id);
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);

    } elseif ($action === 'moveup' || $action === 'movedown') {
        manager::move_filter_priority($id, $action);
        redirect($manageurl);
    }
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('course_modules_filters:course_filters', 'format_vle'));

if (!get_config('format_vle', 'enable_content_rules')) {
    echo $OUTPUT->notification(get_string('course_modules_filters:filter_disabled_warning', 'format_vle'), \core\output\notification::NOTIFY_WARNING);
}

echo html_writer::tag('p', get_string('course_modules_filters:filter_management_desc', 'format_vle'), ['class' => 'text-muted mb-4']);

$filters = manager::get_all_filters();

if (empty($filters)) {
    echo $OUTPUT->notification(get_string('course_modules_filters:norules', 'format_vle'), 'info', false);
} else {
    $table = new html_table();
    $table->attributes['class'] = 'admintable generaltable';
    $table->head = [
        get_string('course_modules_filters:filter_name', 'format_vle'),
        get_string('course_modules_filters:filter_match_type', 'format_vle'),
        get_string('course_modules_filters:filter_match_pattern', 'format_vle'),
        get_string('course_modules_filters:filter_replace_type', 'format_vle'),
        get_string('actions')
    ];

    $count = count($filters);
    $filterlist = array_values($filters);

    foreach ($filterlist as $index => $filter) {
        $is_enabled = !empty($filter->status);
        $toggleicon = $OUTPUT->pix_icon($is_enabled ? 't/hide' : 't/show', get_string($is_enabled ? 'disable' : 'enable', 'core'));

        $matchtypevisual = $filter->match_type;
        foreach (\format_vle\course_filters\base_filter::get_all_types() as $class) {
            if ($class::get_type() === $filter->match_type) {
                $matchtypevisual = $class::get_label();
                break;
            }
        }

        $baseurlparams = ['id' => $filter->id, 'sesskey' => sesskey()];
        $toggleurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php', array_merge(['action' => 'toggle'], $baseurlparams));
        $editurl = new moodle_url('/course/format/vle/settings/course_modules_filters/edit.php', ['id' => $filter->id]);
        $deleteurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php', array_merge(['action' => 'delete'], $baseurlparams));
        $moveupurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php', array_merge(['action' => 'moveup'], $baseurlparams));
        $movedownurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php', array_merge(['action' => 'movedown'], $baseurlparams));

        $actions = [];

        $actions[] = ($index > 0) ? html_writer::link($moveupurl, $OUTPUT->pix_icon('t/up', get_string('moveup')), ['class' => 'mr-2']) : html_writer::span($OUTPUT->spacer(), 'mr-2');
        $actions[] = ($index < $count - 1) ? html_writer::link($movedownurl, $OUTPUT->pix_icon('t/down', get_string('movedown')), ['class' => 'mr-2']) : html_writer::span($OUTPUT->spacer(), 'mr-2');

        $actions[] = html_writer::link($toggleurl, $toggleicon, ['class' => 'mr-2']);
        $actions[] = html_writer::link($editurl, $OUTPUT->pix_icon('t/edit', get_string('edit')), ['class' => 'mr-2']);
        $actions[] = html_writer::link($deleteurl, $OUTPUT->pix_icon('t/delete', get_string('delete')), ['data-confirm' => get_string('deletecheck', 'moodle')]);

        $row = new html_table_row([
            format_string($filter->name),
            $matchtypevisual,
            html_writer::tag('code', s($filter->match_pattern)),
            $filter->replace_type,
            implode('', $actions)
        ]);

        if (!$is_enabled) {
            $row->attributes['class'] = 'dimmed_text';
        }

        $table->data[] = $row;
    }
    echo html_writer::table($table);
}

$addurl = new moodle_url('/course/format/vle/settings/course_modules_filters/edit.php');
echo html_writer::div(
    html_writer::link($addurl, get_string('course_modules_filters:addnewfilter', 'format_vle'), ['class' => 'btn btn-primary']),
    'mb-4 mt-3'
);

echo $OUTPUT->footer();
