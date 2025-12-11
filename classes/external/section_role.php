<?php
namespace format_vle\external;

defined('MOODLE_INTERNAL') || die();

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use context_course;

class section_role extends external_api {

    public static function update_parameters() {
        return new external_function_parameters([
            'sectionid' => new external_value(PARAM_INT, 'Section ID'),
            'roleid'    => new external_value(PARAM_INT, 'Role ID'),
            'action'    => new external_value(PARAM_ALPHA, 'Action: add or remove'),
        ]);
    }

    public static function update($sectionid, $roleid, $action) {
        global $DB;

        $params = self::validate_parameters(self::update_parameters(), [
            'sectionid' => $sectionid,
            'roleid'    => $roleid,
            'action'    => $action,
        ]);

        $section = $DB->get_record('course_sections', ['id' => $params['sectionid']], '*', MUST_EXIST);
        $context = context_course::instance($section->course);

        self::validate_context($context);

        if ($params['action'] === 'add') {
            if (!$DB->record_exists('format_vle_section_roles', ['sectionid' => $params['sectionid'], 'roleid' => $params['roleid']])) {
                $DB->insert_record('format_vle_section_roles', [
                    'sectionid' => $params['sectionid'],
                    'roleid'    => $params['roleid']
                ]);
            }
        } else {
            $DB->delete_records('format_vle_section_roles', [
                'sectionid' => $params['sectionid'],
                'roleid'    => $params['roleid']
            ]);
        }

        return ['status' => 'success'];
    }

    public static function update_returns() {
        return new external_single_structure([
            'status' => new external_value(PARAM_TEXT, 'Operation status')
        ]);
    }
}