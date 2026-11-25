<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'format_vle_update_section_role' => [
        'classname'   => 'vlefeature_sectionroles\external\section_role',
        'methodname'  => 'update',
        'description' => 'Update role permissions in a section (legacy alias)',
        'type'        => 'write',
        'ajax'        => true,
    ],
    'format_vle_get_course_sections' => [
        'classname'   => 'vlefeature_sectionroles\external\get_course_sections',
        'methodname'  => 'get',
        'description' => 'It obtains the course sections with their editor numbers (legacy alias)',
        'type'        => 'read',
        'ajax'        => true,
    ],
    'format_vle_get_courses' => [
        'classname'   => 'vlefeature_sectionroles\external\get_courses',
        'methodname'  => 'get',
        'description' => 'It obtains the courses (legacy alias)',
        'type'        => 'read',
        'ajax'        => true,
    ],
];
