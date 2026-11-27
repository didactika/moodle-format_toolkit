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
 * Manages discovery and merging of subplugin capabilities for format_vle.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_capability_manager {

    /**
     * Discovers and merges all subplugin capabilities into the format capabilities array.
     *
     * @param array $capabilities Format base capabilities.
     * @return array Merged capabilities.
     */
    public static function merge_feature_capabilities(array $capabilities = []): array {
        global $CFG;

        $featuresdir = !empty($CFG->dirroot)
            ? $CFG->dirroot . '/course/format/vle/feature'
            : __DIR__ . '/../feature';

        if (!is_dir($featuresdir)) {
            return $capabilities;
        }

        $loadcaps = function(string $file): array {
            $capabilities = [];
            include($file);
            return is_array($capabilities) ? $capabilities : [];
        };

        foreach (scandir($featuresdir) as $feature) {
            if ($feature[0] === '.' || !is_dir("$featuresdir/$feature")) {
                continue;
            }

            $accessfile = "$featuresdir/$feature/db/access.php";
            if (file_exists($accessfile)) {
                $subcaps = $loadcaps($accessfile);
                if (!empty($subcaps)) {
                    $capabilities = array_merge($capabilities, $subcaps);
                }
            }
        }

        return $capabilities;
    }
}
