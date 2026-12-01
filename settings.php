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

if ($hassiteconfig) {

    $ADMIN->add('formatsettings', new admin_category(
        'format_vle_category',
        get_string('pluginname', 'format_vle')
    ));

    if ($ADMIN->fulltree) {

        $settings = new theme_boost_admin_settingspage_tabs(
            'formatsettingvle',
            get_string('pluginname', 'format_vle')
        );

        $roles = array_values(get_all_roles());
        $optionsRoles = array();

        foreach ($roles as $role) {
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
        $settings->add($page);
    }
    if (isset($settings) && $settings) {
        $ADMIN->add('format_vle_category', $settings);
    }

    $subpluginspage = new admin_externalpage(
        'format_vle_subplugins',
        get_string('subplugins_overview', 'format_vle'),
        new moodle_url('/course/format/vle/settings/subplugins_management.php'),
        'moodle/site:config'
    );
    $ADMIN->add('format_vle_category', $subpluginspage);

    $strcoursefilters = get_string('feature:coursefilters', 'format_vle');
    $coursefilterpage = new admin_externalpage(
        'tool_coursefilters',
        $strcoursefilters,
        new moodle_url('/course/format/vle/settings/coursefilters.php'),
        'moodle/site:config'
    );
    $ADMIN->add('format_vle_category', $coursefilterpage);
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'coursefilter_manage',
        $strcoursefilters,
        new moodle_url('/course/format/vle/settings/coursefilters.php'),
        'moodle/site:config',
        true
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'coursefilter_modules',
        $strcoursefilters,
        new moodle_url('/course/format/vle/settings/coursefilters.php'),
        'moodle/site:config',
        true
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'vlefeature_coursefilters',
        $strcoursefilters,
        new moodle_url('/course/format/vle/settings/coursefilters.php'),
        'moodle/site:config',
        true
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'format_vle_filters',
        $strcoursefilters,
        new moodle_url('/course/format/vle/settings/coursefilters.php'),
        'moodle/site:config',
        true
    ));

    $strmassive = get_string('settingpage:massive_section_permissions', 'format_vle');
    $strmanagement = get_string('settingpage:course_sections_management', 'format_vle');

    $ADMIN->add('format_vle_category', new admin_externalpage(
        'tool_sectionroles_massive',
        $strmassive,
        new moodle_url('/course/format/vle/settings/massive_section_permissions.php'),
        'moodle/site:config'
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'tool_sectionroles_management',
        $strmanagement,
        new moodle_url('/course/format/vle/settings/course_sections_management.php'),
        'moodle/site:config'
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'section_roles_massive',
        $strmassive,
        new moodle_url('/course/format/vle/settings/massive_section_permissions.php'),
        'moodle/site:config',
        true
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'section_roles_management',
        $strmanagement,
        new moodle_url('/course/format/vle/settings/course_sections_management.php'),
        'moodle/site:config',
        true
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'vlefeature_sectionroles_massive',
        $strmassive,
        new moodle_url('/course/format/vle/settings/massive_section_permissions.php'),
        'moodle/site:config',
        true
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'vlefeature_sectionroles_management',
        $strmanagement,
        new moodle_url('/course/format/vle/settings/course_sections_management.php'),
        'moodle/site:config',
        true
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'format_vle_massive_section_permissions',
        $strmassive,
        new moodle_url('/course/format/vle/settings/massive_section_permissions.php'),
        'moodle/site:config',
        true
    ));
    $ADMIN->add('format_vle_category', new admin_externalpage(
        'format_vle_course_sections_management',
        $strmanagement,
        new moodle_url('/course/format/vle/settings/course_sections_management.php'),
        'moodle/site:config',
        true
    ));

    require_once(__DIR__ . '/classes/features/feature_base.php');
    require_once(__DIR__ . '/classes/features/feature_manager.php');
    \format_vle\features\feature_manager::register_autoloader();

    foreach (\format_vle\features\feature_manager::get_all_subplugins() as $component => $sub) {
        $settingsfile = "{$sub->dir}/settings.php";
        if (file_exists($settingsfile)) {
            include($settingsfile);
        }
    }

    $settings = null;
}
