<?php
namespace format_vle\external;

defined('MOODLE_INTERNAL') || die();

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_multiple_structure;
use core_external\external_value;
use context_course;

class section_role extends external_api {

    public static function update_parameters(): external_function_parameters {
        return new external_function_parameters([
            'sectionids' => new external_multiple_structure(
                new external_value(PARAM_INT, 'ID de la sección')
            ),
            'roleids' => new external_multiple_structure(
                new external_value(PARAM_INT, 'ID del rol')
            ),
            'action' => new external_value(PARAM_TEXT, 'add o remove')
        ]);
    }

    public static function update($sectionids = null, $roleids = null, $action = null) {
        global $DB;

        $params = self::validate_parameters(self::update_parameters(), [
            'sectionids' => $sectionids,
            'roleids'    => $roleids,
            'action'     => $action
        ]);

        $sectionids = $params['sectionids'];
        $roleids    = $params['roleids'];
        $action     = $params['action'];

        $results = [];

        foreach ($sectionids as $sectionid) {
            $section = $DB->get_record('course_sections', ['id' => $sectionid], '*', IGNORE_MISSING);
            if (!$section) {
                foreach ($roleids as $roleid) {
                    $results[] = ['sectionid' => $sectionid, 'roleid' => $roleid, 'status' => 'invalid_section'];
                }
                continue;
            }

            $context = \context_course::instance($section->course);
            self::validate_context($context);

            foreach ($roleids as $roleid) {
                $role = $DB->get_record('role', ['id' => $roleid], '*', IGNORE_MISSING);
                if (!$role) {
                    $results[] = ['sectionid' => $sectionid, 'roleid' => $roleid, 'status' => 'invalid_role'];
                    continue;
                }

                if ($action === 'add') {
                    if (!$DB->record_exists('format_vle_section_roles', ['sectionid' => $sectionid, 'roleid' => $roleid])) {
                        $DB->insert_record('format_vle_section_roles', ['sectionid' => $sectionid, 'roleid' => $roleid]);
                        $results[] = ['sectionid' => $sectionid, 'roleid' => $roleid, 'status' => 'added'];
                    } else {
                        $results[] = ['sectionid' => $sectionid, 'roleid' => $roleid, 'status' => 'already_exists'];
                    }
                } else {
                    $deleted = $DB->delete_records('format_vle_section_roles', ['sectionid' => $sectionid, 'roleid' => $roleid]);
                    $results[] = ['sectionid' => $sectionid, 'roleid' => $roleid, 'status' => $deleted ? 'removed' : 'not_found'];
                }
            }
        }

        return ['results' => $results];
    }

    public static function update_returns() {
        return new external_single_structure([
            'results' => new external_multiple_structure(
                new external_single_structure([
                    'sectionid' => new external_value(PARAM_INT, 'Section ID'),
                    'roleid' => new external_value(PARAM_INT, 'Role ID'),
                    'status' => new external_value(PARAM_TEXT, 'Operation status')
                ])
            )
        ]);
    }
}