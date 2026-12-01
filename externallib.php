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
 * External functions entry point for format_vle.
 *
 * Automatically registers the autoloader for subplugins so external functions
 * defined across subplugin types can be discovered and executed via /lib/ajax/service.php.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/classes/features/feature_manager.php');
\format_vle\features\feature_manager::register_autoloader();

// Preload canonical external classes so their internal backward-compatibility
// aliases are registered before guarding against duplicates below.
foreach ([
    \tool_sectionroles\external\section_role::class,
    \tool_sectionroles\external\get_course_sections::class,
    \tool_sectionroles\external\get_courses::class,
] as $externalclass) {
    if (!class_exists($externalclass, false)) {
        class_exists($externalclass);
    }
}

if (!class_exists(\section_roles\external\section_role::class, false)) {
    class_alias(
        \tool_sectionroles\external\section_role::class,
        \section_roles\external\section_role::class
    );
}
if (!class_exists(\vlefeature_sectionroles\external\section_role::class, false)) {
    class_alias(
        \tool_sectionroles\external\section_role::class,
        \vlefeature_sectionroles\external\section_role::class
    );
}
if (!class_exists(\format_vle\external\section_role::class, false)) {
    class_alias(
        \tool_sectionroles\external\section_role::class,
        \format_vle\external\section_role::class
    );
}

if (!class_exists(\section_roles\external\get_course_sections::class, false)) {
    class_alias(
        \tool_sectionroles\external\get_course_sections::class,
        \section_roles\external\get_course_sections::class
    );
}
if (!class_exists(\vlefeature_sectionroles\external\get_course_sections::class, false)) {
    class_alias(
        \tool_sectionroles\external\get_course_sections::class,
        \vlefeature_sectionroles\external\get_course_sections::class
    );
}
if (!class_exists(\format_vle\external\get_course_sections::class, false)) {
    class_alias(
        \tool_sectionroles\external\get_course_sections::class,
        \format_vle\external\get_course_sections::class
    );
}

if (!class_exists(\section_roles\external\get_courses::class, false)) {
    class_alias(
        \tool_sectionroles\external\get_courses::class,
        \section_roles\external\get_courses::class
    );
}
if (!class_exists(\vlefeature_sectionroles\external\get_courses::class, false)) {
    class_alias(
        \tool_sectionroles\external\get_courses::class,
        \vlefeature_sectionroles\external\get_courses::class
    );
}
if (!class_exists(\format_vle\external\get_courses::class, false)) {
    class_alias(
        \tool_sectionroles\external\get_courses::class,
        \format_vle\external\get_courses::class
    );
}
