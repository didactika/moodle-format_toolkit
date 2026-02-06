<?php
namespace format_vle\external;

defined('MOODLE_INTERNAL') || die();

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_value;
use core_external\external_multiple_structure;
use core_external\external_single_structure;

class get_course_sections extends external_api {

    /**
     * Input parameters.
     */
    public static function get_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course ID'),
        ]);
    }

    /**
     * Get the course sections with editor numbers.
     *
     * @param int $courseid
     * @return array
     */
    public static function get(int $courseid): array {
        global $DB;

        self::validate_parameters(self::get_parameters(), [
            'courseid' => $courseid,
        ]);

        if (!$DB->record_exists('course', ['id' => $courseid])) {
            throw new \moodle_exception('invalidcourse', 'error');
        }

        $context = \context_course::instance($courseid);
        self::validate_context($context);

        require_capability('moodle/course:view', $context);

        $sql = "
            SELECT
                cs.id,
                cs.section,
                cs.name,
                cs.visible,
                COUNT(DISTINCT vr.roleid) AS editors
            FROM {course_sections} cs
            LEFT JOIN {format_vle_section_roles} vr
                   ON vr.sectionid = cs.id
            WHERE cs.course = :courseid
            GROUP BY cs.id, cs.section, cs.name, cs.visible
            ORDER BY cs.section ASC
        ";

        $sections = $DB->get_records_sql($sql, ['courseid' => $courseid]);

        $result = [];

        foreach ($sections as $section) {
            if (!empty($section->name)) {
                $name = format_string($section->name);
            } else {
                $name = get_string('section') . ' ' . $section->section;
            }

            $result[] = [
                'id'      => $section->id,
                'name'    => $name,
                'hidden'  => !$section->visible,
                'editors' => (int)$section->editors,
            ];
        }

        return $result;
    }

    /**
     * Return structure.
     */
    public static function get_returns(): external_multiple_structure {
        return new external_multiple_structure(
            new external_single_structure([
                'id'      => new external_value(PARAM_INT, 'Section ID'),
                'name'    => new external_value(PARAM_TEXT, 'Section name'),
                'hidden'  => new external_value(PARAM_BOOL, 'Hidden section'),
                'editors' => new external_value(PARAM_INT, 'Number of editors'),
            ])
        );
    }
}
