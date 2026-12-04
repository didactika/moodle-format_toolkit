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

use moodle_url;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/feature_manager.php');
require_once(__DIR__ . '/lang_manager.php');

/**
 * Universal base class for format features (subplugins).
 *
 * Designed to be agnostic to the parent format name so that when the format is renamed,
 * all features and their base types remain valid and operational.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class feature_base {
    /**
     * Returns the full frankenstyle component name (e.g. 'tool_example', 'layout_example').
     *
     * @return string
     */
    public function get_component(): string {
        $parts = explode('\\', static::class);
        return $parts[0] ?? '';
    }

    /**
     * Returns the feature type (e.g. 'tool', 'layout').
     *
     * @return string
     */
    public function get_plugin_type(): string {
        $component = $this->get_component();
        $parts = explode('_', $component, 2);
        return $parts[0] ?? '';
    }

    /**
     * Returns the short feature name (e.g. 'example').
     *
     * @return string
     */
    public function get_plugin_name(): string {
        $component = $this->get_component();
        $parts = explode('_', $component, 2);
        return $parts[1] ?? $component;
    }

    /**
     * Returns the filesystem directory of the feature.
     *
     * @return string|null
     */
    public function get_directory(): ?string {
        return feature_manager::get_component_directory($this->get_component());
    }

    /**
     * Generates a moodle_url for an asset or page inside this feature.
     *
     * @param string $relativepath Path relative to the feature directory (e.g. 'amd/build', 'settings/manage.php').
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

        $type = $this->get_plugin_type();
        $name = $this->get_plugin_name();
        return new moodle_url("/course/format/toolkit/{$type}/{$name}/" . ltrim($relativepath, '/'), $params);
    }

    /**
     * Registers require.js module path mappings for AMD modules bundled inside this feature.
     *
     * @param string[] $modules Relative AMD module names inside amd/build (without .min.js).
     */
    public function register_amd_modules(array $modules): void {
        global $PAGE;
        static $registered = [];

        if (empty($modules) || !is_object($PAGE)) {
            return;
        }
        $requires = ($PAGE instanceof \moodle_page) ? $PAGE->requires : ($PAGE->requires ?? null);
        if (empty($requires)) {
            return;
        }

        $pagehash = spl_object_hash($PAGE);
        if (!isset($registered[$pagehash])) {
            $registered[$pagehash] = [];
        }

        $component = $this->get_component();
        $amdurl = $this->get_url('amd/build')->out(false);
        $paths = [];

        foreach ($modules as $mod) {
            $cleanmod = ltrim((string)$mod, '/');
            if ($cleanmod === '') {
                continue;
            }
            $fullname = "{$component}/{$cleanmod}";
            if (!isset($registered[$pagehash][$fullname])) {
                $paths[$fullname] = "{$amdurl}/{$cleanmod}.min";
                $registered[$pagehash][$fullname] = true;
            }
        }

        if (!empty($paths)) {
            $pathsjson = json_encode($paths, JSON_UNESCAPED_SLASHES);
            $requires->js_amd_inline("require.config({paths: {$pathsjson}});");
        }
    }

    /**
     * Checks whether this feature is enabled in site configuration.
     *
     * @return bool
     */
    public function is_enabled(): bool {
        $component = $this->get_component();
        $name = $this->get_plugin_name();

        $enabled = get_config('format_toolkit', "enable_subplugin_{$component}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        $enabled = get_config('format_toolkit', "enable_feature_{$name}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        return true;
    }

    /**
     * Returns administrative settings links for this feature.
     *
     * @return array Array of ['url' => moodle_url, 'title' => string].
     */
    public function get_settings_links(): array {
        return [];
    }

    /**
     * Renders a Mustache template belonging to this feature.
     *
     * @param string $templatename The template name inside templates/ (without .mustache).
     * @param array|stdClass $context Template context data.
     * @return string Rendered HTML.
     */
    public function render_template(string $templatename, array|stdClass $context = []): string {
        return template_manager::render($this->get_component(), $templatename, $context);
    }

    /**
     * Hook called before HTTP headers are sent.
     */
    public function before_http_headers(): void {
    }

    /**
     * Resolves a localized string for this feature component.
     *
     * @param string $identifier String identifier key.
     * @param mixed $a Optional placeholder replacement.
     * @param string|null $lang Optional language code.
     * @return string
     */
    public function get_string(string $identifier, mixed $a = null, ?string $lang = null): string {
        return lang_manager::get_string($this->get_component(), $identifier, $a, $lang);
    }

    /**
     * Resolves multiple localized strings for this feature component.
     *
     * @param string[] $identifiers List of string identifier keys.
     * @param string|null $lang Optional language code.
     * @return string[]
     */
    public function get_strings(array $identifiers, ?string $lang = null): array {
        return lang_manager::get_strings($this->get_component(), $identifiers, $lang);
    }
}
