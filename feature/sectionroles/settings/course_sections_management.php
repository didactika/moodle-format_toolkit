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

require_once(__DIR__ . '/../../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/format/vle/lib.php');

global $DB, $PAGE, $OUTPUT;
admin_externalpage_setup('vlefeature_sectionroles_management');
$PAGE->set_pagetype('admin-setting-vlefeature_sectionroles_management');

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('course_sections_management:title', 'format_vle'));

if (!\format_vle\feature_manager::is_feature_enabled('sectionroles')) {
    echo $OUTPUT->notification(get_string('sectionroles:disabled_warning', 'format_vle'), \core\output\notification::NOTIFY_WARNING);
}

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
        '/course/format/vle/feature/sectionroles/settings/section_management_roles_selection.php'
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
