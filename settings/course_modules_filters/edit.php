<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$id = optional_param('id', 0, PARAM_INT);
admin_externalpage_setup('format_vle_content_rules');

$editurl = new moodle_url('/course/format/vle/settings/course_modules_filters/edit.php', ['id' => $id]);
$PAGE->set_url($editurl);

$rulesurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php');
$mform = new \format_vle\form\filter_form();

if ($mform->is_cancelled()) {
    redirect($rulesurl);
}

if ($id) {
    $rule = $DB->get_record('format_vle_content_rules', ['id' => $id], '*', MUST_EXIST);

    if (!empty($rule->display_options)) {
        $d_options = @json_decode($rule->display_options, true);
        if (is_array($d_options)) {
            foreach ($d_options as $key => $value) {
                $rule->{$key} = $value;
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

    foreach (\format_vle\course_filters\base_filter::get_all_types() as $class) {
        if ($class::get_type() === $data->match_type) {
            $class::prepare_data_for_db($data);
            break;
        }
    }

    if (!empty($data->id)) {
        $DB->update_record('format_vle_content_rules', $data);
        $notification = get_string('course_modules_filters:filtersaved', 'format_vle');
    } else {
        $data->timecreated = $currenttime;
        $DB->insert_record('format_vle_content_rules', $data);
        $notification = get_string('course_modules_filters:filteradded', 'format_vle');
    }
    redirect($rulesurl, $notification, null, \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo $OUTPUT->heading($pagetitle);
$mform->display();
echo $OUTPUT->footer();
