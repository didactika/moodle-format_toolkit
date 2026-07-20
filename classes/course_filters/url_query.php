<?php
namespace format_vle\course_filters;

defined('MOODLE_INTERNAL') || die();

class url_query extends base_filter {

    /** @var array Cache to store the URLs of loaded courses and avoid duplicate queries */
    private static $urlcache = [];

    public static function get_type(): string {
        return 'url_query';
    }

    public static function get_label(): string {
        return get_string('course_modules_filters:match_type_url', 'format_vle');
    }

    public static function add_form_fields(\MoodleQuickForm $mform) {
        $mform->addElement('advcheckbox', 'hide_name', get_string('course_modules_filters:hide_name', 'format_vle'), get_string('course_modules_filters:hide_name_desc', 'format_vle'));
        $mform->setDefault('hide_name', 0);
        $mform->hideIf('hide_name', 'match_type', 'neq', self::get_type());

        $alignoptions = [
            'left'   => get_string('left', 'core_editor'),
            'center' => get_string('course_modules_filters:align_center', 'format_vle'),
            'right'  => get_string('right', 'core_editor'),
        ];
        $mform->addElement('select', 'align', get_string('course_modules_filters:align', 'format_vle'), $alignoptions);
        $mform->setDefault('align', 'center');
        $mform->hideIf('align', 'match_type', 'neq', self::get_type());

        $mform->addElement('text', 'width', get_string('course_modules_filters:width', 'format_vle'));
        $mform->setType('width', PARAM_TEXT);
        $mform->setDefault('width', '320px');
        $mform->addHelpButton('width', 'course_modules_filters:width', 'format_vle');
        $mform->hideIf('width', 'match_type', 'neq', self::get_type());
    }

    public static function prepare_data_for_db(\stdClass $data): void {
        $options = [
            'hide_name' => !empty($data->hide_name) ? 1 : 0,
            'align' => !empty($data->align) ? $data->align : 'center',
            'width' => !empty($data->width) ? $data->width : '320px',
        ];
        $data->display_options = json_encode($options);

        unset($data->hide_name);
        unset($data->align);
        unset($data->width);

        if (!isset($data->replace_type) || !in_array($data->replace_type, ['preview', 'html', 'iframe'])) {
            $data->replace_type = 'preview';
        }
    }

    public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool {
        global $DB;

        if ($mod->modname !== 'url' || empty($rule->match_pattern)) {
            return false;
        }

        $courseid = $mod->course;

        if (!isset(self::$urlcache[$courseid])) {
            self::$urlcache[$courseid] = [];

            $urls = $DB->get_records('url', ['course' => $courseid], '', 'id, externalurl');
            if ($urls) {
                foreach ($urls as $urlrecord) {
                    self::$urlcache[$courseid][$urlrecord->id] = $urlrecord->externalurl;
                }
            }
        }

        $externalurl = self::$urlcache[$courseid][$mod->instance] ?? '';

        if (empty($externalurl)) {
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

            $options = @json_decode($rule->display_options, true) ?: [];

            $align = !empty($options['align']) ? $options['align'] : 'center';
            $margin = 'margin-left: auto; margin-right: auto;';
            if ($align === 'left') {
                $margin = 'margin-left: 0; margin-right: auto;';
            } else if ($align === 'right') {
                $margin = 'margin-left: auto; margin-right: 0;';
            }

            $width = !empty($options['width']) ? $options['width'] : '320px';

            $data->modulefilters = (object)[
                'content'    => $html,
                'is_preview' => ($rule->replace_type === 'preview'),
                'is_html'    => ($rule->replace_type === 'html'),
                'is_iframe'  => ($rule->replace_type === 'iframe'),
                'hide_name'  => !empty($options['hide_name']),
                'width'  => $width,
                'margin' => $margin
            ];

            return true;
        }

        return false;
    }
}
