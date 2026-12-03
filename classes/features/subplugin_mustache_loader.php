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

use Mustache_Exception_UnknownTemplateException;
use Mustache_Loader;

/**
 * Chained Mustache loader for format_toolkit subplugins with Moodle core fallback.
 *
 * Resolves templates and partials belonging to the subplugin first, then falls back to
 * other toolkit subplugins or Moodle's standard mustache_template_finder for core partials.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class subplugin_mustache_loader implements Mustache_Loader {
    /** @var string Frankenstyle component name for the primary subplugin. */
    private string $component;

    /** @var string Filesystem path to the primary subplugin's templates directory. */
    private string $templatedir;

    /** @var array In-memory cache of loaded template sources. */
    private array $templates = [];

    /**
     * Constructor.
     *
     * @param string $component Primary subplugin component (e.g. 'layout_groupname').
     * @param string $templatedir Absolute path to its templates directory.
     */
    public function __construct(string $component, string $templatedir) {
        $this->component = $component;
        $this->templatedir = rtrim($templatedir, '/');
    }

    /**
     * Loads a Mustache template source by name.
     *
     * @param string $name Template or partial name.
     * @return string Mustache template contents.
     * @throws Mustache_Exception_UnknownTemplateException When template cannot be found.
     */
    public function load($name) {
        $clean = ltrim((string)$name, '/');
        if (isset($this->templates[$clean])) {
            return $this->templates[$clean];
        }

        $content = $this->resolve_template($clean);
        if ($content === null) {
            throw new Mustache_Exception_UnknownTemplateException($clean);
        }

        $this->templates[$clean] = $content;
        return $content;
    }

    /**
     * Attempts to resolve template contents from subplugin or Moodle core paths.
     *
     * @param string $name Normalized template name.
     * @return string|null Template contents or null if not found.
     */
    private function resolve_template(string $name): ?string {
        $prefix = $this->component . '/';
        if (strpos($name, $prefix) === 0) {
            $rel = substr($name, strlen($prefix));
            $candidate = "{$this->templatedir}/{$rel}.mustache";
            if (file_exists($candidate)) {
                return (string)file_get_contents($candidate);
            }
        }

        $localcandidate = "{$this->templatedir}/{$name}.mustache";
        if (file_exists($localcandidate)) {
            return (string)file_get_contents($localcandidate);
        }

        if (strpos($name, '/') !== false) {
            [$comp, $rel] = explode('/', $name, 2);
            $otherdir = feature_manager::get_component_directory($comp);
            if ($otherdir) {
                $othercandidate = "{$otherdir}/templates/{$rel}.mustache";
                if (file_exists($othercandidate)) {
                    return (string)file_get_contents($othercandidate);
                }
            }
        }

        if (strpos($name, '/') !== false && class_exists('\\core\\output\\mustache_template_finder')) {
            try {
                $filepath = \core\output\mustache_template_finder::get_template_filepath($name);
                if ($filepath !== '' && file_exists($filepath)) {
                    return (string)file_get_contents($filepath);
                }
            } catch (\Throwable $e) {
                return null;
            }
        }

        return null;
    }
}
