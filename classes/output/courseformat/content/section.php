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
 * Contains the default section controls output class.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat\content;

use renderer_base;
use core_courseformat\base as course_format;
use core_courseformat\output\local\content\section as section_base;
use format_toolkit\output\courseformat\format_toolkit_named_templatable;
use stdClass;
use context_course;

/**
 * Base class to render a course section.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class section extends section_base {
    use format_toolkit_named_templatable;

    /**
     * Export this data so it can be used as the context for a mustache template.
     *
     * @param renderer_base $output typically, the renderer that's calling this function
     * @return stdClass data context for a mustache template
     */
    public function export_for_template(renderer_base $output): stdClass {
        $format = $this->format;

        $data = parent::export_for_template($output);

        if (!$this->format->get_sectionnum() && !$this->section->is_delegated()) {
            $addsectionclass = $format->get_output_classname('content\\addsection');
            $addsection = new $addsectionclass($format);
            $data->numsections = $addsection->export_for_template($output);
            $data->insertafter = true;
        }

        return $data;
    }

    /**
     * Add course editor attributes to the data structure.
     *
     * @param stdClass $data the current section data reference
     * @param renderer_base $output typically, the renderer that's calling this function
     * @return bool if the section has editor data
     */
    protected function add_editor_data(stdClass &$data, renderer_base $output): bool {
        global $PAGE;

        $course = $this->format->get_course();
        $coursecontext = context_course::instance($course->id);

        $editcaps = [];
        if (has_capability('moodle/course:sectionvisibility', $coursecontext)) {
            $editcaps = ['moodle/course:sectionvisibility'];
        }

        if (!function_exists('format_toolkit_has_custom_permission')) {
            global $CFG;
            require_once($CFG->dirroot . '/course/format/toolkit/lib.php');
        }

        $showactivitychooser = \format_toolkit_has_custom_permission($this->section);

        if (!$this->format->show_editor($editcaps)) {
            return false;
        }

        if (empty($this->hidecontrols) && $this->format->get_sectionid() != $this->section->id) {
            $controlmenu = new $this->controlmenuclass($this->format, $this->section);
            $data->controlmenu = $controlmenu->export_for_template($output);
        }

        if (($showactivitychooser || is_siteadmin()) && $this->format->show_editor($editcaps)) {
            if (!$this->isstealth) {
                $corerenderer = $PAGE->get_renderer('core', 'course');
                $modinfo = get_fast_modinfo($course);
                $sectioninfo = $modinfo->get_section_info($this->section->section);

                $activitychooserbutton = new \core_course\output\activitychooserbutton(
                    $sectioninfo,
                    null,
                    $this->format->get_sectionnum()
                );

                $corerenderer->course_activitychooser($course->id);
                $buttonhtml = $corerenderer->render($activitychooserbutton);

                $data->cmcontrols = $corerenderer->render_from_template(
                    'core_courseformat/local/content/divider',
                    [
                        'content' => $buttonhtml,
                        'extraclasses' => 'always-visible my-3',
                    ]
                );
            }
        }

        return true;
    }
}
