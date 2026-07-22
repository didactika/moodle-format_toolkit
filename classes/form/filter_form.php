<?php
namespace format_vle\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

class filter_form extends \moodleform {

    protected function definition() {
        global $PAGE, $DB;

        $mform = $this->_form;

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('header', 'general', get_string('course_modules_filters:filter_configuration', 'format_vle'));

        $mform->addElement('text', 'name', get_string('course_modules_filters:filter_name', 'format_vle'), ['size' => '50']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('required'), 'required', null, 'client');

        $mform->addElement('text', 'match_pattern', get_string('course_modules_filters:filter_match_pattern', 'format_vle'), ['size' => '60']);
        $mform->setType('match_pattern', PARAM_RAW);
        $mform->addHelpButton('match_pattern', 'course_modules_filters:filter_match_pattern', 'format_vle');
        $mform->addRule('match_pattern', get_string('required'), 'required', null, 'client');

        $allmodules = $DB->get_records_menu('modules', ['visible' => 1], 'name ASC', 'name, name');
        $moduleoptions = [];
        foreach ($allmodules as $modname => $unused) {
            $moduleoptions[$modname] = get_string('modulename', 'mod_' . $modname);
        }
        $mform->addElement('select', 'target_modules', get_string('course_modules_filters:target_modules', 'format_vle'), $moduleoptions);
        $mform->getElement('target_modules')->setMultiple(true);

        $fieldoptions = [
            'name'        => get_string('name', 'core'),
            'description' => get_string('description', 'core'),
        ];
        $mform->addElement('select', 'target_fields', get_string('course_modules_filters:target_fields', 'format_vle'), $fieldoptions);
        $mform->getElement('target_fields')->setMultiple(true);
        $mform->setDefault('target_fields', ['name', 'description']);

        $mform->addElement('textarea', 'template', get_string('course_modules_filters:filter_template', 'format_vle'), ['rows' => 4, 'cols' => 60]);
        $mform->setType('template', PARAM_RAW);
        $mform->addHelpButton('template', 'course_modules_filters:filter_template', 'format_vle');
        $mform->addRule('template', get_string('required'), 'required', null, 'client');

        $mform->addElement('advcheckbox', 'status', get_string('course_modules_filters:filter_status', 'format_vle'), get_string('active', 'core'));
        $mform->setDefault('status', 1);

        $registeredhandlers = \format_vle\course_filters\base_filter::get_registered_handlers();
        foreach ($registeredhandlers as $handlerclass) {
            $handlerclass::add_form_fields($mform);
        }

        $mform->addElement('header', 'test_header', get_string('course_modules_filters:test_header', 'format_vle'));
        $mform->addElement('static', 'test_desc', '', get_string('course_modules_filters:test_desc', 'format_vle'));
        $mform->addElement('text', 'test_input', get_string('course_modules_filters:test_input', 'format_vle'), ['size' => 60]);
        $mform->setType('test_input', PARAM_RAW);

        $previewhtml = '<div style="margin-top: 15px; background: #f8f9fa; border: 1px solid #dee2e6; padding: 15px; border-radius: 4px; font-family: monospace; min-height: 50px; white-space: pre-wrap; word-break: break-all;" id="vle_live_preview"><span style="color: #6c757d;">' . get_string('course_modules_filters:test_initial', 'format_vle') . '</span></div>';
        $mform->addElement('html', $previewhtml);

        $togglejs = "
        require(['jquery'], function($) {
            function toggleModuleSections() {
                var selected = $('#id_target_modules').val() || [];
                
                $('fieldset[id$=\"_options\"]').hide();
                
                selected.forEach(function(modname) {
                    $('#id_' + modname + '_options').show();
                });
            }

            $('#id_target_modules').on('change', toggleModuleSections);
            setTimeout(toggleModuleSections, 100);
        });
        ";
        $PAGE->requires->js_amd_inline($togglejs);

        $this->add_action_buttons(true, get_string('savechanges'));
    }

    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if (!empty($data['match_pattern'])) {
            $testregex = '#' . str_replace('#', '\#', $data['match_pattern']) . '#iu';

            if (@preg_match($testregex, '') === false) {
                $errors['match_pattern'] = get_string('course_modules_filters:invalidregex', 'format_vle');
            }
        }

        return $errors;
    }

    public function get_data() {
        $data = parent::get_data();
        if ($data) {
            $targetmodules = !empty($data->target_modules) && is_array($data->target_modules) ? array_values($data->target_modules) : [];
            $data->target_modules = !empty($targetmodules) ? json_encode($targetmodules) : null;

            if (!empty($data->target_fields) && is_array($data->target_fields)) {
                $data->target_fields = json_encode(array_values($data->target_fields));
            } else {
                $data->target_fields = null;
            }

            $displayoptions = [];
            $registeredhandlers = \format_vle\course_filters\base_filter::get_registered_handlers();

            $data->target_modules_array = $targetmodules;

            foreach ($registeredhandlers as $handlerclass) {
                $handlerclass::prepare_data_for_db($data, $displayoptions);
            }

            unset($data->target_modules_array);
            $data->display_options = !empty($displayoptions) ? json_encode($displayoptions) : null;
        }
        return $data;
    }
}
