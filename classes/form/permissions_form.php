<?php
namespace format_vle\form;

defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . '/formslib.php');

class permissions_form extends \moodleform {

// En permissions_form.php
    public function definition() {
        $mform = $this->_form;
        $allcourses = $this->_customdata['allcourses'];

        $mform->addElement('advcheckbox', 'all_courses', '', 'Aplicar a todos los cursos');

        $mform->addElement('autocomplete', 'selected_courses', 'Cursos específicos', $allcourses, [
            'multiple' => true,
        ]);

        $mform->disabledIf('selected_courses', 'all_courses', 'checked');

        $this->add_action_buttons(true, 'Guardar');
    }
}