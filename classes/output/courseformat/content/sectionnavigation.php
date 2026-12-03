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
 * Contains the default section navigation output class.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat\content;

use format_toolkit\output\courseformat\format_toolkit_named_templatable;
use format_toolkit\output\interfaces\format_toolkit_export_templatable;
use core_courseformat\output\local\content\sectionnavigation as sectionnavigation_base;

/**
 * Base class to render a course add section navigation.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sectionnavigation extends sectionnavigation_base implements format_toolkit_export_templatable {
    use format_toolkit_named_templatable;

    /**
     * @var \stdClass|null Cached exported data to avoid recalculation.
     */
    private ?\stdClass $data = null;

    /**
     * Export this data so it can be used as the context for a mustache template.
     *
     * @param \renderer_base $output typically, the renderer that's calling this function
     * @return \stdClass data context for a mustache template
     */
    public function export_for_template(\renderer_base $output): \stdClass {
        global $USER;

        if ($this->data !== null) {
            return $this->data;
        }

        $format = $this->format;
        $course = $format->get_course();
        $context = \context_course::instance($course->id);
        $modinfo = $format->get_modinfo();
        $sections = $modinfo->get_section_info_all();

        $canviewhidden = has_capability('moodle/course:viewhiddensections', $context, $USER);
        $currentsectioninfo = $sections[$this->sectionno] ?? null;
        $issubsection = $this->is_subsection($currentsectioninfo);

        $data = (object)[
            'previousurl' => '',
            'nexturl' => '',
            'larrow' => $output->larrow(),
            'rarrow' => $output->rarrow(),
            'currentsection' => $this->sectionno,
            'issubsection' => $issubsection,
        ];

        $this->populate_previous_section($data, $sections, $course, $canviewhidden);
        $this->populate_next_section($data, $sections, $course, $canviewhidden);

        $this->data = $data;
        return $data;
    }

    /**
     * Checks whether the given section is a delegated subsection module.
     *
     * @param \section_info|null $section Section info object.
     * @return bool True if subsection, false otherwise.
     */
    private function is_subsection($section): bool {
        return !empty($section) && !empty($section->component) && $section->component === 'mod_subsection';
    }

    /**
     * Populates the previous section navigation links on the exported data object.
     *
     * @param object $data Export data object passed by reference.
     * @param array $sections Course section_info list.
     * @param \stdClass $course The course object.
     * @param bool $canviewhidden Whether the user can view hidden sections.
     */
    private function populate_previous_section(object &$data, array $sections, \stdClass $course, bool $canviewhidden): void {
        $back = $this->sectionno - 1;

        while ($back >= 0 && empty($data->previousurl)) {
            $section = $sections[$back];

            if ($this->is_subsection($section)) {
                $back--;
                continue;
            }

            if ($canviewhidden || $section->uservisible) {
                if (!$section->visible) {
                    $data->previoushidden = true;
                }
                $data->previousname = get_section_name($course, $section);
                $data->previousurl = course_get_url($course, $back, ['navigation' => true]);
                $data->hasprevious = true;
            }
            $back--;
        }
    }

    /**
     * Populates the next section navigation links on the exported data object.
     *
     * @param object $data Export data object passed by reference.
     * @param array $sections Course section_info list.
     * @param \stdClass $course The course object.
     * @param bool $canviewhidden Whether the user can view hidden sections.
     */
    private function populate_next_section(object &$data, array $sections, \stdClass $course, bool $canviewhidden): void {
        $forward = $this->sectionno + 1;
        $numsections = course_get_format($course)->get_last_section_number();

        while ($forward <= $numsections && empty($data->nexturl)) {
            $section = $sections[$forward];

            if ($this->is_subsection($section)) {
                $forward++;
                continue;
            }

            if ($canviewhidden || $section->uservisible) {
                if (!$section->visible) {
                    $data->nexthidden = true;
                }
                $data->nextname = get_section_name($course, $section);
                $data->nexturl = course_get_url($course, $forward, ['navigation' => true]);
                $data->hasnext = true;
            }
            $forward++;
        }
    }
}
