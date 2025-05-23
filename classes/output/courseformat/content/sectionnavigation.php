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
 * @package   format_vle
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_vle\output\courseformat\content;

use format_vle\output\courseformat\format_vle_named_templatable;
use format_vle\output\interfaces\format_vle_export_templatable;
use \core_courseformat\output\local\content\sectionnavigation as sectionnavigation_base;

/**
 * Base class to render a course add section navigation.
 *
 * @package   format_vle
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sectionnavigation extends sectionnavigation_base implements format_vle_export_templatable
{
    use format_vle_named_templatable;

    /**
     * @var \stdClass|null Cached exported data to avoid recalculation.
     */
    private ?\stdClass $data = null;

    public function export_for_template(\renderer_base $output): \stdClass {
        global $USER;

        if ($this->data !== null) {
            return $this->data;
        }

        $course = $this->format->get_course();
        $context = \context_course::instance($course->id);
        $sections = $this->format->get_modinfo()->get_section_info_all();
        $canviewhidden = has_capability('moodle/course:viewhiddensections', $context, $USER);
        $currentsection = $sections[$this->sectionno] ?? null;

        $data = (object) [
            'larrow' => $output->larrow(),
            'rarrow' => $output->rarrow(),
            'currentsection' => $this->sectionno,
            'issubsection' => $this->is_subsection($currentsection),
        ];

        $this->add_previous_section_info($data, $sections, $course, $canviewhidden);
        $this->add_next_section_info($data, $sections, $course, $canviewhidden);

        $this->data = $data;
        return $data;
    }

    private function is_subsection(?\stdClass $section): bool {
        return !empty($section) && $section->component === 'mod_subsection';
    }

    private function add_previous_section_info(\stdClass &$data, array $sections, \stdClass $course, bool $canviewhidden): void {
        $index = $this->sectionno - 1;
        while ($index >= 0) {
            $section = $sections[$index];
            if ($this->is_subsection($section)) {
                $index--;
                continue;
            }

            if ($canviewhidden || $section->uservisible) {
                $data->previoushidden = !$section->visible;
                $data->previousname = get_section_name($course, $section);
                $data->previousurl = course_get_url($course, $index, ['navigation' => true]);
                $data->hasprevious = true;
                break;
            }
            $index--;
        }
    }

    private function add_next_section_info(\stdClass &$data, array $sections, \stdClass $course, bool $canviewhidden): void {
        $numsections = course_get_format($course)->get_last_section_number();
        $index = $this->sectionno + 1;
        while ($index <= $numsections) {
            $section = $sections[$index];
            if ($this->is_subsection($section)) {
                $index++;
                continue;
            }

            if ($canviewhidden || $section->uservisible) {
                $data->nexthidden = !$section->visible;
                $data->nextname = get_section_name($course, $section);
                $data->nexturl = course_get_url($course, $index, ['navigation' => true]);
                $data->hasnext = true;
                break;
            }
            $index++;
        }
    }
}
