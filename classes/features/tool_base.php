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
use cm_info;
use section_info;
use action_menu;
use core_courseformat\base as format_base;

/**
 * Base abstract class for tool features (plugintype: tool).
 *
 * Covers functional course tools extending course modules, permissions, and section menus.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class tool_base extends feature_base {
    /**
     * Returns the high-level feature type identifier.
     *
     * @return string
     */
    public function get_feature_type(): string {
        return 'tool';
    }

    /**
     * Alters or extends data exported for an activity (cm) template.
     *
     * @param stdClass $data Template data passed by reference.
     * @param cm_info $cm Current course module object.
     */
    public function extend_cm_data(stdClass &$data, cm_info $cm): void {
    }

    /**
     * Evaluates custom editing or access permissions for a section.
     *
     * @param section_info|stdClass $section Section object.
     * @param int $userid The user ID being checked.
     * @return bool|null True if access is explicitly granted, False if explicitly denied, or null to abstain.
     */
    public function check_section_permission(section_info|stdClass $section, int $userid): ?bool {
        return null;
    }

    /**
     * Adds custom items or subpanels to the section control menu.
     *
     * @param action_menu $menu The section action menu.
     * @param section_info $section The course section object.
     * @param format_base $format The course format instance.
     */
    public function extend_section_control_menu(action_menu $menu, section_info $section, format_base $format): void {
    }

    /**
     * Alters or extends data exported for the course content template.
     *
     * @param stdClass $data Template data passed by reference.
     */
    public function extend_content_data(stdClass &$data): void {
    }
}
