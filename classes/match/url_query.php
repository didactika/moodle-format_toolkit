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
    }

    public static function prepare_data_for_db(\stdClass $data): void {
        $data->match_options = '';

        if (!isset($data->replace_type) || !in_array($data->replace_type, ['preview', 'html', 'iframe'])) {
            $data->replace_type = 'preview';
        }
    }

    public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool {
        global $DB;

        if ($mod->modname !== 'url' || empty($rule->match_pattern)) {
            return false;
        }

        $externalurl = $DB->get_field('url', 'externalurl', ['id' => $mod->instance]);
        if (empty($externalurl) || !is_string($externalurl)) {
            return false;
        }

        $regex = '#' . str_replace('#', '\#', $rule->match_pattern) . '#iu';

        if (@preg_match($regex, $externalurl, $matches)) {

            $html = $rule->template;

            foreach ($matches as $key => $value) {
                $safevalue = s($value);
                $html = str_replace('{' . $key . '}', $safevalue, $html);
                $html = str_replace('$' . $key, $safevalue, $html);
            }

            $data->vle_replacement = (object)[
                'content'    => $html,
                'is_preview' => ($rule->replace_type === 'preview'),
                'is_html'    => ($rule->replace_type === 'html'),
                'is_iframe'  => ($rule->replace_type === 'iframe')
            ];

            return true;
        }

        return false;
    }
}
