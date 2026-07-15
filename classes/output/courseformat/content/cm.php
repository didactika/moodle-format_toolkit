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
 * Contains the default activity list from a section.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_vle\output\courseformat\content;
use renderer_base;
use core_courseformat\base as course_format;
use core_courseformat\output\local\content\cm as cm_base;
use stdClass;
use context_course;

/**
 * Base class to render a course module inside a course format.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cm extends cm_base {

    /** @var course_format the course format */
    protected $format;

    /**
     * Exports the data required for the activity container's Mustache template.
     *
     * @param \renderer_base $output The Moodle renderer.
     * @return \stdClass Object containing the data formatted for the template.
     */
    public function export_for_template(\renderer_base $output): \stdClass {
        global $DB;

        $data = parent::export_for_template($output);

        $course = $this->format->get_course();
        $coursecontext = context_course::instance($course->id);
        $sectioninfo = $this->mod->get_section_info();

        $editcaps = [];
        if (has_capability('moodle/course:activityvisibility', $coursecontext)) {
            $editcaps = ['moodle/course:activityvisibility'];
        }

        if ((is_siteadmin() || (format_vle_has_custom_permission($sectioninfo))) && $this->format->show_editor($editcaps)) {
            $data->editing = true;
        } else {
            $data->editing = false;
        }

        $data->vle_replacement = null;

        if (get_config('format_vle', 'enable_content_rules')) {
            static $vlerules = null;

            if ($vlerules === null) {
                $vlerules = $DB->get_records('format_vle_content_rules', ['status' => 1], 'timecreated ASC');
            }

            foreach ($vlerules as $rule) {
                foreach (\format_vle\match\base_match::get_all_types() as $class) {
                    if ($class::get_type() === $rule->match_type) {

                        if ($class::apply_rule($data, $this->mod, $rule)) {

                            if (!empty($data->vle_replacement->hide_name) && empty($data->editing)) {
                                $data->vle_hide_native_name = true;
                            }

                            break 2;
                        }
                    }
                }
            }
        }

        return $data;
    }

    /**
     * Add course editor attributes to the data structure.
     *
     * @param stdClass $data the current cm data reference
     * @param renderer_base $output typically, the renderer that's calling this function
     * @return bool if the cm has editor data
     */
    protected function add_editor_data(stdClass &$data, \renderer_base $output): bool {
        $course = $this->format->get_course();
        $coursecontext = context_course::instance($course->id);
        $sectioninfo = $this->mod->get_section_info();

        $editcaps = [];
        if (has_capability('moodle/course:activityvisibility', $coursecontext)) {
            $editcaps = ['moodle/course:activityvisibility'];
        }
        if ((!is_siteadmin() && (!format_vle_has_custom_permission($sectioninfo))) || !$this->format->show_editor($editcaps)) {
            return false;
        }
        $returnsection = $this->format->get_sectionnum();

        $controlmenu = new $this->controlmenuclass(
            $this->format,
            $sectioninfo,
            $this->mod,
            $this->displayoptions
        );
        $data->controlmenu = $controlmenu->export_for_template($output) ?? false;

        if (!$this->format->supports_components()) {
            $data->moveicon = course_get_cm_move($this->mod, $returnsection);
        }
        return true;
    }
}
