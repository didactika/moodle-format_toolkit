<?php
namespace format_vle\form;

defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . '/formslib.php');

class section_permissions_form extends \moodleform {

    public function definition() {
        $mform = $this->_form;

        // Select action
        $mform->addElement(
            'select',
            'permission_action',
            'Acción sobre los permisos',
            [
                1 => 'Conceder permiso',
                0 => 'Revocar permiso'
            ]
        );

        $mform->setType('permission_action', PARAM_INT);
        $mform->addRule('permission_action', null, 'required', null, 'client');

        // Select courses
        $allcourses = $this->_customdata['allcourses'];

        $mform->addElement('advcheckbox', 'all_courses', '', 'Aplicar a todos los cursos que usan el formato VLE');
        $mform->setDefault('all_courses', 1);

        $mform->addElement('autocomplete', 'selected_courses', 'Cursos específicos', $allcourses, [
            'multiple' => true,
        ]);

        $mform->hideIf('selected_courses', 'all_courses', 'checked');

        // Select sections
        $mform->addElement(
            'text',
            'section_names_to_apply_permissions',
            get_string('setting:section_names_to_apply_permissions', 'format_vle'),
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
            'aaaaaaaa',
            'format_vle'
        );

        // Select roles
        $context = \context_system::instance();

        $validroleids = get_roles_for_contextlevels(CONTEXT_COURSE);
        $allroles = get_all_roles();

        $roleoptions = [];
        foreach ($allroles as $role) {
            if (!in_array($role->id, $validroleids)) {
                continue;
            }
            $roleoptions[$role->id] = role_get_name($role, $context);
        }

        $mform->addElement(
            'select',
            'roleids',
            'Roles aplicables',
            $roleoptions
        );
        $mform->getElement('roleids')->setMultiple(true);

        $mform->setType('roleids', PARAM_INT);
        $mform->addRule('roleids', null, 'required', null, 'client');

        $this->add_action_buttons(true, 'Guardar');
    }
}