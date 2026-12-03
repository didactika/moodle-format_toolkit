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

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/feature_manager.php');

/**
 * Self-contained language string loader and resolver for format_toolkit subplugins.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class lang_manager {

    /** @var array<string, array<string, string>> Static cache of loaded strings keyed by "component:lang". */
    private static array $cache = [];

    /**
     * Clears the static string cache.
     */
    public static function reset_cache(): void {
        self::$cache = [];
    }

    /**
     * Loads and caches all language strings for a subplugin component with English fallback.
     *
     * @param string $component Canonical or legacy subplugin component name (e.g. 'tool_example').
     * @param string|null $lang Optional language code; defaults to current language.
     * @return array<string, string> Resolved associative array of language strings.
     */
    public static function load_component_strings(string $component, ?string $lang = null): array {
        if ($lang === null || $lang === '') {
            $lang = function_exists('current_language') ? current_language() : 'en';
        }

        $component = feature_manager::normalize_component($component);
        $cachekey = "{$component}:{$lang}";

        if (isset(self::$cache[$cachekey])) {
            return self::$cache[$cachekey];
        }

        $dir = feature_manager::get_component_directory($component);
        if (!$dir) {
            self::$cache[$cachekey] = [];
            return [];
        }

        $loadfile = static function(string $file): array {
            $string = [];
            include($file);
            return is_array($string) ? $string : [];
        };

        $strings = [];
        $enfile = "{$dir}/lang/en/{$component}.php";
        if (file_exists($enfile)) {
            $strings = $loadfile($enfile);
        }

        if ($lang !== 'en') {
            $deps = function_exists('get_string_manager')
                ? get_string_manager()->get_language_dependencies($lang)
                : [$lang];

            foreach ($deps as $dep) {
                if ($dep === 'en') {
                    continue;
                }
                $langfile = "{$dir}/lang/{$dep}/{$component}.php";
                if (file_exists($langfile)) {
                    $strings = array_merge($strings, $loadfile($langfile));
                }
            }
        }

        self::$cache[$cachekey] = $strings;
        return $strings;
    }

    /**
     * Checks whether a language string exists for a subplugin component.
     *
     * @param string $component Subplugin component name.
     * @param string $identifier String identifier key.
     * @param string|null $lang Optional language code.
     * @return bool True if defined, false otherwise.
     */
    public static function string_exists(string $component, string $identifier, ?string $lang = null): bool {
        return array_key_exists($identifier, self::load_component_strings($component, $lang));
    }

    /**
     * Resolves a localized string for a subplugin component with optional {$a} interpolation.
     *
     * @param string $component Subplugin component name.
     * @param string $identifier String identifier key.
     * @param mixed $a Optional placeholder replacement (scalar, stringable, array, or object).
     * @param string|null $lang Optional language code.
     * @return string Resolved string or "[[identifier]]" if missing.
     */
    public static function get_string(
        string $component,
        string $identifier,
        mixed $a = null,
        ?string $lang = null
    ): string {
        $strings = self::load_component_strings($component, $lang);
        if (!array_key_exists($identifier, $strings)) {
            return "[[{$identifier}]]";
        }

        $value = $strings[$identifier];

        if ($a !== null) {
            if (is_scalar($a) || (is_object($a) && method_exists($a, '__toString'))) {
                $value = str_replace('{$a}', (string)$a, $value);
            } else if (is_array($a) || is_object($a)) {
                foreach ((array)$a as $key => $val) {
                    if (is_scalar($val) || (is_object($val) && method_exists($val, '__toString'))) {
                        $value = str_replace('{$a->' . $key . '}', (string)$val, $value);
                    }
                }
            }
        }

        return $value;
    }

    /**
     * Resolves multiple localized strings for a subplugin component at once.
     *
     * @param string $component Subplugin component name.
     * @param string[] $identifiers List of string identifier keys.
     * @param string|null $lang Optional language code.
     * @return array<string, string> Map of identifier => resolved string.
     */
    public static function get_strings(string $component, array $identifiers, ?string $lang = null): array {
        $result = [];
        foreach ($identifiers as $id) {
            $result[$id] = self::get_string($component, $id, null, $lang);
        }
        return $result;
    }
}
