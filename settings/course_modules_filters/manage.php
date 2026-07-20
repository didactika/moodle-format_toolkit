<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('format_vle_content_rules');

$action = optional_param('action', '', PARAM_ALPHANUMEXT);
$id = optional_param('id', 0, PARAM_INT);
$manageurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php');

if ($id && $action) {
    require_sesskey();
    if ($action === 'delete') {
        $DB->delete_records('format_vle_content_rules', ['id' => $id]);
        redirect($manageurl, get_string('course_modules_filters:ruledeleted', 'format_vle'), null, \core\output\notification::NOTIFY_SUCCESS);
    } elseif ($action === 'toggle') {
        $rule = $DB->get_record('format_vle_content_rules', ['id' => $id], '*', MUST_EXIST);
        $rule->status = $rule->status ? 0 : 1;
        $rule->timemodified = time();
        $DB->update_record('format_vle_content_rules', $rule);
        redirect($manageurl, get_string('changessaved'), null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('course_modules_filters:course_filters', 'format_vle'));

if (!get_config('format_vle', 'enable_content_rules')) {
    echo $OUTPUT->notification(get_string('course_modules_filters:filter_disabled_warning', 'format_vle'), \core\output\notification::NOTIFY_WARNING);
}

echo html_writer::tag('p', get_string('course_modules_filters:filter_management_desc', 'format_vle'), ['class' => 'text-muted mb-4']);

$rules = $DB->get_records('format_vle_content_rules', null, 'timecreated DESC');

if (empty($rules)) {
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

    foreach ($rules as $rule) {
        if ($rule->status) {
            $toggleicon = $OUTPUT->pix_icon('t/hide', get_string('disable', 'core'));
            $toggletitle = get_string('disable', 'core');
        } else {
            $toggleicon = $OUTPUT->pix_icon('t/show', get_string('enable', 'core'));
            $toggletitle = get_string('enable', 'core');
        }

        $matchtypevisual = $rule->match_type;
        foreach (\format_vle\cm_filter\base_filter::get_all_types() as $class) {
            if ($class::get_type() === $rule->match_type) {
                $matchtypevisual = $class::get_label();
                break;
            }
        }

        $toggleurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php', ['action' => 'toggle', 'id' => $rule->id, 'sesskey' => sesskey()]);
        $editurl = new moodle_url('/course/format/vle/settings/course_modules_filters/edit.php', ['id' => $rule->id]);
        $deleteurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php', ['action' => 'delete', 'id' => $rule->id, 'sesskey' => sesskey()]);

        $actionlinks = html_writer::link($toggleurl, $toggleicon, ['class' => 'mr-2 pr-2', 'title' => $toggletitle]);
        $actionlinks .= html_writer::link($editurl, $OUTPUT->pix_icon('t/edit', get_string('edit')), ['class' => 'mr-2 pr-2', 'title' => get_string('edit')]);
        $actionlinks .= html_writer::link($deleteurl, $OUTPUT->pix_icon('t/delete', get_string('delete')), [
            'data-confirm' => get_string('deletecheck', 'moodle'),
            'title' => get_string('delete')
        ]);

        $row = new html_table_row([
            format_string($rule->name),
            $matchtypevisual,
            html_writer::tag('code', s($rule->match_pattern)),
            $rule->replace_type,
            $actionlinks
        ]);

        if (!$rule->status) {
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
