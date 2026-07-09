<?php
namespace format_vle\match;

defined('MOODLE_INTERNAL') || die();

class url_query extends base_match {

    public static function get_type(): string {
        return 'url_query';
    }

    public static function get_label(): string {
        return get_string('match_type_url', 'format_vle');
    }

    public static function add_form_fields(\MoodleQuickForm $mform) {
        $mform->addElement('text', 'match_options', get_string('rule_match_options', 'format_vle'), ['size' => '40']);
        $mform->setType('match_options', PARAM_TAGLIST);
        $mform->addHelpButton('match_options', 'rule_match_options', 'format_vle');

        $mform->hideIf('match_options', 'match_type', 'neq', self::get_type());
    }

    public static function prepare_data_for_db(\stdClass $data): void {
        if (isset($data->match_options)) {
            $data->match_options = trim($data->match_options);
        }
    }

    public static function execute(string $input, \stdClass $rule): ?string {
        if (strpos($input, $rule->match_pattern) === false) {
            return null;
        }

        $urlparts = parse_url($input);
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

        return $html;
    }
}