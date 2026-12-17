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

use core_component;
use moodle_url;
use stdClass;

/**
 * Universal base class for format features registered via hooks.
 *
 * Designed to be agnostic to the plugin type so standalone plugins (e.g. local_*)
 * can implement toolkit tools, layout extensions, and course views natively.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class feature_base {
    /**
     * Returns the full frankenstyle component name (e.g. 'local_toolkit_coursefilters').
     *
     * @return string
     */
    public function get_component(): string {
        $parts = explode('\\', static::class);
        return $parts[0] ?? '';
    }

    /**
     * Returns the high-level feature role ('feature', 'tool', or 'layout').
     *
     * @return string
     */
    public function get_feature_type(): string {
        return 'feature';
    }

    /**
     * Returns the Moodle plugintype (e.g. 'local').
     *
     * @return string
     */
    public function get_plugin_type(): string {
        $component = $this->get_component();
        $parts = explode('_', $component, 2);
        return $parts[0] ?? '';
    }

    /**
     * Returns the short plugin name (e.g. 'toolkit_coursefilters').
     *
     * @return string
     */
    public function get_plugin_name(): string {
        $component = $this->get_component();
        $parts = explode('_', $component, 2);
        return $parts[1] ?? $component;
    }

    /**
     * Returns the filesystem directory of this feature component.
     *
     * @return string|null
     */
    public function get_directory(): ?string {
        $dir = core_component::get_component_directory($this->get_component());
        return $dir ?: null;
    }

    /**
     * Generates a moodle_url for an asset or page inside this feature.
     *
     * @param string $relativepath Path relative to the feature directory.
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
        return new moodle_url("/{$type}/{$name}/" . ltrim($relativepath, '/'), $params);
    }

    /**
     * Checks whether this feature is enabled in site configuration.
     *
     * @return bool
     */
    public function is_enabled(): bool {
        $component = $this->get_component();
        $enabled = get_config('format_toolkit', "enable_feature_{$component}");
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
     * Renders a Mustache template belonging to this feature via Moodle's native renderer.
     *
     * @param string $templatename The template name inside templates/ (without .mustache).
     * @param array|stdClass $context Template context data.
     * @return string Rendered HTML.
     */
    public function render_template(string $templatename, array|stdClass $context = []): string {
        global $OUTPUT;
        return $OUTPUT->render_from_template("{$this->get_component()}/{$templatename}", $context);
    }

    /**
     * Hook called before HTTP headers are sent.
     */
    public function before_http_headers(): void {
    }

    /**
     * Resolves a localized string for this feature component using Moodle's native string manager.
     *
     * @param string $identifier String identifier key.
     * @param mixed $a Optional placeholder replacement.
     * @param string|null $lang Optional language code.
     * @return string
     */
    public function get_string(string $identifier, mixed $a = null, ?string $lang = null): string {
        if ($lang !== null) {
            return get_string_manager()->get_string($identifier, $this->get_component(), $a, $lang);
        }
        return get_string($identifier, $this->get_component(), $a);
    }

    /**
     * Resolves multiple localized strings for this feature component.
     *
     * @param string[] $identifiers List of string identifier keys.
     * @param string|null $lang Optional language code.
     * @return string[]
     */
    public function get_strings(array $identifiers, ?string $lang = null): array {
        return get_strings($identifiers, $this->get_component());
    }
}
