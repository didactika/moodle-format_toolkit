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

use vlefeature_sectionroles\external\section_role as section_role_ws;

admin_externalpage_setup('vlefeature_sectionroles_massive');
$PAGE->set_pagetype('admin-setting-vlefeature_sectionroles_massive');

global $DB, $PAGE, $OUTPUT;

$sql = "
    SELECT DISTINCT cc.id, cc.name
      FROM {course_categories} cc
      JOIN {course} c ON c.category = cc.id
     WHERE c.format = :format
       AND c.id <> :siteid
  ORDER BY cc.name ASC
";
$records = $DB->get_records_sql($sql, [
    'format' => 'vle',
    'siteid' => SITEID
]);
$allcategories = [];
foreach ($records as $record) {
    $allcategories[$record->id] = $record->name;
}
unset($allcategories[SITEID]);

$allcourses = $DB->get_records_menu('course', ['format' => 'vle'], 'fullname ASC', 'id, fullname');
unset($allcourses[SITEID]);

$mform = new \vlefeature_sectionroles\form\section_permissions_form(
    null,
    [
        'allcourses' => $allcourses,
        'allcategories' => $allcategories
    ]
);

if ($data = $mform->get_data()) {

    if (!empty($data->all_categories)) {
        $categoryids = $DB->get_fieldset_sql("
            SELECT DISTINCT cc.id
              FROM {course_categories} cc
              JOIN {course} c ON c.category = cc.id
             WHERE c.format = :format
               AND c.id <> :siteid
        ", ['format' => 'vle', 'siteid' => SITEID]);
    } else {
        $categoryids = $data->selected_categories;
    }

    if (!empty($data->all_courses)) {
        if (!empty($categoryids)) {
            list($insql, $params) = $DB->get_in_or_equal($categoryids, SQL_PARAMS_NAMED);
            $params['format'] = 'vle';
            $params['siteid'] = SITEID;

            $courses = $DB->get_fieldset_select(
                'course',
                'id',
                "category $insql AND format = :format AND id <> :siteid",
                $params
            );
        } else {
            $courses = [];
        }
    } else {
        $courses = $data->selected_courses;
    }

    $raw_section_names = explode(',', $data->section_names);
    $section_names = array_map(function($name) {
        return clean_param(trim($name), PARAM_TEXT);
    }, $raw_section_names);

    $action = $data->permission_action ? 'add' : 'remove';
    $roles = $data->roles;

    $sectionids = [];
    if (!empty($courses) && !empty($section_names)) {
        list($course_insql, $course_params) = $DB->get_in_or_equal($courses, SQL_PARAMS_NAMED, 'c');
        list($name_insql, $name_params) = $DB->get_in_or_equal($section_names, SQL_PARAMS_NAMED, 'n');

        $params = array_merge($course_params, $name_params);

        $sql = "
            SELECT cs.id
              FROM {course_sections} cs
             WHERE cs.course $course_insql
               AND cs.name $name_insql
        ";

        $sectionids = $DB->get_fieldset_sql($sql, $params);
    }

    if (!empty($sectionids) && !empty($roles)) {
        section_role_ws::update($sectionids, $roles, $action);
        \core\notification::success(get_string('changessaved'));
    } else {
        \core\notification::warning(get_string('nomatchingrecords', 'core'));
    }
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('massive_section_permissions:title', 'format_vle'));

if (!\format_vle\feature_manager::is_feature_enabled('sectionroles')) {
    echo $OUTPUT->notification(get_string('sectionroles:disabled_warning', 'format_vle'), \core\output\notification::NOTIFY_WARNING);
}

$mform->display();

echo $OUTPUT->footer();
