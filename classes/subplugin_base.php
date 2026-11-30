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

use moodle_url;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/feature_manager.php');

/**
 * Universal base class for format subplugins.
 *
 * Designed to be agnostic to the parent format name so that when the format is renamed,
 * all subplugins and their base types remain valid and operational.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class subplugin_base {

    /**
     * Returns the full frankenstyle component name (e.g. 'section_roles', 'coursefilter_modules').
     *
     * @return string
     */
    public function get_component(): string {
        $parts = explode('\\', static::class);
        return $parts[0] ?? '';
    }

    /**
     * Returns the subplugin type (e.g. 'section', 'coursefilter', 'security').
     *
     * @return string
     */
    public function get_plugin_type(): string {
        $component = $this->get_component();
        $parts = explode('_', $component, 2);
        return $parts[0] ?? '';
    }

    /**
     * Returns the short subplugin name (e.g. 'roles', 'modules').
     *
     * @return string
     */
    public function get_plugin_name(): string {
        $component = $this->get_component();
        $parts = explode('_', $component, 2);
        return $parts[1] ?? $component;
    }

    /**
     * Alias for get_plugin_name() for backwards compatibility with earlier feature implementations.
     *
     * @return string
     */
    public function get_feature_name(): string {
        return $this->get_plugin_name();
    }

    /**
     * Returns the filesystem directory of the subplugin.
     *
     * @return string|null
     */
    public function get_directory(): ?string {
        return feature_manager::get_component_directory($this->get_component());
    }

    /**
     * Generates a moodle_url for an asset or page inside this subplugin.
     *
     * @param string $relativepath Path relative to the subplugin directory (e.g. 'amd/build', 'settings/manage.php').
     * @param array $params Query parameters.
     * @return moodle_url
     */
    public function get_url(string $relativepath = '', array $params = []): moodle_url {
        global $CFG;

        $dir = $this->get_directory();
        if ($dir && strpos($dir, $CFG->dirroot) === 0) {
            $rel = substr($dir, strlen($CFG->dirroot));
            $cleanpath = ltrim($relativepath, '/');
            $fullrelative = $cleanpath !== '' ? "{$rel}/{$cleanpath}" : $rel;
            return new moodle_url($fullrelative, $params);
        }

        // Fallback using format directory.
        $type = $this->get_plugin_type();
        $name = $this->get_plugin_name();
        return new moodle_url("/course/format/vle/{$type}/{$name}/" . ltrim($relativepath, '/'), $params);
    }

    /**
     * Checks whether this subplugin is enabled in site configuration.
     *
     * @return bool
     */
    public function is_enabled(): bool {
        $component = $this->get_component();
        $name = $this->get_plugin_name();

        // 1. Check specific component setting (e.g. enable_subplugin_section_roles).
        $enabled = get_config('format_vle', "enable_subplugin_{$component}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        // 2. Check feature-style setting (e.g. enable_feature_roles or enable_feature_sectionroles).
        $enabled = get_config('format_vle', "enable_feature_{$name}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        // 3. Check legacy aliases.
        if ($name === 'roles' || $name === 'sectionroles') {
            $legacy = get_config('format_vle', 'enable_feature_sectionroles');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
        }
        if ($name === 'modules' || $name === 'coursefilters') {
            $legacy = get_config('format_vle', 'enable_course_filters');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
            $legacy = get_config('format_vle', 'enable_feature_coursefilters');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
        }

        return true;
    }

    /**
     * Returns administrative settings links for this subplugin.
     *
     * @return array Array of ['url' => moodle_url, 'title' => string].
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
        return feature_template_manager::render($this->get_component(), $templatename, $context);
    }

    /**
     * Hook called before HTTP headers are sent.
     */
    public function before_http_headers(): void {}
}
