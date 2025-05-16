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

use core_courseformat\base as course_format;
use completion_info;
use renderer_base;
use section_info;
use cm_info;
use stdClass;
use core_availability\info_module;
use \core_courseformat\output\local\state\cm as cm_base;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/completionlib.php');

/**
 * Contains the ajax update course module structure.
 *
 * @package   core_courseformat
 * @copyright 2021 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cm extends cm_base {
    /**
     * Export this data so it can be used as state object in the course editor.
     *
     * @param renderer_base $output typically, the renderer that's calling this function
     * @return stdClass data context for a mustache template
     */
    public function export_for_template(renderer_base $output): stdClass {
        global $CFG, $USER;

        $format = $this->format;
        $section = $this->section;
        $cm = $this->cm;
        $course = $format->get_course();
        $delegatedsectioninfo = $cm->get_delegated_section_info();
        $theme = format_vle_get_current_theme();

        $data = (object)[
            'id' => $cm->id,
            'anchor' => "module-{$cm->id}",
            'name' => \core_external\util::format_string($cm->name, $cm->context, true),
            'visible' => !empty($cm->visible),
            'stealth' => $cm->is_stealth(),
            'sectionid' => $section->id,
            'sectionnumber' => $section->section,
            'uservisible' => $cm->uservisible,
            'hascmrestrictions' => $this->get_has_restrictions(),
            'modname' => get_string('pluginname', 'mod_' . $cm->modname),
            'indent' => ($format->uses_indentation()) ? $cm->indent : 0,
            'groupmode' => $cm->groupmode,
            'module' => $cm->modname,
            'plugin' => 'mod_' . $cm->modname,
            // Activities with delegate section has some restriction to prevent structure loops.
            'hasdelegatedsection' => !empty($delegatedsectioninfo),
            'langs' => cm::get_langs(),
            'icon' => "$CFG->wwwroot/theme/image.php?theme=$theme&component=$cm->modname&image=monologo&filtericon=1",
            'purpose' => plugin_supports('mod', $cm->modname, FEATURE_MOD_PURPOSE, MOD_PURPOSE_OTHER),
            'isstudent' => format_vle_is_student($USER->id, $course->id),
            'isteacher' => format_vle_is_teacher($USER->id, $course->id),
            'branded' => get_config('format_vle', 'brandedicons') === '1',
        ];

        if (!empty($delegatedsectioninfo)) {
            $data->delegatesectionid = $delegatedsectioninfo->id;
        }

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
        $data->istrackeduser = $this->istrackeduser ?? $completioninfo->is_tracked_user($USER->id);
        if ($data->istrackeduser && $completioninfo->is_enabled($cm)) {
            $completiondata = new \core_completion\cm_completion_details($completioninfo, $cm, $USER->id, false);
            $data->completionstate = $completiondata->get_overall_completion();
            $data->isoverallcomplete = $completiondata->is_overall_complete();
        }

        $data->allowstealth = !empty($CFG->allowstealth) && $format->allow_stealth_module_visibility($cm, $section);

        return $data;
    }

    /**
     * Retrieves languages from the names of the restricted groups.
     *
     * @return array List of language codes in uppercase.
     */
    private function get_langs(){
      global $DB;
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
}
