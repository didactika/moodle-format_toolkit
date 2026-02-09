<?php
namespace format_vle\external;

defined('MOODLE_INTERNAL') || die();

use core_external\external_api;
use core_external\external_value;
use core_external\external_single_structure;
use core_external\external_multiple_structure;
use core_external\external_function_parameters;
use context_system;

class get_courses extends external_api {

    /**
     * Describes parameters
     */
    public static function get_parameters() {
        return new external_function_parameters([
            'query' => new external_value(PARAM_TEXT, 'Search query', VALUE_DEFAULT, '')
        ]);
    }

    /**
     * Get courses
     */
    public static function get($query = '') {
        global $DB;
        $context = context_system::instance();

        self::validate_parameters(self::get_parameters(), ['query' => $query]);

        $querylike = '%' . $DB->sql_like_escape($query) . '%';

        $sql = "
            SELECT c.id, c.fullname, COUNT(cs.id) AS numsections
              FROM {course} c
         LEFT JOIN {course_sections} cs ON cs.course = c.id
             WHERE c.format = :format
               AND (:query = '' OR c.fullname LIKE :querylike)
          GROUP BY c.id, c.fullname
          ORDER BY c.fullname
          LIMIT 50
        ";

        $courses = $DB->get_records_sql($sql, [
            'format' => 'vle',
            'query' => $query,
            'querylike' => $querylike
        ]);

        $data = array_map(function($c) use ($context) {
            return [
                'id' => (int)$c->id,
                'name' => format_string($c->fullname, true, ['context' => $context]),
                'numsections' => (int)$c->numsections
            ];
        }, $courses);

        return $data;
    }

    /**
     * Returns description of return values
     */
    public static function get_returns() {
        return new external_multiple_structure(
            new external_single_structure([
                'id' => new external_value(PARAM_INT, 'Course ID'),
                'name' => new external_value(PARAM_TEXT, 'Full course name'),
                'numsections' => new external_value(PARAM_INT, 'Number of sections')
            ])
        );
    }
}
