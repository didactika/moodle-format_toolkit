<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'format/toolkit:bulkedit' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_PREVENT,
            'teacher' => CAP_PREVENT,
        ],
    ],
    'format/toolkit:allow_standard_view' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_ALLOW,
            'teacher' => CAP_ALLOW,
            'student' => CAP_PROHIBIT,
        ],
    ],
    'format/toolkit:allow_group_name_view' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_PREVENT,
            'teacher' => CAP_PREVENT,
            'student' => CAP_PROHIBIT,
        ],
    ],
    'format/toolkit:allow_section_navigation_view' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'manager' => CAP_PREVENT,
            'editingteacher' => CAP_PREVENT,
            'teacher' => CAP_PREVENT,
            'student' => CAP_ALLOW,
        ],
    ],
];

if (!class_exists('\format_toolkit\features\capability_manager')) {
    require_once(__DIR__ . '/../classes/features/capability_manager.php');
}

$capabilities = \format_toolkit\features\capability_manager::merge_feature_capabilities($capabilities);
