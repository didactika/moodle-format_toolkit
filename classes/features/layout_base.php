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
     * Returns the high-level feature type identifier.
     *
     * @return string
     */
    public function get_feature_type(): string {
        return 'layout';
    }

    /**
     * Whether this layout extension acts as an exclusive course view.
     *
     * Exclusive course views (view_base) are selectable per course/role and only one can
     * be active at a time. Compatible layout extensions return false.
     *
     * @return bool
     */
    public function is_course_view(): bool {
        return false;
    }

    /**
     * Returns the list of view IDs this layout extension supports, or null for all views.
     *
     * @return string[]|null Array of view component names or 'standard', or null if universally compatible.
     */
    public function get_supported_views(): ?array {
        return null;
    }

    /**
     * Checks whether this layout extension is compatible with the given active view.
     *
     * @param string $viewid Active view identifier (e.g. 'standard' or 'layout_sectionnavigation').
     * @return bool
     */
    public function is_compatible_with_view(string $viewid): bool {
        $supported = $this->get_supported_views();
        if ($supported === null) {
            return true;
        }
        return in_array($viewid, $supported, true);
    }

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
