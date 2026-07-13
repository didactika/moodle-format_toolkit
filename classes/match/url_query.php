<?php
namespace format_vle\match;

defined('MOODLE_INTERNAL') || die();

class url_query extends base_match {

    public static function get_type(): string {
        return 'url_query';
    }

    public static function get_label(): string {
        return get_string('course_modules_filters:match_type_url', 'format_vle');
    }

    public static function add_form_fields(\MoodleQuickForm $mform) {
        $mform->addElement('text', 'match_options', get_string('course_modules_filters:rule_match_options', 'format_vle'), ['size' => '40']);
        $mform->setType('match_options', PARAM_TAGLIST);
        $mform->addHelpButton('match_options', 'course_modules_filters:rule_match_options', 'format_vle');

        $mform->hideIf('match_options', 'match_type', 'neq', self::get_type());
    }

    public static function prepare_data_for_db(\stdClass $data): void {
        $data->match_options = isset($data->match_options) ? trim($data->match_options) : '';

        if (!isset($data->replace_type) || !in_array($data->replace_type, ['preview', 'html', 'iframe'])) {
            $data->replace_type = 'preview';
        }
    }

    public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool {
        global $DB;

        if ($mod->modname !== 'url') {
            return false;
        }

        $externalurl = $DB->get_field('url', 'externalurl', ['id' => $mod->instance]);
        if (!$externalurl || strpos($externalurl, $rule->match_pattern) === false) {
            return false;
        }

        $urlparts = parse_url($externalurl);
        $params = [];
        if (!empty($urlparts['query'])) {
            parse_str($urlparts['query'], $params);
        }

        $allowedparams = !empty($rule->match_options) ? explode(',', $rule->match_options) : [];
        $allowedparams = array_map('trim', $allowedparams);

        $html = $rule->template;
        foreach ($allowedparams as $param) {
            $value = isset($params[$param]) ? s($params[$param]) : '';
            $html = str_replace('{' . $param . '}', $value, $html);
        }

        $data->vle_replacement = (object)[
            'content'    => $html,
            'is_preview' => ($rule->replace_type === 'preview'),
            'is_html'    => ($rule->replace_type === 'html'),
            'is_iframe'  => ($rule->replace_type === 'iframe')
        ];

        return true;
    }
}
