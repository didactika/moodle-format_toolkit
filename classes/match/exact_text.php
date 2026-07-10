<?php
namespace format_vle\match;

defined('MOODLE_INTERNAL') || die();

class exact_text extends base_match {

    public static function get_type(): string {
        return 'exact_text';
    }

    public static function get_label(): string {
        return get_string('course_modules_filters:match_type_text', 'format_vle');
    }

    public static function add_form_fields(\MoodleQuickForm $mform) {
    }

    public static function prepare_data_for_db(\stdClass $data): void {
        $data->match_options = '';

        $data->replace_type = 'html';
    }

    public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool {
        if ($mod->modname !== 'label' || empty($rule->match_pattern)) {
            return false;
        }

        $phrase = (string)$rule->match_pattern;

        if (isset($data->altcontent) && stripos($data->altcontent, $phrase) !== false) {
            $data->altcontent = str_ireplace($phrase, $rule->template, $data->altcontent);
        }

        if (isset($data->cmname)) {
            if (is_object($data->cmname) && isset($data->cmname->displayvalue)) {
                $data->cmname->displayvalue = str_ireplace($phrase, $rule->template, $data->cmname->displayvalue);
            } elseif (is_array($data->cmname) && isset($data->cmname['displayvalue'])) {
                $data->cmname['displayvalue'] = str_ireplace($phrase, $rule->template, $data->cmname['displayvalue']);
            }
        }

        return false;
    }
}
