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

namespace vlefeature_coursefilters;

use format_vle\feature_base;
use vlefeature_coursefilters\manager;
use stdClass;
use cm_info;

defined('MOODLE_INTERNAL') || die();

/**
 * Main feature class for vlefeature_coursefilters subplugin.
 *
 * @package    vlefeature_coursefilters
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature extends feature_base {

    /**
     * Applies course filters to the activity's template data.
     *
     * @param stdClass $data Template data passed by reference.
     * @param cm_info $cm Current course module object.
     */
    public function extend_cm_data(stdClass &$data, cm_info $cm): void {
        if (!isset($data->modulefilters)) {
            $data->modulefilters = new stdClass();
        }

        $enabled = get_config('vlefeature_coursefilters', 'enable_course_filters');
        if ($enabled === false) {
            $enabled = get_config('format_vle', 'enable_course_filters');
        }

        if ($enabled) {
            $applied = manager::apply_highest_priority_filter($data, $cm);
            if ($applied && !empty($data->modulefilters) && empty($data->modulefilters->is_replace_name)) {
                $data->modulefiltershtml = $this->render_template('modulefilters', $data->modulefilters);
            }
        }
    }

    /**
     * Registers require.js paths for coursefilters AMD modules.
     */
    public static function register_amd(): void {
        global $PAGE;

        $amdurl = new \moodle_url('/course/format/vle/feature/coursefilters/amd/build');
        $PAGE->requires->js_amd_inline("
            require.config({
                paths: {
                    'vlefeature_coursefilters/rule_edition_preview': '{$amdurl->out(false)}/rule_edition_preview.min',
                    'format_vle/settings/course_modules_filters/rule_edition_preview': '{$amdurl->out(false)}/rule_edition_preview.min'
                }
            });
        ");
    }

    /**
     * Returns administrative settings links for course filters.
     *
     * @return array
     */
    public function get_settings_links(): array {
        return [
            [
                'url' => new \moodle_url('/course/format/vle/feature/coursefilters/settings/manage.php'),
                'title' => get_string('course_modules_filters:course_filters', 'format_vle'),
            ],
        ];
    }
}
