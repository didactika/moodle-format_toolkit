<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'format/vle:bulkedit' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_PROHIBIT,
            'teacher' => CAP_PROHIBIT,
        ],
    ],
];