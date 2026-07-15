<?php
namespace format_vle\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

class rule_form extends \moodleform {

    protected function definition() {
        global $PAGE;

        $mform = $this->_form;

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('header', 'general', get_string('course_modules_filters:rule_geometry', 'format_vle'));

        $mform->addElement('text', 'name', get_string('course_modules_filters:rule_name', 'format_vle'), ['size' => '50']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('required'), 'required', null, 'client');

        $matchoptions = [];
        foreach (\format_vle\cm_filter\base_filter::get_all_types() as $class) {
            $matchoptions[$class::get_type()] = $class::get_label();
        }
        $mform->addElement('select', 'match_type', get_string('course_modules_filters:rule_match_type', 'format_vle'), $matchoptions);
        $mform->setDefault('match_type', \format_vle\cm_filter\url_query::get_type());

        $mform->addElement('text', 'match_pattern', get_string('course_modules_filters:rule_match_pattern', 'format_vle'), ['size' => '60']);
        $mform->setType('match_pattern', PARAM_RAW);
        $mform->addHelpButton('match_pattern', 'course_modules_filters:rule_match_pattern', 'format_vle');
        $mform->addRule('match_pattern', get_string('required'), 'required', null, 'client');

        foreach (\format_vle\cm_filter\base_filter::get_all_types() as $class) {
            $class::add_form_fields($mform);
        }

        $replaceoptions = [
            'preview' => get_string('course_modules_filters:type_preview', 'format_vle'),
            'html'   => get_string('course_modules_filters:type_html', 'format_vle'),
            'iframe'  => get_string('course_modules_filters:type_iframe_embed', 'format_vle'),
        ];
        $mform->addElement('select', 'replace_type', get_string('course_modules_filters:rule_replace_type', 'format_vle'), $replaceoptions);
        $mform->setDefault('replace_type', 'preview');

        $mform->hideIf('replace_type', 'match_type', 'eq', \format_vle\cm_filter\exact_text::get_type());

        $mform->addElement('textarea', 'template', get_string('course_modules_filters:rule_template', 'format_vle'), ['rows' => 4, 'cols' => 60]);
        $mform->setType('template', PARAM_RAW);
        $mform->addHelpButton('template', 'course_modules_filters:rule_template', 'format_vle');
        $mform->addRule('template', get_string('required'), 'required', null, 'client');

        $mform->addElement('advcheckbox', 'status', get_string('course_modules_filters:rule_status', 'format_vle'), get_string('active', 'core'));
        $mform->setDefault('status', 1);


        $mform->addElement('header', 'test_header', get_string('course_modules_filters:test_header', 'format_vle'));
        $mform->addElement('static', 'test_desc', '', get_string('course_modules_filters:test_desc', 'format_vle'));

        $mform->addElement('text', 'test_input', get_string('course_modules_filters:test_input', 'format_vle'), ['id' => 'vle_test_input', 'class' => 'form-control']);
        $mform->setType('test_input', PARAM_RAW);

        $previewhtml = '
        <div style="margin-top: 50px; background: #f8f9fa; border: 1px solid #dee2e6; padding: 15px; border-radius: 4px; font-family: monospace; min-height: 50px; white-space: pre-wrap; word-break: break-all;" id="vle_live_preview">
            <span style="color: #6c757d;">' . get_string('course_modules_filters:test_initial', 'format_vle') . '</span>
        </div>';
        $mform->addElement('html', $previewhtml);

        $str_waiting = addslashes(get_string('course_modules_filters:test_waiting', 'format_vle'));
        $str_success = addslashes(get_string('course_modules_filters:test_success', 'format_vle'));
        $str_nomatch = addslashes(get_string('course_modules_filters:test_nomatch', 'format_vle'));
        $str_error   = addslashes(get_string('course_modules_filters:test_error', 'format_vle'));
        $str_warn    = addslashes(get_string('course_modules_filters:test_warn', 'format_vle'));

        $js = <<<EOF
require(['jquery'], function($) {
    $(document).ready(function() {
        const inputPattern = document.querySelector('input[name*="pattern"]');
        const inputTemplate = document.querySelector('textarea[name*="template"], input[name*="template"]');
        const inputTest = document.getElementById('vle_test_input');
        const previewBox = document.getElementById('vle_live_preview');

        if (!inputPattern || !inputTemplate || !inputTest || !previewBox) {
            console.warn('{$str_warn}');
            return;
        }

        function updatePreview() {
            const patternStr = inputPattern.value.trim();
            const templateStr = inputTemplate.value;
            const testStr = inputTest.value.trim();

            if (!patternStr || !testStr) {
                previewBox.innerHTML = '<span style="color: #6c757d;">{$str_waiting}</span>';
                return;
            }

            try {
                const jsPattern = patternStr.replace(/\(\?P</g, '(?<'); 
                
                const regex = new RegExp(jsPattern, 'i');
                const match = testStr.match(regex);

                if (match) {
                    let result = templateStr;
                    
                    if (match.groups) {
                        for (const [key, value] of Object.entries(match.groups)) {
                            result = result.replaceAll('{' + key + '}', value || '');
                            result = result.replaceAll('$' + key, value || '');
                        }
                    }
                    
                    match.forEach((val, index) => {
                        if (val !== undefined) {
                            result = result.replaceAll('{' + index + '}', val);
                            result = result.replaceAll('$' + index, val);
                        }
                    });

                    const escapeHTML = (str) => str.replace(/[&<>'"]/g, 
                        tag => ({
                            '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
                        }[tag] || tag)
                    );
                    
                    previewBox.innerHTML = '<strong style="color: #28a745;">{$str_success}</strong><br><br>' + escapeHTML(result);
                } else {
                    previewBox.innerHTML = '<span style="color: #dc3545;">{$str_nomatch}</span>';
                }
            } catch (e) {
                previewBox.innerHTML = '<span style="color: #dc3545;">{$str_error} ' + e.message + '</span>';
            }
        }

        inputPattern.addEventListener('input', updatePreview);
        inputTemplate.addEventListener('input', updatePreview);
        inputTest.addEventListener('input', updatePreview);
        
        updatePreview();
    });
});
EOF;

        $PAGE->requires->js_amd_inline($js);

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
}
