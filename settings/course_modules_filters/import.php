<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('format_vle_filters');

$manageurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php');
$PAGE->set_url(new moodle_url('/course/format/vle/settings/course_modules_filters/import.php'));

$form = new \format_vle\form\import_filters_form();

if ($form->is_cancelled()) {
    redirect($manageurl);
} else if ($data = $form->get_data()) {
    require_sesskey();

    $content = $form->get_file_content('importfile');

    $importer = new \format_vle\course_filters\import_manager();
    $results = $importer->import_from_yaml($content, $data->conflictaction);

    if (!empty($results['errors'])) {
        foreach ($results['errors'] as $err) {
            \core\notification::error($err);
        }
    } else {
        $msg = get_string('course_modules_filters:import_success', 'format_vle', [
            'imported' => $results['imported'],
            'skipped'  => $results['skipped']
        ]);

        \format_vle\course_filters\manager::purge_caches();

        redirect($manageurl, $msg, null, \core\output\notification::NOTIFY_SUCCESS);
    }
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('course_modules_filters:import_filters', 'format_vle'));

$form->display();

echo $OUTPUT->footer();
