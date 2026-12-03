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
 * Legacy file to aviod exceptions when formats require it.
 *
 * @deprecated since Moodle 4.0 MDL-72656
 * @package    format_toolkit
 * @copyright  2021 Ferran Recio <ferran@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/constants.php');
require_once($CFG->dirroot . '/mod/url/locallib.php');

global $PAGE, $COURSE, $USER, $DB;

$courseformat = course_get_format($COURSE);

$modinfo = format_toolkit_get_module_info($COURSE);

$activeview = $courseformat->get_active_view();
if ($activeview === \format_toolkit\constants::VIEW_SECTION_NAVIGATION) {
    $jscode = "document.addEventListener('DOMContentLoaded', function () {
            var nav = document.querySelector('.secondary-navigation');
            if (nav) {
                nav.remove();
            }
        });";
    $PAGE->requires->js_init_code($jscode);
}

if (
    format_toolkit_is_allow_section_navigation_view()
    && !has_capability('moodle/course:manageactivities', $PAGE->context)
) {
    if (!empty($PAGE->cm->instance) && $PAGE->cm->modname === 'url') {
        $urlrecord = $DB->get_record('url', ['id' => $PAGE->cm->instance], '*', IGNORE_MISSING);

        if ($urlrecord) {
            $fullurl = str_replace('&amp;', '&', url_get_full_url($urlrecord, $PAGE->cm, $COURSE));
            redirect($fullurl);
        }
    }
}

/**
 * Legacy renderer class for format_toolkit.
 *
 * @deprecated since Moodle 4.0 MDL-72656
 * @package    format_toolkit
 * @copyright  2021 Ferran Recio <ferran@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class format_toolkit_renderer extends \format_toolkit\output\renderer {
}
