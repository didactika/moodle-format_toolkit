<?php
namespace format_vle\course_filters;

defined('MOODLE_INTERNAL') || die();

class exact_text extends base_filter {

    public static function get_type(): string {
        return 'exact_text';
    }

    public static function get_label(): string {
        return get_string('course_modules_filters:match_type_text', 'format_vle');
    }

    public static function add_form_fields(\MoodleQuickForm $mform) {
    }

    public static function prepare_data_for_db(\stdClass $data): void {
        $data->display_options = null;

        $data->replace_type = 'html';
    }

    public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool {
        if (empty($rule->match_pattern)) {
            return false;
        }

        $regex = '#' . str_replace('#', '\#', $rule->match_pattern) . '#iu';

        $replacer = function($matches) use ($rule) {
            $html = $rule->template;
            foreach ($matches as $key => $value) {
                $html = str_replace('{' . $key . '}', $value, $html);
                $html = str_replace('$' . $key, $value, $html);
            }
            return $html;
        };

        if (!empty($data->altcontent)) {
            $processed_content = @preg_replace_callback($regex, $replacer, $data->altcontent, -1, $count);
            if ($processed_content !== null && $count > 0) {
                $data->altcontent = $processed_content;
            }
        }

        if (isset($data->cmname)) {
            if (is_object($data->cmname) && !empty($data->cmname->displayvalue)) {
                $processed_name = @preg_replace_callback($regex, $replacer, $data->cmname->displayvalue, -1, $count);
                if ($processed_name !== null && $count > 0) {
                    $data->cmname->displayvalue = $processed_name;
                }
            } elseif (is_array($data->cmname) && !empty($data->cmname['displayvalue'])) {
                $processed_name = @preg_replace_callback($regex, $replacer, $data->cmname['displayvalue'], -1, $count);
                if ($processed_name !== null && $count > 0) {
                    $data->cmname['displayvalue'] = $processed_name;
                }
            }
        }

        return false;
    }
}
