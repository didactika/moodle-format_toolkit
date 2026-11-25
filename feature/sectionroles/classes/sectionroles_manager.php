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

namespace vlefeature_sectionroles;

use context_course;
use context_system;
use section_info;
use stdClass;

defined('MOODLE_INTERNAL') || die();

/**
 * Manager class for section permissions and assigned roles.
 *
 * @package    vlefeature_sectionroles
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sectionroles_manager {

    /** @var string|null Cached table name */
    protected static ?string $tablename = null;

    /**
     * Resolves the table name, supporting both vlefeature_sectionroles and format_vle_section_roles.
     */
    public static function get_table_name(): string {
        global $DB;
        if (self::$tablename !== null) {
            return self::$tablename;
        }

        $dbman = $DB->get_manager();
        if ($dbman->table_exists('vlefeature_sectionroles')) {
            self::$tablename = 'vlefeature_sectionroles';
        } else {
            self::$tablename = 'format_vle_section_roles';
        }

        return self::$tablename;
    }

    /**
     * Checks if the user has custom permission in the section according to assigned roles.
     *
     * @param section_info|stdClass $section Section object.
     * @param int $userid User ID.
     * @return bool True if granted, False otherwise.
     */
    public static function has_custom_permission(section_info|stdClass $section, int $userid): bool {
        global $DB;

        if (is_siteadmin($userid)) {
            return true;
        }

        $context = context_course::instance($section->course);
        if (!has_capability('moodle/course:manageactivities', $context, $userid)) {
            return false;
        }

        // Users with system-level capability bypass restrictions.
        $systemcontext = context_system::instance();
        if (has_capability('moodle/course:manageactivities', $systemcontext, $userid)) {
            return true;
        }

        // Exemption capability for bulk editors.
        if (has_capability('vlefeature/sectionroles:bulkedit', $context, $userid) ||
            has_capability('format/vle:bulkedit', $context, $userid)) {
            return true;
        }

        $table = self::get_table_name();
        $allowed_roles = $DB->get_fieldset_select(
            $table,
            'roleid',
            'sectionid = ?',
            [$section->id]
        );

        if (empty($allowed_roles)) {
            return false;
        }

        $my_assignments = get_user_roles($context, $userid, true);
        $my_role_ids = array_column($my_assignments, 'roleid');

        return !empty(array_intersect($allowed_roles, $my_role_ids));
    }

    /**
     * Retrieves roles and their assignment status for a section.
     *
     * @param section_info|stdClass $section Section object.
     * @param context_course $context Course context.
     * @return array
     */
    public static function get_section_roles_data(section_info|stdClass $section, context_course $context): array {
        global $DB;

        $table = self::get_table_name();
        $activos = $DB->get_fieldset_select(
            $table,
            'roleid',
            'sectionid = ?',
            [$section->id]
        );

        $validroleids = get_roles_for_contextlevels(CONTEXT_COURSE);
        $allroles = get_all_roles();
        $rolesdata = [];

        foreach ($allroles as $role) {
            if (!in_array($role->id, $validroleids)) {
                continue;
            }

            if (!$DB->record_exists('role_capabilities', [
                'roleid' => $role->id,
                'capability' => 'moodle/course:manageactivities',
                'permission' => CAP_ALLOW
            ])) {
                continue;
            }

            $rolesdata[] = [
                'id' => $role->id,
                'name' => role_get_name($role, $context),
                'checked' => in_array($role->id, $activos),
            ];
        }

        return $rolesdata;
    }
}
