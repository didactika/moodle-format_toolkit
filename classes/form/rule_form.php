<?php
namespace format_vle\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

class rule_form extends \moodleform {

    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('header', 'general', get_string('course_modules_filters:rule_geometry', 'format_vle'));

        $mform->addElement('text', 'name', get_string('course_modules_filters:rule_name', 'format_vle'), ['size' => '50']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('required'), 'required', null, 'client');

        $matchoptions = [];
        foreach (\format_vle\match\base_match::get_all_types() as $class) {
            $matchoptions[$class::get_type()] = $class::get_label();
        }
        $mform->addElement('select', 'match_type', get_string('course_modules_filters:rule_match_type', 'format_vle'), $matchoptions);
        $mform->setDefault('match_type', \format_vle\match\url_query::get_type());

        $mform->addElement('text', 'match_pattern', get_string('course_modules_filters:rule_match_pattern', 'format_vle'), ['size' => '60']);
        $mform->setType('match_pattern', PARAM_RAW);
        $mform->addHelpButton('match_pattern', 'course_modules_filters:rule_match_pattern', 'format_vle');
        $mform->addRule('match_pattern', get_string('required'), 'required', null, 'client');

        foreach (\format_vle\match\base_match::get_all_types() as $class) {
            $class::add_form_fields($mform);
        }

        $replaceoptions = [
            'preview' => get_string('course_modules_filters:type_preview', 'format_vle'),
            'html'   => get_string('course_modules_filters:type_html', 'format_vle'),
            'iframe'  => get_string('course_modules_filters:type_iframe_embed', 'format_vle'),
        ];
        $mform->addElement('select', 'replace_type', get_string('course_modules_filters:rule_replace_type', 'format_vle'), $replaceoptions);
        $mform->setDefault('replace_type', 'preview');

        $mform->hideIf('replace_type', 'match_type', 'eq', \format_vle\match\exact_text::get_type());

        $mform->addElement('textarea', 'template', get_string('course_modules_filters:rule_template', 'format_vle'), ['rows' => 4, 'cols' => 60]);
        $mform->setType('template', PARAM_RAW);
        $mform->addHelpButton('template', 'course_modules_filters:rule_template', 'format_vle');
        $mform->addRule('template', get_string('required'), 'required', null, 'client');

        $mform->addElement('advcheckbox', 'status', get_string('course_modules_filters:rule_status', 'format_vle'), get_string('active', 'core'));
        $mform->setDefault('status', 1);

        $this->add_action_buttons(true, get_string('savechanges'));
    }
}
