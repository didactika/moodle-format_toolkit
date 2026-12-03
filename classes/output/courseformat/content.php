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
 * Contains the default content output class.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat;

use core_courseformat\output\local\content as content_base;
use format_toolkit\features\feature_manager;
use format_toolkit\features\view_manager;
use format_toolkit\output\courseformat\format_toolkit_named_templatable;
use renderer_base;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/format_toolkit_named_templatable.php');

/**
 * Base class to render a course content.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class content extends content_base {
    use format_toolkit_named_templatable;

    /**
     * @var bool Topic format has also add section after each topic.
     */
    protected $hasaddsection = true;

    /**
     * Export this data so it can be used as the context for a mustache template (core/inplace_editable).
     *
     * @param renderer_base $output typically, the renderer that's calling this function
     * @return stdClass data context for a mustache template
     */
    public function export_for_template(renderer_base $output) {
        global $PAGE, $COURSE;

        $allowedsectionids = [];

        if ($PAGE->user_is_editing()) {
            $modinfo = get_fast_modinfo($COURSE);

            if (!function_exists('format_toolkit_has_custom_permission')) {
                global $CFG;
                require_once($CFG->dirroot . '/course/format/toolkit/lib.php');
            }

            foreach ($modinfo->get_section_info_all() as $section) {
                if (\format_toolkit_has_custom_permission($section) || is_siteadmin()) {
                    $allowedsectionids[] = (int)$section->id;
                }
            }
        }
        $PAGE->requires->js_call_amd('format_toolkit/mutations', 'init', [$allowedsectionids]);

        $PAGE->requires->js_call_amd('format_toolkit/section', 'init');
        $data = parent::export_for_template($output);

        $format = course_get_format($COURSE);

        $activeview = view_manager::get_active_view_instance($format);
        if ($activeview !== null) {
            $activeview->export_content_data($data, $output, $format);
        }

        feature_manager::extend_content_data($data);

        return $data;
    }
}
