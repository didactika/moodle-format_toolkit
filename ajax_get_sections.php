<?php
define('AJAX_SCRIPT', true);
require_once(__DIR__ . '/../../../config.php');
global $PAGE, $DB;
$courseid = required_param('courseid', PARAM_INT);

require_login();
$context = context_course::instance($courseid);
$PAGE->set_context($context);

$sql = "
    SELECT
        cs.id,
        cs.section,
        cs.name,
        cs.visible,
        COUNT(DISTINCT vr.roleid) AS editors
    FROM {course_sections} cs
    LEFT JOIN {format_vle_section_roles} vr
           ON vr.sectionid = cs.id
    WHERE cs.course = :courseid
    GROUP BY cs.id, cs.section, cs.name, cs.visible
    ORDER BY cs.section ASC
";

$sections = $DB->get_records_sql($sql, ['courseid' => $courseid]);


$result = [];

foreach ($sections as $section) {
    if (!empty($section->name)) {
        $name = format_string($section->name);
    } else {
        $name = get_string('section') . ' ' . $section->section;
    }

    $result[] = [
        'id'      => $section->id,
        'name'    => $name,
        'hidden'  => !$section->visible,
        'editors' => (int)$section->editors
    ];
}

echo json_encode($result);
die;
