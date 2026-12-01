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
 * Settings configuration for tool_coursefilters.
 *
 * @package    tool_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    if (!$ADMIN->locate('tool_coursefilters')) {
        $strtitle = get_string('course_modules_filters:course_filters', 'format_vle');

        $managepage = new admin_externalpage(
            'tool_coursefilters',
            $strtitle,
            new moodle_url('/course/format/vle/settings/coursefilters.php'),
            'moodle/site:config'
        );

        if ($ADMIN->locate('format_vle_category')) {
            $ADMIN->add('format_vle_category', $managepage);
        } else {
            $ADMIN->add('formatsettings', $managepage);
        }

        // Legacy aliases for bookmarks or cached navigation.
        $ADMIN->add('format_vle_category', new admin_externalpage(
            'coursefilter_manage',
            $strtitle,
            new moodle_url('/course/format/vle/settings/coursefilters.php'),
            'moodle/site:config',
            true
        ));
        $ADMIN->add('format_vle_category', new admin_externalpage(
            'coursefilter_modules',
            $strtitle,
            new moodle_url('/course/format/vle/settings/coursefilters.php'),
            'moodle/site:config',
            true
        ));
        $ADMIN->add('format_vle_category', new admin_externalpage(
            'vlefeature_coursefilters',
            $strtitle,
            new moodle_url('/course/format/vle/settings/coursefilters.php'),
            'moodle/site:config',
            true
        ));
        $ADMIN->add('format_vle_category', new admin_externalpage(
            'format_vle_filters',
            $strtitle,
            new moodle_url('/course/format/vle/settings/coursefilters.php'),
            'moodle/site:config',
            true
        ));
    }
}
