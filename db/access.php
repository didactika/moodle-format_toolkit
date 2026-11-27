<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'format/vle:bulkedit' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_PREVENT,
            'teacher' => CAP_PREVENT,
        ],
    ],
    'format/vle:allow_standard_view' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_ALLOW,
            'teacher' => CAP_ALLOW,
            'student' => CAP_PROHIBIT,
        ],
    ],
    'format/vle:allow_group_name_view' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'editingteacher' => CAP_PREVENT,
            'teacher' => CAP_PREVENT,
            'student' => CAP_PROHIBIT,
        ],
    ],
    'format/vle:allow_section_navigation_view' => [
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

$featuresdir = __DIR__ . '/../feature';
if (is_dir($featuresdir)) {
    $loadsubcaps = function(string $file): array {
        $capabilities = [];
        include($file);
        return is_array($capabilities) ? $capabilities : [];
    };

    foreach (scandir($featuresdir) as $feature) {
        if ($feature[0] === '.' || !is_dir("$featuresdir/$feature")) {
            continue;
        }
        $accessfile = "$featuresdir/$feature/db/access.php";
        if (file_exists($accessfile)) {
            $subcaps = $loadsubcaps($accessfile);
            if (!empty($subcaps)) {
                $capabilities = array_merge($capabilities, $subcaps);
            }
        }
    }
}
