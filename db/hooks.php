<?php
defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook'     => \core\hook\output\before_http_headers::class,
        'callback' => [\format_vle\hook\output\before_http_headers::class, 'redirect_to_section'],
        'priority' => 1000,
    ],
];
