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
 * Manages discovery and merging of feature capabilities for format_toolkit.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class capability_manager {

    /**
     * Discovers and merges all feature capabilities into the format capabilities array.
     *
     * @param array $capabilities Format base capabilities.
     * @return array Merged capabilities.
     */
    public static function merge_feature_capabilities(array $capabilities = []): array {
        $subplugins = feature_manager::get_all_subplugins();

        $loadcaps = function (string $file): array {
            $capabilities = [];
            include($file);
            return is_array($capabilities) ? $capabilities : [];
        };

        foreach ($subplugins as $component => $sub) {
            $accessfile = "{$sub->dir}/db/access.php";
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
