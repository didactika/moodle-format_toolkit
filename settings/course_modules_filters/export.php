<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

require_login();
admin_externalpage_setup('format_vle_filters');
require_sesskey();

use format_vle\course_filters\export_manager;

$id = optional_param('id', 0, PARAM_INT);
$ids = optional_param_array('ids', [], PARAM_INT);
$all = optional_param('all', 0, PARAM_BOOL);

$exportids = [];
if ($id) {
    $exportids = [$id];
} else if (!empty($ids)) {
    $exportids = $ids;
}

$exporter = new export_manager();

if ($id && empty($ids)) {
    $fileinfo = $exporter->export_single_filter($id);
} else {
    $fileinfo = $exporter->export_bulk_filters($exportids);
}

if (empty($fileinfo)) {
    throw new \moodle_exception('course_modules_filters:no_data_to_export', 'format_vle');
}

send_temp_file($fileinfo['path'], $fileinfo['name']);
