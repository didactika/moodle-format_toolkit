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

/**
 * Management and overview of features registered with format_toolkit.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use format_toolkit\features\feature_manager;

admin_externalpage_setup('format_toolkit_features');
$PAGE->set_pagetype('admin-setting-format_toolkit_features');

$pageurl = new moodle_url('/course/format/toolkit/settings/features_management.php');

$data = data_submitted();
if ($data && confirm_sesskey()) {
    $registered = feature_manager::get_registered_features();
    $submitted = optional_param_array('features', [], PARAM_INT);
    $changed = false;

    foreach ($registered as $component => $feature) {
        $oldval = feature_manager::is_feature_enabled($component) ? 1 : 0;
        $newval = !empty($submitted[$component]) ? 1 : 0;
        if ($oldval !== $newval) {
            $changed = true;
        }
        feature_manager::set_feature_enabled($component, (bool)$newval);
    }

    if ($changed) {
        redirect(
            $pageurl,
            get_string('changes_saved_success', 'format_toolkit'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }
    redirect($pageurl);
}

$features = feature_manager::get_all_features_info();
$featureitems = [];
$stringmanager = get_string_manager();

foreach ($features as $feature) {
    if ($feature->type === 'layout' && !empty($feature->iscourseview)) {
        $typedisplay = get_string('featuretype_layout_view', 'format_toolkit');
        $typebadgeclass = 'badge-info';
    } else if ($feature->type === 'layout') {
        $typedisplay = get_string('featuretype_layout_extension', 'format_toolkit');
        $typebadgeclass = 'badge-primary';
    } else {
        $typekey = "featuretype_{$feature->type}";
        $typedisplay = $stringmanager->string_exists($typekey, 'format_toolkit')
            ? get_string($typekey, 'format_toolkit')
            : ucfirst($feature->type);
        $typebadgeclass = 'badge-primary';
    }

    $featureitems[] = [
        'component' => $feature->component,
        'displayname' => $feature->displayname,
        'version' => $feature->version,
        'description' => $feature->description,
        'type' => $feature->type,
        'typedisplay' => $typedisplay,
        'typebadgeclass' => $typebadgeclass,
        'enabled' => !empty($feature->enabled),
    ];
}

$context = [
    'actionurl' => $pageurl->out(false),
    'sesskey' => sesskey(),
    'hasfeatures' => !empty($featureitems),
    'featurecount' => count($featureitems),
    'features' => $featureitems,
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('format_toolkit/settings/features_management', $context);
echo $OUTPUT->footer();
