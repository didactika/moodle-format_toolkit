<?php
defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook'     => \core\hook\output\before_http_headers::class,
        'callback' => [\format_toolkit\hook\output\before_http_headers::class, 'redirect_to_course'],
        'priority' => 1000,
    ],
    [
        'hook'     => \core\hook\output\before_http_headers::class,
        'callback' => [\format_toolkit\hook\output\before_http_headers::class, 'redirect_to_section'],
        'priority' => 1000,
    ],
    [
        'hook'     => \core\hook\output\before_http_headers::class,
        'callback' => [\format_toolkit\hook\output\before_http_headers::class, 'add_view_body_class'],
        'priority' => 1000,
    ],
    [
        'hook'     => \core\hook\output\before_http_headers::class,
        'callback' => [\format_toolkit\hook\output\before_http_headers::class, 'execute_subplugins'],
        'priority' => 900,
    ],
];
