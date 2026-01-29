<?php
require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once(__DIR__ . '/classes/form/section_permissions_form.php');

admin_externalpage_setup('format_vle_massive_section_permissions');

global $DB;
$allcourses = $DB->get_records_menu('course', ['format' => 'vle'], 'fullname ASC', 'id, fullname');
unset($allcourses[SITEID]);

$selected = [];

$mform = new \format_vle\form\section_permissions_form(null, ['allcourses' => $allcourses]);

if ($data = $mform->get_data()) {
    if (!empty($data->all_courses)) {
        set_config('massive_mode', 'all', 'format_vle');
    } else {
        $ids = !empty($data->selected_courses) ? implode(',', $data->selected_courses) : '';
        set_config('massive_mode', 'specific', 'format_vle');
        set_config('massive_course_ids', $ids, 'format_vle');
    }
    redirect($PAGE->url, "Guardado correctamente");
}

echo $OUTPUT->header();
echo $OUTPUT->heading("Permisos Masivos por Curso");
$mform->display();
echo $OUTPUT->footer();