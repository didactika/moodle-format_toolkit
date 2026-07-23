<?php
namespace format_vle\course_filters;

defined('MOODLE_INTERNAL') || die();

class mod_url extends base_filter {

    /** @var array Cache to store the URLs of loaded courses and avoid duplicate queries */
    private static $urlcache = [];

    public static function get_module_name(): string {
        return 'url';
    }

    public static function add_form_fields(\MoodleQuickForm $mform): void {
        $mform->addElement('header', 'url_options', get_string('course_modules_filters:url_options', 'format_vle'));

        $replaceoptions = [
            'preview'      => get_string('course_modules_filters:type_preview', 'format_vle'),
            'html'         => get_string('course_modules_filters:type_html', 'format_vle'),
            'iframe'       => get_string('course_modules_filters:type_iframe_embed', 'format_vle'),
            'replace_name' => get_string('course_modules_filters:type_replace_name', 'format_vle'),
        ];
        $mform->addElement('select', 'url_replace_type', get_string('course_modules_filters:filter_replace_type', 'format_vle'), $replaceoptions);
        $mform->setDefault('url_replace_type', 'preview');

        $mform->addElement('advcheckbox', 'url_hide_name', get_string('course_modules_filters:hide_name', 'format_vle'));
        $mform->setDefault('url_hide_name', 0);

        $alignoptions = [
            'left'   => get_string('left', 'core_editor'),
            'center' => get_string('course_modules_filters:align_center', 'format_vle'),
            'right'  => get_string('right', 'core_editor'),
        ];
        $mform->addElement('select', 'url_align', get_string('course_modules_filters:align', 'format_vle'), $alignoptions);
        $mform->setDefault('url_align', 'center');

        $mform->addElement('text', 'url_width', get_string('course_modules_filters:width', 'format_vle'));
        $mform->setType('url_width', PARAM_TEXT);
        $mform->setDefault('url_width', '100%');
    }

    public static function prepare_data_for_db(\stdClass $data, array &$displayoptions): void {
        $modules = $data->target_modules_array ?? [];

        if (in_array('url', $modules)) {
            $displayoptions['url'] = [
                'replace_type' => $data->url_replace_type ?? 'preview',
                'hide_name'    => !empty($data->url_hide_name) ? 1 : 0,
                'align'        => $data->url_align ?? 'center',
                'width'        => $data->url_width ?? '100%',
            ];
        }

        unset($data->url_replace_type, $data->url_hide_name, $data->url_align, $data->url_width);
    }

    public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool {
        global $DB;
        if (empty($rule->match_pattern)) return false;

        $courseid = $mod->course;

        if (!isset(self::$urlcache[$courseid])) {
            self::$urlcache[$courseid] = [];
            if ($urls = $DB->get_records('url', ['course' => $courseid], '', 'id, externalurl')) {
                foreach ($urls as $u) self::$urlcache[$courseid][$u->id] = $u->externalurl;
            }
        }

        $externalurl = self::$urlcache[$courseid][$mod->instance] ?? '';
        if (empty($externalurl)) return false;

        $regex = '#' . str_replace('#', '\#', $rule->match_pattern) . '#iu';

        if (@preg_match($regex, $externalurl, $matches)) {

            $html = $rule->template;

            foreach ($matches as $key => $value) {
                $html = str_replace(['{' . $key . '}', '$' . $key], s($value), $html);
            }

            $options = json_decode($rule->display_options, true) ?: [];
            $urlopts = $options['url'] ?? [];
            $replacetype = $urlopts['replace_type'] ?? 'preview';
            $ignore_display = !empty($options['ignore_display']);

            $targets = json_decode($rule->target_fields, true) ?: [];

            if ($replacetype === 'replace_name') {

                $modify_name = empty($targets) || in_array('name', $targets);
                $modify_desc = in_array('description', $targets);

                if ($modify_name) {
                    $newname = $html;
                    if (@preg_match($regex, $mod->name)) {
                        $newname = preg_replace($regex, $html, $mod->name);
                    }

                    if (class_exists('\format_vle\course_filters\generic')) {
                        \format_vle\course_filters\generic::set_new_name($data, $mod, $newname);
                    }

                    if (method_exists($mod, 'set_name')) {
                        $mod->set_name($newname);
                    }
                }

                if ($modify_desc) {
                    if (isset($data->text)) {
                        if (@preg_match($regex, $data->text)) {
                            $data->text = preg_replace($regex, $html, $data->text);
                        } else {
                            $data->text = $html;
                        }
                    }
                    if (isset($data->altcontent)) {
                        if (@preg_match($regex, $data->altcontent)) {
                            $data->altcontent = preg_replace($regex, $html, $data->altcontent);
                        } else {
                            $data->altcontent = $html;
                        }
                    }
                }

                $data->modulefilters = (object)[
                    'content'         => '',
                    'is_replace_name' => true,
                    'is_preview'      => false,
                    'is_html'         => false,
                    'is_iframe'       => false,
                    'hide_name'       => false,
                    'width'           => '100%',
                    'margin'          => '',
                    'ignore_display'  => $ignore_display,
                ];
                return true;
            }

            $align = $urlopts['align'] ?? 'center';
            $margin = ($align === 'left') ? 'margin-left: 0; margin-right: auto;' : (($align === 'right') ? 'margin-left: auto; margin-right: 0;' : 'margin-left: auto; margin-right: auto;');

            $data->modulefilters = (object)[
                'content'    => $html,
                'is_preview' => $replacetype === 'preview',
                'is_html'    => $replacetype === 'html',
                'is_iframe'  => $replacetype === 'iframe',
                'hide_name'  => !empty($urlopts['hide_name']),
                'width'      => $urlopts['width'] ?? '100%',
                'margin'     => $margin,
                'ignore_display' => $ignore_display,
            ];

            return true;
        }

        return false;
    }
}
