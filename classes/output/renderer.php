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

namespace format_toolkit\output;

use core_courseformat\output\section_renderer;
use core_courseformat\base as course_format;
use moodle_page;
use context_course;

/**
 * Basic renderer for toolkit format.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class renderer extends section_renderer {
    /**
     * Constructor method, calls the parent constructor.
     *
     * @param moodle_page $page
     * @param string $target one of rendering target constants
     */
    public function __construct(moodle_page $page, $target) {
        parent::__construct($page, $target);

        // Since format_toolkit_renderer::section_edit_control_items() only displays the 'Highlight' control
        // when editing mode is on we need to be sure that the link 'Turn editing mode on' is available for a user
        // who does not have any other managing capability.
        $page->set_other_editing_capability('moodle/course:setcurrentsection');
    }

    /**
     * Generate the section title, wraps it in a link to the section page if page is to be displayed on a separate page.
     *
     * @param section_info|stdClass $section The course_section entry from DB
     * @param stdClass $course The course entry from DB
     * @return string HTML to output.
     */
    public function section_title($section, $course) {
        return $this->render(course_get_format($course)->inplace_editable_render_section_name($section));
    }

    /**
     * Generate the section title to be displayed on the section page, without a link.
     *
     * @param section_info|stdClass $section The course_section entry from DB
     * @param int|stdClass $course The course entry from DB
     * @return string HTML to output.
     */
    public function section_title_without_link($section, $course) {
        return $this->render(course_get_format($course)->inplace_editable_render_section_name($section, false));
    }

    /**
     * Get the course index drawer with placeholder.
     *
     * The default course index is loaded after the page is ready. Format plugins can override
     * this method to provide an alternative course index.
     *
     * If the format is not compatible with the course index, this method will return an empty string.
     *
     * @param course_format $format the course format
     * @return string|null the course index HTML.
     */
    public function course_index_drawer(course_format $format): ?string {
        if (!$format->uses_course_index()) {
            return '';
        }
        include_course_editor($format);

        $activeview = \format_toolkit\features\view_manager::get_active_view_instance($format);
        if ($activeview !== null) {
            $rendered = $activeview->render_course_index($format, $this);
            if ($rendered !== null) {
                return $rendered;
            }
        }

        return $this->render_from_template('format_toolkit/standard/courseindex/drawer', []);
    }

    /**
     * Renders a template from either a toolkit subplugin component or Moodle's standard template finder.
     *
     * @param string $templatename Template name in component/path format.
     * @param array|\stdClass $context Context data passed to the template.
     * @return string Rendered HTML.
     */
    public function render_from_template($templatename, $context) {
        if (is_string($templatename) && strpos($templatename, '/') !== false) {
            [$component, $relative] = explode('/', $templatename, 2);
            if (\format_toolkit\features\feature_manager::get_component_directory($component) !== null) {
                return trim(\format_toolkit\features\template_manager::render($component, $relative, $context));
            }
        }
        return parent::render_from_template($templatename, $context);
    }

    /**
     * Render the enable bulk editing button.
     *
     * @param course_format $format the course format
     * @return string|null the enable bulk button HTML (or null if no bulk available).
     */
    public function bulk_editing_button(course_format $format): ?string {
        if (!$format->show_editor() || !$format->supports_components()) {
            return null;
        }

        $course = $format->get_course();
        $context = context_course::instance($course->id);

        if (!has_capability('format/toolkit:bulkedit', $context)) {
            return null;
        }

        $widgetclass = $format->get_output_classname('content\\bulkedittoggler');
        $widget = new $widgetclass($format);
        return $this->render($widget);
    }
}
