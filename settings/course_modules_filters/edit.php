<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$id = optional_param('id', 0, PARAM_INT);
admin_externalpage_setup('format_vle_filters');

$editurl = new moodle_url('/course/format/vle/settings/course_modules_filters/edit.php', ['id' => $id]);
$PAGE->set_url($editurl);

$rulesurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php');
$mform = new \format_vle\form\filter_form();

if ($mform->is_cancelled()) {
    redirect($rulesurl);
}

if ($id) {
    $rule = $DB->get_record('format_vle_filters', ['id' => $id], '*', MUST_EXIST);

    $rule->target_modules = json_decode($rule->target_modules, true) ?: [];
    $rule->target_fields = json_decode($rule->target_fields, true) ?: [];

    if (!empty($rule->display_options)) {
        $d_options = @json_decode($rule->display_options, true) ?: [];
        foreach ($d_options as $modname => $options) {
            if (is_array($options)) {
                foreach ($options as $key => $value) {
                    $formkey = $modname . '_' . $key;
                    $rule->{$formkey} = $value;
                }
            }
        }
    }

    $mform->set_data($rule);
    $pagetitle = get_string('course_modules_filters:editfilter', 'format_vle');
} else {
    $pagetitle = get_string('course_modules_filters:addnewfilter', 'format_vle');
}

if ($data = $mform->get_data()) {
    $currenttime = time();
    $data->timemodified = $currenttime;

    if (!empty($data->id)) {
        $DB->update_record('format_vle_filters', $data);
        $notification = get_string('course_modules_filters:filtersaved', 'format_vle');
    } else {
        $data->timecreated = $currenttime;
        $data->sortorder = $DB->count_records('format_vle_filters');
        $DB->insert_record('format_vle_filters', $data);
        $notification = get_string('course_modules_filters:filteradded', 'format_vle');
    }

    \format_vle\course_filters\manager::purge_caches();

    redirect($rulesurl, $notification, null, \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo $OUTPUT->heading($pagetitle);
$mform->display();
echo $OUTPUT->footer();
