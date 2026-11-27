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
 * Service manager to dynamically discover and register subplugin web services.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_service_manager {

    /**
     * Merges web service functions and services from all available subplugins into the provided arrays.
     *
     * @param array $functions Web service functions array passed by reference.
     * @param array $services  Web services array passed by reference.
     */
    public static function merge_feature_services(array &$functions, array &$services): void {
        global $CFG;

        $featuresdir = $CFG->dirroot . '/course/format/vle/feature';
        if (!is_dir($featuresdir)) {
            return;
        }

        $entries = scandir($featuresdir);
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $featurepath = $featuresdir . '/' . $entry;
            if (!is_dir($featurepath)) {
                continue;
            }

            $servicesfile = $featurepath . '/db/services.php';
            if (file_exists($servicesfile)) {
                $featurefunctions = [];
                $featureservices = [];

                (function() use ($servicesfile, &$featurefunctions, &$featureservices) {
                    $functions = [];
                    $services = [];
                    include($servicesfile);
                    $featurefunctions = $functions;
                    $featureservices = $services;
                })();

                if (!empty($featurefunctions)) {
                    $functions = array_merge($functions, $featurefunctions);
                }
                if (!empty($featureservices)) {
                    $services = array_merge($services, $featureservices);
                }
            }
        }
    }
}
