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
 * Settings for format_vle
 *
 * @package    format_vle
 * @copyright  2020 Amaia Anabitarte <amaia@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

if ($ADMIN->fulltree) {
    $url = new moodle_url('/admin/course/resetindentation.php', ['format' => 'vle']);
    $link = html_writer::link($url, get_string('resetindentation', 'admin'));
    $settings->add(new admin_setting_configcheckbox(
        'format_vle/indentation',
        new lang_string('setting:indentation', 'format_vle'),
        new lang_string('setting:indentation_desc', 'format_vle') . '<br />' . $link,
        1
    ));
    $roles = array_values(get_all_roles());
    $optionsRoles = array();

    foreach ($roles as $role){
        $optionsRoles[$role->shortname] = $role->shortname;
    }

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
    $settings->add($setting);
    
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
    $settings->add($setting);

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
    $settings->add($setting);

    $settings->add(new admin_setting_configcheckbox(
        'format_vle/brandedicons',
        new lang_string('setting:brandedicons', 'format_vle'),
        new lang_string('setting:brandedicons_desc', 'format_vle'),
        0
    ));
}
