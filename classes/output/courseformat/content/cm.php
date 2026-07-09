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

    public function export_for_template(\renderer_base $output): stdClass {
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

        $data->has_vle_replacement = false;
        $data->is_vle_thumbnail = false;
        $data->vle_replacement_content = '';

        if (get_config('format_vle', 'enable_content_rules')) {

            $externalurl = null;
            if ($this->mod->modname === 'url') {
                $externalurl = $DB->get_field('url', 'externalurl', ['id' => $this->mod->instance]);
            }

            $rules = $DB->get_records('format_vle_content_rules', ['status' => 1], 'timecreated ASC');

            foreach ($rules as $rule) {
                foreach (\format_vle\match\base_match::get_all_types() as $class) {
                    if ($class::get_type() === $rule->match_type) {

                        $input_data = null;

                        if ($rule->match_type === 'exact_text') {
                            $input_data = $this->mod->name;
                        } else {
                            if ($this->mod->modname !== 'url' || !$externalurl) {
                                continue;
                            }
                            $input_data = $externalurl;
                        }

                        $replacementhtml = $class::execute($input_data, $rule);

                        if ($replacementhtml !== null) {
                            $data->has_vle_replacement = true;

                            $data->is_vle_thumbnail = (isset($rule->replace_type) && $rule->replace_type === 'iframe');

                            if ($this->mod->modname === 'url' && $externalurl) {
                                $parsed_url = parse_url($externalurl);
                                $query_params = [];

                                if (isset($parsed_url['query'])) {
                                    parse_str($parsed_url['query'], $query_params);
                                }

                                foreach ($query_params as $param_name => $param_value) {
                                    $replacementhtml = str_replace('{' . $param_name . '}', $param_value, $replacementhtml);
                                }
                            }

                            $data->vle_replacement_content = $replacementhtml;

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
