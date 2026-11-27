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

namespace format_vle;

use stdClass;
use cm_info;
use section_info;

defined('MOODLE_INTERNAL') || die();

/**
 * Base abstract class for format_vle subplugins (vlefeature).
 *
 * All subplugins under course/format/vle/feature/* should extend this class.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class feature_base {

    /**
     * Allows subplugins to alter or extend the data exported for an activity (cm) template.
     *
     * @param stdClass $data Template data passed by reference.
     * @param cm_info $cm Current course module object.
     */
    public function extend_cm_data(stdClass &$data, cm_info $cm): void {}

    /**
     * Allows subplugins to evaluate custom editing or access permissions for a section.
     *
     * @param section_info|stdClass $section Section object (must have id and course properties).
     * @param int $userid The user ID being checked.
     * @return bool|null True if access is explicitly granted, False if explicitly denied, or null to abstain.
     */
    public function check_section_permission(section_info|stdClass $section, int $userid): ?bool {
        return null;
    }

    /**
     * Allows subplugins to alter or extend the data exported for the course content template.
     *
     * @param stdClass $data Template data passed by reference.
     */
    public function extend_content_data(stdClass &$data): void {}

    /**
     * Allows subplugins to add items or subpanels to the section control menu.
     *
     * @param \action_menu $menu The section action menu.
     * @param section_info $section The course section object.
     * @param \core_courseformat\base $format The course format instance.
     */
    public function extend_section_control_menu(\action_menu $menu, section_info $section, \core_courseformat\base $format): void {}

    /**
     * Allows subplugins to execute logic before HTTP headers are sent (e.g. early redirects, body classes).
     */
    public function before_http_headers(): void {}

    /**
     * Returns the short feature name (e.g. 'sectionroles').
     *
     * @return string
     */
    public function get_feature_name(): string {
        $parts = explode('\\', static::class);
        $component = $parts[0] ?? '';
        return strpos($component, 'vlefeature_') === 0 ? substr($component, strlen('vlefeature_')) : $component;
    }

    /**
     * Checks whether this subplugin is currently enabled in site configuration.
     *
     * @return bool
     */
    public function is_enabled(): bool {
        $name = $this->get_feature_name();

        $enabled = get_config('format_vle', "enable_feature_{$name}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        if ($name === 'coursefilters') {
            $legacy = get_config('format_vle', 'enable_course_filters');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
        }

        return true;
    }

    /**
     * Returns administrative settings links for this subplugin.
     *
     * @return array Array of ['url' => \moodle_url, 'title' => string].
     */
    public function get_settings_links(): array {
        return [];
    }

    /**
     * Renders a Mustache template belonging to this subplugin.
     *
     * @param string $templatename The template name inside templates/ (without .mustache).
     * @param array|stdClass $context Template context data.
     * @return string Rendered HTML.
     */
    public function render_template(string $templatename, array|stdClass $context = []): string {
        return feature_template_manager::render($this->get_feature_name(), $templatename, $context);
    }
}
