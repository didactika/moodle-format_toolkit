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
 * Hook callbacks before HTTP headers are sent.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\hook\output;

use core\hook\output\before_http_headers as before_http_headers_hook;
use format_toolkit\features\feature_manager;

/**
 * Hook callback before HTTP headers are sent to execute subplugins and active views.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class before_http_headers {
    /**
     * Returns whether format_toolkit is installed and not running during initial site install.
     *
     * @return bool
     */
    private static function is_installed(): bool {
        if (function_exists('during_initial_install') && during_initial_install()) {
            return false;
        }
        return !empty(get_config('format_toolkit', 'version'));
    }

    /**
     * Executes the before_http_headers hook across the active course view and subplugins.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function execute_subplugins(before_http_headers_hook $hook): void {
        if (!self::is_installed()) {
            return;
        }

        feature_manager::execute_before_http_headers();
    }
}
