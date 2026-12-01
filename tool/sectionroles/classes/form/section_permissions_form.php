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

namespace tool_sectionroles\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Form for massive section permissions management.
 *
 * @package    tool_sectionroles
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class section_permissions_form extends \moodleform {

    public function definition() {
        $mform = $this->_form;

        $mform->addElement('html',
            \html_writer::tag(
                'p',
                get_string('massive_section_permissions:only_vle_courses_apply_info', 'format_vle'),
                ['class' => 'text-muted']
            )
        );

        $mform->addElement(
            'select',
            'permission_action',
            get_string('massive_section_permissions:action_on_permission', 'format_vle'),
            [
                1 => get_string('massive_section_permissions:grant_permission', 'format_vle'),
                0 => get_string('massive_section_permissions:revoke_permission', 'format_vle'),
            ]
        );

        $mform->setType('permission_action', PARAM_INT);
        $mform->addRule('permission_action', null, 'required', null, 'client');

        $allcategories = $this->_customdata['allcategories'];

        $mform->addElement('advcheckbox', 'all_categories', '', get_string('massive_section_permissions:apply_to_all_categories', 'format_vle'));
        $mform->setDefault('all_categories', 1);

        $mform->addElement('autocomplete', 'selected_categories', get_string('massive_section_permissions:specific_categories', 'format_vle'), $allcategories, [
            'multiple' => true,
        ]);

        $mform->hideIf('selected_categories', 'all_categories', 'checked');

        $allcourses = $this->_customdata['allcourses'];

        $mform->addElement('advcheckbox', 'all_courses', '', get_string('massive_section_permissions:apply_to_all_courses', 'format_vle'));
        $mform->setDefault('all_courses', 1);

        $mform->addElement('autocomplete', 'selected_courses', get_string('massive_section_permissions:specific_courses', 'format_vle'), $allcourses, [
            'multiple' => true,
        ]);

        $mform->hideIf('selected_courses', 'all_courses', 'checked');

        $mform->addElement(
            'text',
            'section_names',
            get_string('massive_section_permissions:section_names_to_apply_permissions', 'format_vle')
        );
        $mform->setType('section_names', PARAM_TEXT);
        $mform->addHelpButton('section_names', 'massive_section_permissions:section_names_to_apply_permissions', 'format_vle');
        $mform->addRule('section_names', null, 'required', null, 'client');

        $assignableroles = get_roles_for_contextlevels(CONTEXT_COURSE);
        $allroles = get_all_roles();
        $rolesoptions = [];

        foreach ($allroles as $role) {
            if (in_array($role->id, $assignableroles)) {
                $rolesoptions[$role->id] = role_get_name($role, \context_system::instance());
            }
        }

        $mform->addElement(
            'autocomplete',
            'roles',
            get_string('massive_section_permissions:applicable_roles', 'format_vle'),
            $rolesoptions,
            ['multiple' => true]
        );
        $mform->addRule('roles', null, 'required', null, 'client');

        $this->add_action_buttons(true, get_string('savechanges'));
    }
}

// Backward compatibility class aliases.
class_alias(section_permissions_form::class, \section_roles\form\section_permissions_form::class);
class_alias(section_permissions_form::class, \vlefeature_sectionroles\form\section_permissions_form::class);
