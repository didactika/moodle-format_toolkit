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

use core_component;
use stdClass;
use cm_info;
use section_info;

defined('MOODLE_INTERNAL') || die();

/**
 * Manager class to discover and coordinate format_vle subplugins (type: vlefeature).
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_manager {

    /** @var feature_base[]|null Cached subplugin instances */
    private static ?array $instances = null;

    /**
     * Clears cached subplugin instances.
     */
    public static function reset_cache(): void {
        self::$instances = null;
    }

    /**
     * Discovers and instantiates all installed subplugins of type 'vlefeature'.
     *
     * @return feature_base[] Array of subplugin instances keyed by subplugin name.
     */
    public static function get_all_features(): array {
        if (self::$instances !== null) {
            return self::$instances;
        }

        self::$instances = [];
        $plugins = core_component::get_plugin_list('vlefeature');

        foreach ($plugins as $pluginname => $plugindir) {
            $classname = "\\vlefeature_{$pluginname}\\feature";
            if (class_exists($classname)) {
                $feature = new $classname();
                if ($feature instanceof feature_base) {
                    self::$instances[$pluginname] = $feature;
                }
            }
        }

        return self::$instances;
    }

    /**
     * Notifies all active subplugins to extend activity (cm) template data.
     *
     * @param stdClass $data Template data passed by reference.
     * @param cm_info $cm Current course module object.
     */
    public static function extend_cm_data(stdClass &$data, cm_info $cm): void {
        foreach (self::get_all_features() as $feature) {
            $feature->extend_cm_data($data, $cm);
        }
    }

    /**
     * Checks if any subplugin provides a decisive permission for the section.
     * Stops and returns the first non-null decision (true or false).
     *
     * @param section_info|stdClass $section Section object.
     * @param int $userid The user ID being evaluated.
     * @return bool|null True/false if a subplugin makes a decision, or null if all abstain.
     */
    public static function check_section_permission(section_info|stdClass $section, int $userid): ?bool {
        foreach (self::get_all_features() as $feature) {
            $result = $feature->check_section_permission($section, $userid);
            if ($result !== null) {
                return $result;
            }
        }
        return null;
    }

    /**
     * Notifies all active subplugins to extend course content template data.
     *
     * @param stdClass $data Template data passed by reference.
     */
    public static function extend_content_data(stdClass &$data): void {
        foreach (self::get_all_features() as $feature) {
            $feature->extend_content_data($data);
        }
    }

    /**
     * Executes before_http_headers across all active subplugins.
     */
    public static function execute_before_http_headers(): void {
        foreach (self::get_all_features() as $feature) {
            $feature->before_http_headers();
        }
    }
}
