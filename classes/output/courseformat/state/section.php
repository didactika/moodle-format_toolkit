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

namespace format_vle\output\courseformat\state;

require_once($CFG->libdir . '/completionlib.php');
use stdClass;
use completion_info;

/**
 * Contains the ajax update section structure.
 *
 * @package   core_course
 * @copyright 2021 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class section extends \core_courseformat\output\local\state\section {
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
     * Counts the "trackable" activities not completed by the user.
     *
     * Ignora los módulos de tipo "label" y aquellos que no tienen condiciones de finalización.
     *
     * @param int|null $userid If null, uses the global $USER
     * @return int
     * @throws \coding_exception
     */
    /**
     * Counts the "trackable" activities not completed by the user.
     *
     * Solo considera los módulos visibles para el usuario,
     * ignora 'label' y los que no tienen condiciones de finalización.
     *
     * @param int|null $userid If null, uses the global $USER
     * @return int
     * @throws \coding_exception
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

            // Solo procesar los módulos visibles al usuario.
            if (!$cm->uservisible) {
                continue;
            }

            // Ignorar los módulos de tipo 'label'.
            if (strtolower($cm->modname) === 'label') {
                continue;
            }

            // Ignorar si no tiene completion habilitado.
            if (!$completion->is_enabled($cm)) {
                continue;
            }

            // Ignorar los que no tienen condiciones (ej: manual o ninguno).
            if ($cm->completion != COMPLETION_TRACKING_AUTOMATIC) {
                continue;
            }

            // Evitar duplicados usando el cmid (único por curso).
            $key = $cm->id;
            if (isset($seen[$key])) {
                continue;
            }

            $data = $completion->get_data($cm, false, $userid);

            // Asegurar que haya condiciones reales, no solo estado vacío.
            if (empty($data->completionstate) || $data->completionstate !== COMPLETION_COMPLETE) {
                $pending++;
                $seen[$key] = true;
            }
        }

        return $pending;
    }
}
