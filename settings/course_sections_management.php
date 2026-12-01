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
 * Course sections management entry point for format_vle.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/format/vle/lib.php');

$title = get_string('settingpage:course_sections_management', 'format_vle');

if (!\format_vle\features\feature_manager::handle_feature_status('tool_sectionroles', $title, 'tool_sectionroles_management')) {
    exit;
}

$plugin = \format_vle\features\feature_manager::get_feature_info('tool_sectionroles');
if ($plugin && file_exists("{$plugin->dir}/settings/course_sections_management.php")) {
    require("{$plugin->dir}/settings/course_sections_management.php");
    exit;
}

admin_externalpage_setup('tool_sectionroles_management');
echo $OUTPUT->header();
echo $OUTPUT->heading($title);
echo $OUTPUT->notification(get_string('feature_not_installed', 'format_vle', $title), \core\output\notification::NOTIFY_WARNING);
echo $OUTPUT->footer();
