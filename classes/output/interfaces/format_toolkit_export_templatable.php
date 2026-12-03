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
 * Interface for exportable templates supporting custom views.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\interfaces;

/**
 * Interface for view-aware exportable templates in format_toolkit.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
interface format_toolkit_export_templatable {

    /**
     * Exports data for the group name view template.
     *
     * @param \renderer_base $output The renderer instance.
     * @return \stdClass Exported template data.
     */
    public function export_for_group_name_view_template(\renderer_base $output);
}
