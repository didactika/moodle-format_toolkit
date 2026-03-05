<?php
namespace format_vle\form;

defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . '/formslib.php');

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

        // Select action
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

        // Select category
        $allcategories = $this->_customdata['allcategories'];

        $mform->addElement('advcheckbox', 'all_categories', '', get_string('massive_section_permissions:apply_to_all_categories', 'format_vle'));
        $mform->setDefault('all_categories', 1);

        $mform->addElement('autocomplete', 'selected_categories', get_string('massive_section_permissions:specific_categories', 'format_vle'), $allcategories, [
            'multiple' => true,
        ]);

        $mform->hideIf('selected_categories', 'all_categories', 'checked');

        // Select courses
        $allcourses = $this->_customdata['allcourses'];

        $mform->addElement('advcheckbox', 'all_courses', '', get_string('massive_section_permissions:apply_to_all_courses', 'format_vle'));
        $mform->setDefault('all_courses', 1);

        $mform->addElement('autocomplete', 'selected_courses', get_string('massive_section_permissions:specific_courses', 'format_vle'), $allcourses, [
            'multiple' => true,
        ]);

        $mform->hideIf('selected_courses', 'all_courses', 'checked');

        // Select sections
        $mform->addElement(
            'text',
            'section_names_to_apply_permissions',
            get_string('massive_section_permissions:section_names_to_apply_permissions', 'format_vle'),
            ['size' => 30]
        );

        $mform->setType(
            'section_names_to_apply_permissions',
            PARAM_TEXT
        );

        $mform->setDefault(
            'section_names_to_apply_permissions',
            'convocatoria_ordinaria.section'
        );

        $mform->addHelpButton(
            'section_names_to_apply_permissions',
            'massive_section_permissions:section_names_to_apply_permissions',
            'format_vle'
        );

        // Select roles
        global $DB;
        $coursecontext = \context_course::instance(SITEID);

        $roleoptions = get_assignable_roles($coursecontext);

        $mform->addElement(
            'select',
            'roleids',
            get_string('massive_section_permissions:applicable_roles', 'format_vle'),
            $roleoptions
        );
        $mform->getElement('roleids')->setMultiple(true);

        $mform->setType('roleids', PARAM_INT);
        $mform->addRule('roleids', null, 'required', null, 'client');

        $this->add_action_buttons(true, get_string('savechanges'));
    }
}