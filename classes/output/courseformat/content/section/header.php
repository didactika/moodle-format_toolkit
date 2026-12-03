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
 * Section header renderer for the Toolkit course format.
 *
 * This class extends the core section header output class and
 * delegates all data preparation to the parent implementation.
 *
 * @package    format_toolkit
 * @copyright  2020 Ferran Recio <ferran@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat\content\section;

use core_courseformat\output\local\content\section\header as core_header;
use renderer_base;
use stdClass;

/**
 * Toolkit-specific section header.
 *
 * Inherits all behavior from the core header class and
 * only overrides export_for_template to call the parent.
 *
 * @package    format_toolkit
 * @copyright  2020 Ferran Recio <ferran@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class header extends core_header {

    /**
     * Export this data so it can be used as the context for a Mustache template.
     *
     * @param renderer_base $output The renderer instance that is calling this function.
     * @return stdClass Data context for the Mustache template.
     */
    public function export_for_template(renderer_base $output): stdClass {
        $format = $this->format;
        $section = $this->section;
        $course = $format->get_course();

        $data = parent::export_for_template($output);

        $data->title = $output->section_title_without_link($section, $course);

        return $data;
    }
}
