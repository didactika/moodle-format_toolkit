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

use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/feature_base.php');

/**
 * Base abstract class for layout features (plugintype: layout).
 *
 * Covers visual/DOM and page-level enhancements for the course layout.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class layout_base extends feature_base {

    /**
     * Executes layout adjustments or scripts before HTTP headers are sent.
     */
    public function before_http_headers(): void {
    }

    /**
     * Alters or extends data exported for the course content template.
     *
     * @param stdClass $data Template data passed by reference.
     */
    public function extend_content_data(stdClass &$data): void {
    }
}
