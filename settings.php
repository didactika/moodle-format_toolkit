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

/**
 * Settings for format_vle.
 *
 * @package    format_vle
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {

    $settings = new theme_boost_admin_settingspage_tabs(
        'formatsettingvle',
        get_string('pluginname', 'format_vle')
    );

    $roles = array_values(get_all_roles());
    $optionsRoles = array();

    foreach ($roles as $role){
        $optionsRoles[$role->shortname] = $role->shortname;
    }

    $page = new admin_settingpage('format_vle_general', get_string('settingpage:general', 'format_vle'));

    $url = new moodle_url('/admin/course/resetindentation.php', ['format' => 'vle']);
    $link = html_writer::link($url, get_string('resetindentation', 'admin'));

    $name = 'format_vle/indentation';
    $title = new lang_string('setting:indentation', 'format_vle');
    $description = new lang_string('setting:indentation_desc', 'format_vle') . '<br />' . $link;
    $setting = new admin_setting_configcheckbox(
        $name,
        $title,
        $description,
        1
    );

    $page->add($setting);

    $name = 'format_vle/enable_content_rules';
    $title = new lang_string('course_modules_filters:enable_content_rules', 'format_vle');
    $description = new lang_string('course_modules_filters:enable_content_rules_desc', 'format_vle');
    $setting = new admin_setting_configcheckbox($name, $title, $description, 0);
    $page->add($setting);

    $rulesurl = new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php');
    $rulesbutton = html_writer::link($rulesurl, get_string('course_modules_filters:content_rules', 'format_vle'), ['class' => 'btn btn-secondary mt-2']);

    $page->add(new admin_setting_heading(
        'format_vle_rules_shortcut',
        get_string('course_modules_filters:content_rules', 'format_vle'),
        get_string('course_modules_filters:enable_content_rules_desc', 'format_vle') . '<br />' . $rulesbutton
    ));

    $settings->add($page);
}

if ($hassiteconfig) {
    $externalpage = new admin_externalpage(
        'format_vle_massive_section_permissions',
        get_string('settingpage:massive_section_permissions', 'format_vle'),
        new moodle_url('/course/format/vle/settings/massive_section_permissions/massive_section_permissions.php'),
        'moodle/site:config'
    );

    $ADMIN->add('roles', $externalpage);

    $externalpage = new admin_externalpage(
        'format_vle_course_sections_management',
        get_string('settingpage:course_sections_management', 'format_vle'),
        new moodle_url('/course/format/vle/settings/course_sections_management/course_sections_management.php'),
        'moodle/site:config'
    );

    $ADMIN->add('formatsettings', new admin_externalpage(
        'format_vle_content_rules',
        get_string('course_modules_filters:content_rules', 'format_vle'),
        new moodle_url('/course/format/vle/settings/course_modules_filters/manage.php'),
        'moodle/site:config'
    ));
}