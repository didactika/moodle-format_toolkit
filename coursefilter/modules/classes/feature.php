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

namespace coursefilter_modules;

use format_vle\coursefilter_base;
use coursefilter_modules\manager;
use stdClass;
use cm_info;

defined('MOODLE_INTERNAL') || die();

if (!class_exists(\format_vle\coursefilter_base::class)) {
    require_once(__DIR__ . '/../../../classes/coursefilter_base.php');
}

/**
 * Main feature class for coursefilter_modules subplugin.
 *
 * @package    coursefilter_modules
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature extends coursefilter_base {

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

        $enabled = get_config('coursefilter_modules', 'enable_course_filters');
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
     * Registers require.js paths for coursefilter_modules AMD modules.
     */
    public static function register_amd(): void {
        global $PAGE;

        $amdurl = new \moodle_url('/course/format/vle/coursefilter/modules/amd/build');
        $PAGE->requires->js_amd_inline("
            require.config({
                paths: {
                    'coursefilter_modules/rule_edition_preview': '{$amdurl->out(false)}/rule_edition_preview.min',
                    'coursefilter_modules/rule_edition_preview': '{$amdurl->out(false)}/rule_edition_preview.min',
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
                'url' => $this->get_url('settings/manage.php'),
                'title' => get_string('course_modules_filters:course_filters', 'format_vle'),
            ],
        ];
    }
}

// Backward compatibility class alias.

// Backward compatibility class alias.
class_alias(feature::class, 'vlefeature_coursefilters\feature');
