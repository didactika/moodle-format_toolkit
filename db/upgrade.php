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

/**
 * Upgrade script for the format_toolkit plugin.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade this plugin to the new version.
 *
 * @param int $oldversion The version we are upgrading from.
 * @return bool True on success.
 */
function xmldb_format_toolkit_upgrade($oldversion) {
    global $CFG, $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026072700) {
        upgrade_plugin_savepoint(true, 2026072700, 'format', 'toolkit');
    }

    if ($oldversion < 2026120100) {
        require_once(__DIR__ . '/../classes/features/feature_manager.php');
        \format_toolkit\features\feature_manager::install_all_features();
        upgrade_plugin_savepoint(true, 2026120100, 'format', 'toolkit');
    }

    if ($oldversion < 2026120200) {
        require_once(__DIR__ . '/../classes/features/feature_manager.php');
        \format_toolkit\features\feature_manager::install_all_features();
        upgrade_plugin_savepoint(true, 2026120200, 'format', 'toolkit');
    }

    if ($oldversion < 2026120300) {
        require_once(__DIR__ . '/../classes/features/feature_manager.php');
        \format_toolkit\features\feature_manager::install_all_features();
        upgrade_plugin_savepoint(true, 2026120300, 'format', 'toolkit');
    }

    return true;
}
