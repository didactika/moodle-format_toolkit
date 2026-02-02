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
 * Contains the default section controls output class.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_vle\output\courseformat\content\section;

use core_courseformat\output\local\content\section\controlmenu as controlmenu_base;
use core\output\action_menu\subpanel as subpanel;
use core\output\pix_icon;
use action_menu;
use action_menu_link_secondary;
use moodle_url;
use renderable;
use templatable;
use renderer_base;

/**
 * Base class to render a course section menu.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class controlmenu extends controlmenu_base {

    /** @var \core_courseformat\base the course format class */
    protected $format;

    /** @var \section_info the course section class */
    protected $section;

    /**
     * Generate the edit control items of a section.
     *
     * This method must remain public until the final deprecation of section_edit_control_items.
     *
     * @return array of edit control items
     */
    public function section_control_items() {
        return parent::section_control_items();
    }

    /**
     * We override this method to manually inject the subpanel
     * after the core has processed the standard controls.
     */
    public function get_action_menu(\renderer_base $output): ?action_menu {
        $menu = parent::get_action_menu($output);

        if (!$menu) {
            return null;
        }

        $coursecontext = \context_course::instance($this->section->course);
        if (has_capability('format/vle:edit_selected_sections', $coursecontext) || is_siteadmin()) {

            $rolespanel = $this->get_edit_roles_subpanel();

            $menu->add($rolespanel);
        }

        return $menu;
    }

    /**
     * Creates a subpanel containing a list of options.
     */
    protected function get_edit_roles_subpanel(): subpanel {
        global $DB;

        $section = $this->section;
        $context = $this->format->get_context();
        $roles_data = [];

        $activos = $DB->get_fieldset_select('format_vle_section_roles', 'roleid', 'sectionid = ?', [$section->id]);

        $validroleids = get_roles_for_contextlevels(CONTEXT_COURSE);

        $allroles = get_all_roles();

        foreach ($allroles as $role) {
            if (!in_array($role->id, $validroleids)) {
                continue;
            }

            $cap = $DB->get_record('role_capabilities', [
                'roleid' => $role->id,
                'capability' => 'moodle/course:manageactivities',
                'permission' => CAP_ALLOW
            ]);

            if (!$cap) {
                continue;
            }

            $roles_data[] = [
                'name' => role_get_name($role, $context),
                'checked' => in_array($role->id, $activos),
                'id' => $role->id
            ];
        }

        $renderable_items = new role_selector_items($roles_data, $this->section);
        return new subpanel(
            get_string('editsectionroles', 'format_vle'),
            $renderable_items,
            ['class' => 'dropdown-item dropdown-toggle'],
            new pix_icon('i/user', '')
        );
    }
}

class role_selector_items implements \renderable, \templatable {
    public $roles;

    /** @var \section_info the course section class */
    protected $section;

    public function __construct(array $roles, $section) {
        $this->roles = $roles;
        $this->section = $section;
    }

    public function export_for_template(\renderer_base $output) {
        return [
            'roles' => $this->roles,
            'sectionid' => $this->section->id
        ];
    }
}
