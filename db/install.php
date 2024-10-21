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

defined('MOODLE_INTERNAL') || die();

/**
 * Post-install script to update all courses to use the 'vle' format.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

function xmldb_format_vle_install() {
    global $DB;

    $new_format = 'vle';

    $courses = $DB->get_records_sql("SELECT id, format FROM {course} WHERE id != 1");

    foreach ($courses as $course) {
        if ($course->format !== $new_format) {
            $DB->set_field('course', 'format', $new_format, ['id' => $course->id]);
        }
    }
    upgrade_set_timeout();
}
