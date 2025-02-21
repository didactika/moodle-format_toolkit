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
 * Contains the default content output class.
 *
 * @package   format_vle
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_vle\output\courseformat\state;

use core_courseformat\output\local\state\cm as cm_base;
use renderer_base;
use stdClass;
use core_availability\info_module;
use completion_info;

/**
 * Base class to render a course content.
 *
 * @package   format_vle
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cm extends cm_base
{
    /** @var cm_info the course module instance */
    protected $mod;

    /**
     * Export this data so it can be used as state object in the course editor.
     *
     * @param renderer_base $output typically, the renderer that's calling this function
     * @return stdClass data context for a mustache template
     */
    public function export_for_template(renderer_base $output): stdClass
    {
        global $USER, $CFG;
        require_once($CFG->libdir . '/externallib.php');

        $format = $this->format;
        $section = $this->section;
        $cm = $this->cm;
        $course = $format->get_course();
        $data = (object) [
            'id' => $cm->id,
            'anchor' => "module-{$cm->id}",
            'name' => external_format_string($cm->name, $cm->context, true),
            'visible' => !empty($cm->visible),
            'stealth' => $cm->is_stealth(),
            'sectionid' => $section->id,
            'sectionnumber' => $section->section,
            'uservisible' => $cm->uservisible,
            'hascmrestrictions' => $this->get_has_restrictions(),
            'module' => $cm->modname,
            'plugin' => 'mod_' . $cm->modname,
            'indent' => ($format->uses_indentation()) ? $cm->indent : 0,
            'langs' => cm::get_langs(),
            'iconurl' => "$CFG->wwwroot/theme/image.php?theme=vle&component=$cm->modname&image=monologo&filtericon=1",
            'isstudent' => $this->is_student($USER->id, $course->id),
            'isteacher' => $this->is_teacher($USER->id, $course->id),
        ];

        // Check the user access type to this cm.
        $info = new info_module($cm);
        $data->accessvisible = ($data->visible && $info->is_available_for_all());

        // Add url if the activity is compatible.
        $url = $cm->url;
        if ($url) {
            $data->url = $url->out();
        }

        if ($this->exportcontent) {
            $data->content = $output->course_section_updated_cm_item($format, $section, $cm);
        }

        // Completion status.
        $completioninfo = new completion_info($course);
        $data->istrackeduser = $completioninfo->is_tracked_user($USER->id);
        if ($data->istrackeduser && $completioninfo->is_enabled($cm)) {
            $completiondata = $completioninfo->get_data($cm);
            $data->completionstate = $completiondata->completionstate;
        }

        return $data;
    }

    /**
     * Retrieves languages from the names of the restricted groups.
     *
     * @return array List of language codes in uppercase.
     */
    private function get_langs(){
        global $PAGE, $CFG, $DB;
        $langs = [];
        $cm = $this->cm;

        if (!empty ($cm->availability)) {
          $availability = json_decode($cm->availability);
          foreach ($availability->c as $condition) {
            // Check if the condition type is 'group'
            if ($condition->type == 'group') {
              // Get the group name from the database.
              $group = $DB->get_record('groups', array('id' => $condition->id), 'name');
              if ($group) {
                // Split the group name and take the part after the dot.
                $parts = explode('.', $group->name);
                if (count($parts) > 1) {
                  // Convert the part after the dot to uppercase and add it to the data.
                  array_push($langs, strtoupper($parts[1]));
                }
              }
            }
          }
        }
    
        return $langs;
    }

    private function is_student($userid, $courseid) {
        global $DB;
    
        $context = \context_course::instance($courseid);
        $roles = get_user_roles($context, $userid);
    
        foreach ($roles as $role) {
            if ($role->shortname == 'student') {
                return true;
            }
        }
    
        return false;
    }
    
    private function is_teacher($userid, $courseid) {
        global $DB;
    
        $context = \context_course::instance($courseid);
        $roles = get_user_roles($context, $userid);
    
        foreach ($roles as $role) {
            if ($role->shortname == 'teacher' || $role->shortname == 'editingteacher') {
                return true;
            }
        }
    
        return false;
    }
    
}
