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
];