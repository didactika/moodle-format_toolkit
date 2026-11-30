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

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/feature_manager.php');

/**
 * Manages discovery, loading, and merging of subplugin language strings for format_vle.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_lang_manager {

    /**
     * Discovers and merges all subplugin language strings for the requested language into the provided $string array.
     *
     * @param string $lang Current language code (e.g. 'es', 'en', 'fr', 'it', 'pt').
     * @param array $string Reference to the format's $string array.
     */
    public static function load_feature_strings(string $lang, array &$string): void {
        $subplugins = feature_manager::get_all_subplugins();

        $loadstrings = function(string $file): array {
            $string = [];
            include($file);
            return is_array($string) ? $string : [];
        };

        foreach ($subplugins as $component => $sub) {
            $candidates = [
                "{$sub->dir}/lang/{$lang}/{$sub->component}.php",
                "{$sub->dir}/lang/{$lang}/vlefeature_{$sub->name}.php",
            ];

            foreach ($candidates as $langfile) {
                if (file_exists($langfile)) {
                    $substrings = $loadstrings($langfile);

                    // Map subplugin name and description to format overview keys if not already set.
                    if (!empty($substrings['pluginname'])) {
                        if (empty($string["subplugin:{$sub->component}"])) {
                            $string["subplugin:{$sub->component}"] = $substrings['pluginname'];
                        }
                        if (empty($string["feature:{$sub->name}"])) {
                            $string["feature:{$sub->name}"] = $substrings['pluginname'];
                        }
                    }
                    if (!empty($substrings['plugindescription'])) {
                        if (empty($string["feature:{$sub->name}_desc"])) {
                            $string["feature:{$sub->name}_desc"] = $substrings['plugindescription'];
                        }
                    }

                    // Never overwrite the format's own pluginname.
                    unset($substrings['pluginname']);

                    $string = array_merge($string, $substrings);
                    break;
                }
            }
        }
    }
}
