<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'format_vle_update_section_role' => [
        'classname'   => 'format_vle\external\section_role',
        'methodname'  => 'update',
        'description' => 'Update role permissions in a section',
        'type'        => 'write',
        'ajax'        => true,
    ],
    'format_vle_get_course_sections' => [
        'classname'   => 'format_vle\external\get_course_sections',
        'methodname'  => 'get',
        'description' => 'It obtains the course sections with their editor numbers',
        'type'        => 'read',
        'ajax'        => true,
    ],
    'format_vle_get_courses' => [
        'classname'   => 'format_vle\external\get_courses',
        'methodname'  => 'get',
        'description' => 'It obtains the courses',
        'type'        => 'read',
        'ajax'        => true,
    ],
];
