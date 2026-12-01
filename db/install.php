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
 * Post-install script for the format_vle plugin.
 *
 * Installs tables for format_vle subplugins because Moodle core does not
 * natively install subplugins under the course format plugin type.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Post-install hook for format_vle.
 *
 * @return bool True on success.
 */
function xmldb_format_vle_install(): bool {
    require_once(__DIR__ . '/../classes/features/feature_manager.php');
    \format_vle\features\feature_manager::install_all_features();

    return true;
}
