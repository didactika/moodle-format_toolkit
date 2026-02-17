<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
global $DB, $PAGE, $OUTPUT;
admin_externalpage_setup('format_vle_course_sections_management');

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('course_sections_management:title', 'format_vle'));

$sql = "
    SELECT c.id, c.fullname, COUNT(cs.id) AS numsections
      FROM {course} c
 LEFT JOIN {course_sections} cs ON cs.course = c.id
     WHERE c.format = :format
  GROUP BY c.id, c.fullname
  ORDER BY c.fullname
";

$courses = $DB->get_records_sql($sql, ['format' => 'vle']);


$data = [
    'courses' => array_values(array_map(function($c) {
        return [
            'id' => $c->id,
            'name' => format_string($c->fullname),
            'numsections' => $c->numsections
        ];
    }, $courses)),
    'rolesurl' => (new moodle_url(
        '/course/format/vle/settings/course_sections_management/section_management_roles_selection.php'
        ))->out(false),
];

$PAGE->requires->js_call_amd(
    'format_vle/settings/course_sections_management',
    'init'
);

echo $OUTPUT->render_from_template(
    'format_vle/settings/course_sections_management/main',
    $data
);

echo $OUTPUT->footer();
