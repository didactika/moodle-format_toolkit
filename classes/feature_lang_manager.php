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
        global $CFG;

        $featuresdir = !empty($CFG->dirroot)
            ? $CFG->dirroot . '/course/format/vle/feature'
            : __DIR__ . '/../feature';

        if (!is_dir($featuresdir)) {
            return;
        }

        $loadstrings = function(string $file): array {
            $string = [];
            include($file);
            return is_array($string) ? $string : [];
        };

        foreach (scandir($featuresdir) as $feature) {
            if ($feature[0] === '.' || !is_dir("$featuresdir/$feature")) {
                continue;
            }

            $langfile = "$featuresdir/$feature/lang/{$lang}/vlefeature_{$feature}.php";
            if (file_exists($langfile)) {
                $substrings = $loadstrings($langfile);

                // Map subplugin name and description to format overview keys if not already set.
                if (!empty($substrings['pluginname']) && empty($string["feature:{$feature}"])) {
                    $string["feature:{$feature}"] = $substrings['pluginname'];
                }
                if (!empty($substrings['plugindescription']) && empty($string["feature:{$feature}_desc"])) {
                    $string["feature:{$feature}_desc"] = $substrings['plugindescription'];
                }

                // Never overwrite the format's own pluginname.
                unset($substrings['pluginname']);

                $string = array_merge($string, $substrings);
            }
        }
    }
}
