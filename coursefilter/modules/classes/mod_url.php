<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace coursefilter_modules;

use coursefilter_modules\base_filter;
use coursefilter_modules\generic;

defined('MOODLE_INTERNAL') || die();

/**
 * Filter handler specialized for mod_url (URLs, videos, iframes, previews).
 *
 * @package    coursefilter_modules
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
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

            $options = $rule->display_options_arr ?? [];
            $urlopts = $options['url'] ?? [];
            $replacetype = $urlopts['replace_type'] ?? 'preview';
            $ignore_display = !empty($options['ignore_display']);

            $targets = $rule->target_fields_arr ?? [];

            if ($replacetype === 'replace_name') {

                $modify_name = empty($targets) || in_array('name', $targets);
                $modify_desc = in_array('description', $targets);

                if ($modify_name && trim($html) !== '') {
                    $newname = $html;
                    if (@preg_match($regex, $mod->name)) {
                        $newname = preg_replace($regex, $html, $mod->name);
                    }
                    generic::set_new_name($data, $mod, $newname);
                }

                if ($modify_desc) {
                    if (isset($data->text)) {
                        $data->text = preg_replace($regex, $html, $data->text);
                    }
                    if (isset($data->altcontent)) {
                        $data->altcontent = preg_replace($regex, $html, $data->altcontent);
                    }
                }

                $data->modulefilters = (object)[
                    'content' => '',
                    'is_replace_name' => true,
                    'hide_name' => !empty($urlopts['hide_name']),
                    'ignore_display' => $ignore_display
                ];

                return true;
            }

            $align = $urlopts['align'] ?? 'center';
            $width = $urlopts['width'] ?? '100%';

            $alignstyle = match($align) {
                'left' => 'margin-right: auto; text-align: left;',
                'right' => 'margin-left: auto; text-align: right;',
                default => 'margin: 0 auto; text-align: center;'
            };

            $widthstyle = (is_numeric($width)) ? $width . 'px' : $width;

            $output = \html_writer::start_div('vle-filter-container', [
                'style' => "max-width: {$widthstyle}; width: 100%; {$alignstyle}"
            ]);

            if ($replacetype === 'iframe') {
                $output .= \html_writer::start_div('embed-responsive embed-responsive-16by9 my-2');
                $output .= $html;
                $output .= \html_writer::end_div();
            } else {
                $output .= $html;
            }

            $output .= \html_writer::end_div();

            $data->modulefilters = (object)[
                'content' => $output,
                'hide_name' => !empty($urlopts['hide_name']),
                'ignore_display' => $ignore_display
            ];

            return true;
        }

        return false;
    }
}

// Backward compatibility class alias.
class_alias(mod_url::class, 'vlefeature_coursefilters\mod_url');
