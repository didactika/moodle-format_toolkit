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
 * Contains the default activity list from a section.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat\content\section;

use core_courseformat\base as course_format;
use core_courseformat\output\local\content\section\cmlist as cmlist_base;
use format_toolkit\output\courseformat\format_toolkit_named_templatable;
use format_toolkit\output\interfaces\format_toolkit_export_templatable;
use moodle_url;
use section_info;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../format_toolkit_named_templatable.php');
require_once(__DIR__ . '/../../../interfaces/format_toolkit_export_templatable.php');

/**
 * Base class to render a section activity list.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cmlist extends cmlist_base implements format_toolkit_export_templatable {

    use format_toolkit_named_templatable;

    /** @var course_format the course format class */
    protected $format;

    /** @var section_info the course section class */
    protected $section;

    /** @var array optional display options */
    protected $displayoptions;

    /** @var string the item output class name */
    protected $itemclass;

    /** @var string Optional move here output class. */
    protected $movehereclass;

    /**
     * Constructor.
     *
     * @param course_format $format the course format
     * @param section_info $section the section info
     * @param array $displayoptions optional extra display options
     */
    public function __construct(course_format $format, section_info $section, array $displayoptions = []) {
        $this->format = $format;
        $this->section = $section;
        $this->displayoptions = $displayoptions;

        // Get the necessary classes.
        $this->itemclass = $format->get_output_classname('content\\section\\cmitem');
    }

    /**
     * Exports activity list data grouped by module name for the group name view template.
     *
     * @param \renderer_base $output The renderer instance.
     * @return stdClass Template data context.
     */
    public function export_for_group_name_view_template(\renderer_base $output): stdClass {
        global $USER;
        $format = $this->format;
        $section = $this->section;
        $modinfo = $format->get_modinfo();
        $course = $format->get_course();
        $data = new stdClass();
        $data->cms = [];
        $groupedmodules = [];
        $user = $USER;

        $showmovehere = ismoving($course->id);

        if ($showmovehere) {
            $data->hascms = true;
            $data->showmovehere = true;
            $data->strmovefull = strip_tags(get_string('movefull', '', "'{$user->activitycopyname}'"));
            $data->movetosectionurl = new moodle_url('/course/mod.php', ['movetosection' => $section->id, 'sesskey' => sesskey()]);
            $data->movingstr = strip_tags(get_string('activityclipboard', '', $user->activitycopyname));
            $data->cancelcopyurl = new moodle_url('/course/mod.php', ['cancelcopy' => 'true', 'sesskey' => sesskey()]);
        }

        if (empty($modinfo->sections[$section->section])) {
            return $data;
        }

        foreach ($modinfo->sections[$section->section] as $modnumber) {
            $mod = $modinfo->cms[$modnumber];

            if ($mod->is_visible_on_course_page()) {
                $modkey = $mod->name;

                $item = new $this->itemclass($format, $section, $mod, $this->displayoptions);

                if (!isset($groupedmodules[$modkey])) {
                    $groupedmodules[$modkey] = [
                        'activityname' => $mod->name,
                        'items' => [],
                    ];
                }

                $groupedmodules[$modkey]['items'][] = (object)[
                    'cmitem' => $item->export_for_template($output),
                    'moveurl' => new moodle_url('/course/mod.php', ['moveto' => $modnumber, 'sesskey' => sesskey()]),
                    'modgroup' => $mod->groupmode == 0 ? 'General' : 'Grupo ' . $mod->groupmode,
                ];
            }
        }

        foreach ($groupedmodules as $group) {
            $data->cms[] = (object)[
                'groupname' => $group['activityname'],
                'items' => $group['items'],
            ];
        }

        return $data;
    }
}
