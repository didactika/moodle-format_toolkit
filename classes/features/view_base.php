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

namespace format_toolkit\features;

use core_courseformat\base as course_format;
use moodle_page;
use renderer_base;
use section_info;
use stdClass;

/**
 * Base abstract class for mutually exclusive course view subplugins (plugintype: layout).
 *
 * Unlike compatible layout extensions, only one course view can be active for a given
 * course and user request.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class view_base extends layout_base {
    /**
     * Marks this layout subplugin as an exclusive course view.
     *
     * @return bool Always true.
     */
    final public function is_course_view(): bool {
        return true;
    }

    /**
     * Returns the canonical view identifier (defaults to frankenstyle component name).
     *
     * @return string
     */
    public function get_view_id(): string {
        return $this->get_component();
    }

    /**
     * Returns the human-readable view name shown in course settings dropdowns.
     *
     * @return string
     */
    public function get_view_name(): string {
        $component = $this->get_component();
        if (lang_manager::string_exists($component, 'pluginname')) {
            return lang_manager::get_string($component, 'pluginname');
        }
        return ucfirst($this->get_plugin_name());
    }

    /**
     * Returns a short description of the view.
     *
     * @return string
     */
    public function get_view_description(): string {
        $component = $this->get_component();
        if (lang_manager::string_exists($component, 'plugindescription')) {
            return lang_manager::get_string($component, 'plugindescription');
        }
        return '';
    }

    /**
     * Whether this view remains active when editing mode is enabled.
     *
     * If false, view resolution falls back to the standard view while editing.
     *
     * @return bool
     */
    public function supports_editing(): bool {
        return true;
    }

    /**
     * Optional capability required to select or assign this view in course settings.
     *
     * @return string|null Capability name (e.g. 'layout/groupname:use'), or null if unrestricted.
     */
    public function get_required_capability(): ?string {
        return null;
    }

    /**
     * Returns body CSS classes to add when this view is active.
     *
     * @return string[]
     */
    public function get_body_classes(): array {
        return ['toolkit-view-' . $this->get_plugin_name()];
    }

    /**
     * Returns CSS stylesheet URLs to enqueue for this view.
     *
     * @return \moodle_url[]
     */
    public function get_css_urls(): array {
        $dir = $this->get_directory();
        if ($dir && file_exists("{$dir}/styles.css")) {
            return [$this->get_url('styles.css')];
        }
        return [];
    }

    /**
     * Returns relative AMD module names bundled by this view that should be registered via require.config.
     *
     * @return string[]
     */
    public function get_amd_modules(): array {
        return [];
    }

    /**
     * Returns relative Mustache template names used client-side via core/templates.
     *
     * @return string[]
     */
    public function get_js_templates(): array {
        return [];
    }

    /**
     * Enqueues CSS stylesheets, AMD paths, and client-side templates for this view once per page.
     *
     * @param moodle_page $page Current Moodle page instance.
     */
    public function load_assets(moodle_page $page): void {
        static $loaded = [];
        $component = $this->get_component();
        $pagehash = spl_object_hash($page);

        if (!isset($loaded[$pagehash])) {
            $loaded[$pagehash] = [];
        }

        if (empty($loaded[$pagehash][$component])) {
            if (empty($page->state) || $page->state === moodle_page::STATE_BEFORE_HEADER) {
                foreach ($this->get_css_urls() as $url) {
                    $page->requires->css($url);
                }
            }
            $this->register_amd_modules($this->get_amd_modules());
            template_manager::register_js_templates($component, $this->get_js_templates());
            $loaded[$pagehash][$component] = true;
        }
    }

    /**
     * Hook executed before HTTP headers only when this view is the active course view.
     *
     * @param stdClass $course Current course record.
     */
    public function before_http_headers_for_view(stdClass $course): void {
    }

    /**
     * Checks whether this view overrides the given relative Mustache template path.
     *
     * @param string $relative Template path relative to templates/ (without .mustache).
     * @return bool
     */
    public function has_template(string $relative): bool {
        $dir = $this->get_directory();
        if (!$dir) {
            return false;
        }
        $clean = ltrim($relative, '/');
        return file_exists("{$dir}/templates/{$clean}.mustache");
    }

    /**
     * Extends data exported for the course content template when this view is active.
     *
     * @param stdClass $data Content template data object.
     * @param renderer_base $output Current renderer instance.
     * @param course_format $format Current course format instance.
     */
    public function export_content_data(stdClass $data, renderer_base $output, course_format $format): void {
    }

    /**
     * Optionally overrides cmlist template data when this view is active.
     *
     * Return null to keep the core format's default cmlist export.
     *
     * @param section_info $section Section info object.
     * @param renderer_base $output Current renderer instance.
     * @param course_format $format Current course format instance.
     * @param array $displayoptions Section display options.
     * @return stdClass|null
     */
    public function export_cmlist_data(
        section_info $section,
        renderer_base $output,
        course_format $format,
        array $displayoptions = []
    ): ?stdClass {
        return null;
    }

    /**
     * Optionally overrides section navigation template data when this view is active.
     *
     * Return null to keep the core section navigation export.
     *
     * @param course_format $format Current course format instance.
     * @param int $sectionno Current section number.
     * @param renderer_base $output Current renderer instance.
     * @return stdClass|null
     */
    public function export_sectionnavigation_data(
        course_format $format,
        int $sectionno,
        renderer_base $output
    ): ?stdClass {
        return null;
    }

    /**
     * Renders the course index drawer HTML if this view provides a courseindex/drawer template.
     *
     * @param course_format $format Current course format instance.
     * @param renderer_base $output Current renderer instance.
     * @return string|null Rendered drawer HTML, or null to fall back to standard.
     */
    public function render_course_index(course_format $format, renderer_base $output): ?string {
        global $PAGE;

        if (!$this->has_template('courseindex/drawer')) {
            return null;
        }

        if (!empty($PAGE)) {
            $this->load_assets($PAGE);
        }

        return $this->render_template('courseindex/drawer', []);
    }
}
