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
 * Contains the default activity name inplace editable.
 *
 * @package   core_courseformat
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat\content\cm;

use core\output\named_templatable;
use renderable;
use stdClass;

/**
 * Base class to render a course module inplace editable header.
 *
 * @package   core_courseformat
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cmname extends \core_courseformat\output\local\content\cm\cmname implements named_templatable, renderable {

    /**
     * Export this data so it can be used as the context for a mustache template.
     *
     * @param \renderer_base $output typically, the renderer that's calling this function
     * @return stdClass data context for a mustache template
     */
    public function export_for_template(\renderer_base $output): array {
        global $CFG;
        $mod = $this->mod;
        $displayoptions = $this->displayoptions;
    
        if (!$this->has_name()) {
            return [];
        }
    
        $iconurl = $mod->get_icon_url();
        $iconclass = $iconurl->get_param('filtericon') ? '' : 'nofilter';

        $modurl = $CFG->wwwroot . "/mod/{$mod->modname}/view.php?id={$mod->id}";
    
        $data = [
            'url' => $mod->url,
            'icon' => $iconurl,
            'iconclass' => $iconclass,
            'modname' => $mod->modname,
            'modtype' => ucfirst($mod->modname),
            'modurl' => $modurl,
            'textclasses' => $displayoptions['textclasses'] ?? '',
            'pluginname' => get_string('pluginname', 'mod_' . $mod->modname),
            'showpluginname' => $this->format->show_editor(),
            'purpose' => plugin_supports('mod', $mod->modname, FEATURE_MOD_PURPOSE, MOD_PURPOSE_OTHER),
            'activityname' => $this->get_title_data($output),
            'activityicon' => $this->get_icon_data(output: $output),
            'langs' => $this->get_langs(),
        ];
    
        return $data;
    }
    
    /**
     * Retrieves languages from the names of the restricted groups.
     *
     * @return array List of language codes in uppercase.
     */
    private function get_langs(): array {
        global $DB;

        $langs = [];
        $mod = $this->mod;

        if (!empty($mod->availability)) {
            $availability = json_decode($mod->availability, true);

            if (isset($availability['c']) && is_array($availability['c'])) {
                foreach ($availability['c'] as $condition) {
                    if (isset($condition['type']) && $condition['type'] === 'group' && isset($condition['id'])) {
                        $group = $DB->get_record('groups', ['id' => $condition['id']], 'name');

                        if ($group && !empty($group->name)) {
                            $parts = explode('.', $group->name);

                            if (count($parts) > 1) {
                                $langs[] = strtoupper($parts[1]);
                            }
                        }
                    }
                }
            }
        }

        return $langs;
    }

}
