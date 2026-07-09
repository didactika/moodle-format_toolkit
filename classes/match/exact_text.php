<?php
namespace format_vle\match;

defined('MOODLE_INTERNAL') || die();

class exact_text extends base_match {

    public static function get_type(): string {
        return 'exact_text';
    }

    public static function get_label(): string {
        return get_string('match_type_text', 'format_vle');
    }

    public static function add_form_fields(\MoodleQuickForm $mform) {
    }

    public static function prepare_data_for_db(\stdClass $data): void {
        $data->match_options = '';
    }

    public static function execute(string $input, \stdClass $rule): ?string {
        if (strpos($input, $rule->match_pattern) === false) {
            return null;
        }
        return str_replace($rule->match_pattern, $rule->template, $input);
    }
}