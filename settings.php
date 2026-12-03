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
 * Settings for format_toolkit.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $ADMIN->add('formatsettings', new admin_category(
        'format_toolkit_category',
        get_string('pluginname', 'format_toolkit')
    ));

    if ($ADMIN->fulltree) {
        $settings = new theme_boost_admin_settingspage_tabs(
            'formatsettingtoolkit',
            get_string('pluginname', 'format_toolkit')
        );

        $page = new admin_settingpage('format_toolkit_general', get_string('settingpage:general', 'format_toolkit'));

        $url = new moodle_url('/admin/course/resetindentation.php', ['format' => 'toolkit']);
        $link = html_writer::link($url, get_string('resetindentation', 'admin'));

        $name = 'format_toolkit/indentation';
        $title = new lang_string('setting:indentation', 'format_toolkit');
        $description = new lang_string('setting:indentation_desc', 'format_toolkit') . '<br />' . $link;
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
        $ADMIN->add('format_toolkit_category', $settings);
    }

    $subpluginspage = new admin_externalpage(
        'format_toolkit_subplugins',
        get_string('subplugins_overview', 'format_toolkit'),
        new moodle_url('/course/format/toolkit/settings/subplugins_management.php'),
        'moodle/site:config'
    );
    $ADMIN->add('format_toolkit_category', $subpluginspage);

    $roleviewspage = new admin_externalpage(
        'format_toolkit_role_views',
        get_string('role_views_settings', 'format_toolkit'),
        new moodle_url('/course/format/toolkit/settings/role_views_settings.php'),
        'moodle/site:config'
    );
    $ADMIN->add('format_toolkit_category', $roleviewspage);

    require_once(__DIR__ . '/classes/features/feature_base.php');
    require_once(__DIR__ . '/classes/features/feature_manager.php');
    \format_toolkit\features\feature_manager::register_autoloader();

    foreach (\format_toolkit\features\feature_manager::get_all_subplugins() as $component => $sub) {
        $settingsfile = "{$sub->dir}/settings.php";
        if (file_exists($settingsfile)) {
            include($settingsfile);
        }
    }

    $settings = null;
}
