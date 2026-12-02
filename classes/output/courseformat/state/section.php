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

namespace format_toolkit\output\courseformat\state;

require_once($CFG->libdir . '/completionlib.php');
use stdClass;
use completion_info;
use \core_courseformat\output\local\state\section as section_base;

/**
 * Contains the ajax update section structure.
 *
 * @package   core_course
 * @copyright 2021 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class section extends section_base {
    /**
     * Export this data so it can be used as state object in the course editor.
     *
     * @param \renderer_base $output typically, the renderer that's calling this function
     * @return stdClass data context for a mustache template
     */
    public function export_for_template(\renderer_base $output): stdClass {
        $data = parent::export_for_template($output);
        $data->indexcollapsed = true;
        $data->pending = $this->count_pending_activities();
        return $data;
    }

    /**
     * Counts traceable activities not completed by the user.
     *
     * Only considers modules visible to the user,
     * ignoring 'label' and those without completion conditions.
     *
     * @param int|null $userid If null, uses the global $USER
     * @return int
     * @throws\coding_exception
     */
    protected function count_pending_activities(): int {
        global $USER;
        $userid     = $USER->id;
        $course     = $this->format->get_course();
        $modinfo    = $this->format->get_modinfo();
        $sectionno  = $this->section->section;
        $completion = new completion_info($course);
        $pending    = 0;

        $seen = [];

        if (empty($modinfo->sections[$sectionno])) {
            return 0;
        }

        foreach ($modinfo->sections[$sectionno] as $cmid) {
            $cm = $modinfo->cms[$cmid];

            if (!$cm->uservisible) {
                continue;
            }

            if (!$completion->is_enabled($cm)) {
                continue;
            }

            if ($cm->completion != COMPLETION_TRACKING_AUTOMATIC) {
                continue;
            }

            $key = $cm->id;
            if (isset($seen[$key])) {
                continue;
            }

            $data = $completion->get_data($cm, true, $userid);

            $state = isset($data->completionstate) ? (int)$data->completionstate : COMPLETION_INCOMPLETE;

            if ($state < COMPLETION_COMPLETE) {
                $pending++;
                $seen[$key] = true;
            }
        }

        return $pending;
    }
}
