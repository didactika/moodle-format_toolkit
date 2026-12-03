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
 * Service manager to dynamically discover and register feature web services.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class service_manager {

    /**
     * Merges web service functions and services from all available features into the provided arrays.
     *
     * @param array $functions Web service functions array passed by reference.
     * @param array $services  Web services array passed by reference.
     */
    public static function merge_feature_services(array &$functions, array &$services): void {
        $subplugins = feature_manager::get_all_subplugins();

        foreach ($subplugins as $component => $sub) {
            $servicesfile = "{$sub->dir}/db/services.php";
            if (!file_exists($servicesfile)) {
                continue;
            }

            $subfunctions = [];
            $subservices = [];

            (function () use ($servicesfile, &$subfunctions, &$subservices) {
                $functions = [];
                $services = [];
                include($servicesfile);
                $subfunctions = $functions;
                $subservices = $services;
            })();

            if (!empty($subfunctions)) {
                foreach ($subfunctions as $fname => &$finfo) {
                    if (empty($finfo['classpath'])) {
                        $finfo['classpath'] = 'course/format/toolkit/externallib.php';
                    }
                }
                unset($finfo);
                $functions = array_merge($functions, $subfunctions);
            }
            if (!empty($subservices)) {
                $services = array_merge($services, $subservices);
            }
        }
    }
}
