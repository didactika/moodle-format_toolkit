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

    $settings->add($page);

    $page = new admin_settingpage('format_vle_views', get_string('settingpage:views', 'format_vle'));

    $standardViewDefaultRoles = ['manager'];
    $name = 'format_vle/standard_view_allowed_role';
    $title = get_string('setting:standard_view_allowed_role', 'format_vle');
    $description = get_string('setting:standard_view_allowed_role_desc', 'format_vle');
    $setting = new admin_setting_configmultiselect(
        $name,
        $title,
        $description,
        $standardViewDefaultRoles,
        $optionsRoles
    );
    $page->add($setting);

    $groupNameDefaultRoles = ['teacher', 'editingteacher'];
    $name = 'format_vle/group_name_view_allowed_role';
    $title = get_string('setting:group_name_view_allowed_role', 'format_vle');
    $description = get_string('setting:group_name_view_allowed_role_desc', 'format_vle');
    $setting = new admin_setting_configmultiselect(
        $name,
        $title,
        $description,
        $groupNameDefaultRoles,
        $optionsRoles
    );
    $page->add($setting);

    $sectionNavigationDefaultRoles = ['student'];
    $name = 'format_vle/section_navigation_view_allowed_role';
    $title = get_string('setting:section_navigation_view_allowed_role', 'format_vle');
    $description = get_string('setting:section_navigation_view_allowed_role_desc', 'format_vle');
    $setting = new admin_setting_configmultiselect(
        $name,
        $title,
        $description,
        $sectionNavigationDefaultRoles,
        $optionsRoles
    );
    $page->add($setting);

    $settings->add($page);
}

if ($hassiteconfig) {
    $vle_settings = new admin_settingpage(
        'format_vle_settings_page',
        get_string('settingpage:permissions', 'format_vle')
    );

    $url = new moodle_url('/course/format/vle/massive_permissions.php');
    $buttonhtml = html_writer::link($url, 'Ir al Formulario Avanzado', ['class' => 'btn btn-primary']);

    $vle_settings->add(new admin_setting_heading(
        'format_vle/button_link',
        '',
        'Configuración adicional: ' . $buttonhtml
    ));

    $vle_settings->add(new admin_setting_configtext(
        'format_vle/section_names_to_apply_permissions',
        get_string('setting:section_names_to_apply_permissions', 'format_vle'),
        '',
        'convocatoria_ordinaria.section'
    ));

    $ADMIN->add('roles', $vle_settings);

    $ADMIN->add('roles', new admin_externalpage(
        'format_vle_massive_permissions',
        'VLE: Gestión Avanzada',
        $url,
        'moodle/site:config',
        true
    ));
}
