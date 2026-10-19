<?php
namespace format_vle\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

class import_filters_form extends \moodleform {

    public function definition() {
        $mform = $this->_form;

        $mform->addElement('header', 'importheader', get_string('course_modules_filters:import_filters', 'format_vle'));

        $mform->addElement('filepicker', 'importfile', get_string('file'), null, [
            'accepted_types' => ['.yaml', '.yml', '.json']
        ]);
        $mform->addRule('importfile', null, 'required', null, 'client');

        $options = [
            'rename'    => get_string('course_modules_filters:conflict_rename', 'format_vle'),
            'overwrite' => get_string('course_modules_filters:conflict_overwrite', 'format_vle'),
            'skip'      => get_string('course_modules_filters:conflict_skip', 'format_vle'),
        ];
        $mform->addElement('select', 'conflictaction', get_string('course_modules_filters:conflict_action', 'format_vle'), $options);
        $mform->setDefault('conflictaction', 'rename');

        $this->add_action_buttons(true, get_string('import'));
    }
}
