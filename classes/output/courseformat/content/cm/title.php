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
 * Contains the default activity title.
 *
 * This class is usually rendered inside the cmname inplace editable.
 *
 * @package    format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat\content\cm;

use core_courseformat\output\local\content\cm\title as title_base;
use context_course;

/**
 * format_toolkit class to render a course module title.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class title extends title_base {

    /** @var \core_courseformat\base the course format */
    protected $format;

    /** @var bool if the title is editable */
    protected $editable;

    /**
     * Export this data so it can be used as the context for a mustache template.
     *
     * @param \renderer_base $output typically, the renderer that's calling this function
     * @return array data context for a mustache template
     */
    public function export_for_template(\renderer_base $output): array {

        $course = $this->format->get_course();
        $coursecontext = context_course::instance($course->id);

        $sectioninfo = $this->mod->get_section_info();

        $editcaps = [];
        if (has_capability('moodle/course:activityvisibility', $coursecontext)) {
            $editcaps = ['moodle/course:activityvisibility'];
        }

        if (!function_exists('format_toolkit_has_custom_permission')) {
            global $CFG;
            require_once($CFG->dirroot . '/course/format/toolkit/lib.php');
        }

        if ((is_siteadmin() || (\format_toolkit_has_custom_permission($sectioninfo))) && $this->format->show_editor($editcaps)) {
            $this->editable = true;
        } else {
            $this->editable = false;
        }

        return parent::export_for_template($output);
    }
}
