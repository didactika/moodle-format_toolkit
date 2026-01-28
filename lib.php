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
 * This file contains main class for vle course format.
 *
 * @since     Moodle 2.0
 * @package   format_vle
 * @copyright 2009 Sam Hemelryk
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();
require_once($CFG->dirroot.'/course/format/topics/lib.php');
require_once(__DIR__."/constants.php");

use format_vle\CONSTANTS;
/**
 * Main class for the vle course format.
 *
 * @package    format_vle
 * @copyright  2012 Marina Glancy
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class format_vle extends format_topics {

    protected $active_view;

    public function __construct($format, $courseid) {
        parent::__construct($format, $courseid);
    }

    public function uses_indentation(): bool {
        return (get_config('format_vle', 'indentation')) ? true : false;
    }

    public function get_active_view() {
        if (!isset($this->active_view)) {
            $this->active_view = $this->get_initial_active_view();
        }
        return $this->active_view;
    }

    public function set_active_view($new_active_view) {
        return $this->active_view;
    }

    protected function get_initial_active_view() {
        if (format_vle_is_allow_standard_view()) {
            return CONSTANTS::VIEW_STANDARD;
        } 
        if (format_vle_is_allow_section_navigation_view()) {
            return CONSTANTS::VIEW_SECTION_NAVIGATION;
        }
        if(format_vle_is_allow_group_name_view()) {
            return CONSTANTS::VIEW_GROUP_VIEW;
        }
        return CONSTANTS::VIEW_STANDARD;
    }

    public function get_allowed_views(): ?array {
        $views = [];

        if (format_vle_is_allow_standard_view()) {
            $views[] = CONSTANTS::VIEW_STANDARD;
        }

        if (format_vle_is_allow_section_navigation_view()) {
            $views[] = CONSTANTS::VIEW_SECTION_NAVIGATION;
        }

        if (format_vle_is_allow_group_name_view()) {
            $views[] = CONSTANTS::VIEW_GROUP_VIEW;
        }

        return empty($views) ? null : $views;
    }

    /**
     * Returns the default section name for the vle course format.
     *
     * If the section number is 0, it will use the string with key = section0name from the course format's lang file.
     * If the section number is not 0, it will consistently return the name 'newsection', disregarding the specific section number.
     *
     * @param int|stdClass $section Section object from database or just field course_sections section
     * @return string The default value for the section name.
     */
    public function get_default_section_name($section) {
        $section = $this->get_section($section);
        if ($section->sectionnum == 0) {
            return get_string('section0name', 'format_vle');
        }

        return get_string('newsection', 'format_vle');
    }

    /**
     * Definitions of the additional options that this course format uses for course.
     *
     * VLE format uses the following options:
     * - coursedisplay
     * - hiddensections
     *
     * @param bool $foreditform
     * @return array of options
     */
    public function course_format_options($foreditform = false) {
        static $courseformatoptions = false;
        if ($courseformatoptions === false) {
            $courseconfig = get_config('moodlecourse');
            $courseformatoptions = [
                'hiddensections' => [
                    'default' => 1,
                    'type' => PARAM_INT,
                ],
            ];
        }
        if ($foreditform && !isset($courseformatoptions['coursedisplay']['label'])) {
            $courseformatoptionsedit = [
                'hiddensections' => [
                    'label' => new lang_string('hiddensections'),
                    'help' => 'hiddensections',
                    'help_component' => 'moodle',
                    'element_type' => 'select',
                    'element_attributes' => [
                        [
                            0 => new lang_string('hiddensectionscollapsed'),
                            1 => new lang_string('hiddensectionsinvisible')
                        ],
                    ],
                ],
            ];
            $courseformatoptions = array_merge_recursive($courseformatoptions, $courseformatoptionsedit);
        }
        return $courseformatoptions;
    }
}

/**
 * Implements callback inplace_editable() allowing to edit values in-place.
 *
 * @param string $itemtype
 * @param int $itemid
 * @param mixed $newvalue
 * @return inplace_editable
 */
function format_vle_inplace_editable($itemtype, $itemid, $newvalue) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/course/lib.php');
    if ($itemtype === 'sectionname' || $itemtype === 'sectionnamenl') {
        $section = $DB->get_record_sql(
            'SELECT s.* FROM {course_sections} s JOIN {course} c ON s.course = c.id WHERE s.id = ? AND c.format = ?',
            [$itemid, 'vle'], MUST_EXIST);
        return course_get_format($section->course)->inplace_editable_update_section_name($section, $itemtype, $newvalue);
    }
}

/**
 * Get the user's roles in a specific course.
 *
 * @param int $userid The user ID.
 * @param int $courseid The course ID.
 * @return array List of the user's roles in the course.
 */
function format_vle_get_user_roles_in_course($userid, $courseid) {
    $context = \context_course::instance($courseid);
    $roles = get_user_roles($context, $userid);

    $userroles = [];
    foreach ($roles as $role) {
        $userroles[] = $role->shortname;
    }

    return $userroles;
}

/**
 * Retrieves the allowed roles for a specific view type in the VLE format.
 *
 * @param string $viewtype The type of view (group_name_view, standard_view, section_navigation_view).
 * @return array An array of allowed role IDs.
 */
function format_vle_get_allowed_roles($viewtype) {
    $allowedroles = get_config('format_vle', "{$viewtype}_allowed_role");
    return $allowedroles ? explode(',', $allowedroles) : [];
}

/**
 * Checks if the user has permission to view a specific feature in the course.
 *
 * @param string $viewtype The type of view (group_name_view, standard_view, section_navigation_view).
 * @return bool True if allowed, false otherwise.
 */
function format_vle_has_permission($viewtype) {
    global $USER, $COURSE;

    $allowedroles = format_vle_get_allowed_roles($viewtype);
    $userroles = format_vle_get_user_roles_in_course($USER->id, $COURSE->id);

    return !empty(array_intersect($userroles, $allowedroles));
}

/**
 * Checks if the user can view group names in the course.
 * @return bool True if allowed, false otherwise.
 */
function format_vle_is_allow_group_name_view() {
    global $PAGE;
    return format_vle_has_permission('group_name_view') && !$PAGE->user_is_editing();
}

/**
 * Checks if the user can have standard view access in the course.
 * @return bool True if allowed, false otherwise.
 */
function format_vle_is_allow_standard_view() {
    return format_vle_has_permission('standard_view');
}

/**
 * Checks if the user can view section navigation in the course.
 * @return bool True if allowed, false otherwise.
 */
function format_vle_is_allow_section_navigation_view(): bool {
    return format_vle_has_permission('section_navigation_view');
}

function format_vle_get_current_theme() {
    global $PAGE;

    if (isset($PAGE) && $PAGE->theme) {
        return $PAGE->theme->name;
    }

    return get_config('core', 'theme');
}

/**
 * Returns the section ID of the first visible (non-zero) section of the course.
 *
 * @param stdClass $course The course object.
 * @return int|null The ID of the first visible section, or null if none found.
 */
function format_vle_get_first_visible_section_id(stdClass $course): ?int {
    global $DB;

    $sections = $DB->get_records('course_sections', ['course' => $course->id], 'section ASC');

    foreach ($sections as $section) {
        if (!$section->visible) {
            continue;
        }

        return $section->id;
    }

    return null;
}

function format_vle_get_module_info(stdClass $course): ?array {
    global $PAGE, $OUTPUT;

    $path = $PAGE->url->get_path();
    if (!preg_match('#^/mod/[^/]+/view\.php$|^/course/modedit\.php$#', $path)) {
        return null;
    }

    $cmid = optional_param('id', 0, PARAM_INT);
    if (!$cmid) return null;

    try {
        $cm = get_fast_modinfo($course)->get_cm($cmid);
        if (!$cm->uservisible) return null;

        $iconurl = $cm->get_icon_url();
        $iconhtml = \html_writer::empty_tag('img', [
            'src' => $iconurl,
            'alt' => get_string('modulename', $cm->modname),
            'class' => 'activityicon'
        ]);

        $iconlink = \html_writer::link(
            new \moodle_url('/mod/' . $cm->modname . '/view.php', ['id' => $cmid]),
            $iconhtml
        );

        return [
            'name' => $cm->get_formatted_name(),
            'iconhtml' => $iconlink,
        ];
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Checks if the user can edit a specific section based on role and section name.
 *
 * @param stdClass $section The course section object.
 * @return bool True if the user can edit, false otherwise.
 */
function format_vle_can_edit_section($section): bool {
    global $DB, $USER;

    if ($section instanceof \section_info) {
        $section = $DB->get_record('course_sections', [
            'id' => $section->id
        ], '*', MUST_EXIST);
    }

    if (!($section instanceof \stdClass)) {
        return false;
    }

    $allowedroles = get_config('format_vle', 'permission_to_edit_section');
    $allowedroles = $allowedroles ? explode(',', $allowedroles) : [];

    if (empty($allowedroles)) {
        return false;
    }

    $userroles = format_vle_get_user_roles_in_course($USER->id, $section->course);

    if (empty(array_intersect($userroles, $allowedroles))) {
        return false;
    }

    $config_names = get_config('format_vle', 'section_names_to_apply_permissions');

    if (trim((string)$config_names) === '.') {
        return true;
    }
    $allowednames = $config_names ? explode(',', $config_names) : [];

    if (empty($allowednames)) {
        return false;
    }

    $allowednames = array_map('trim', $allowednames);
    $sectionname = trim((string) $section->name);

    return in_array($sectionname, $allowednames, true);
}

/**
 * Checks if the current user has permissions in the section according to the custom table.
 *
 * @param stdClass $section Section object (must have id and course).
 * @return bool True if permission is granted, False otherwise.
 */
function format_vle_has_custom_permission($section) {
    global $DB, $USER;

    $context = context_course::instance($section->course);
    if (!has_capability('moodle/course:manageactivities', $context)) {
        return false;
    }

    $allowed_roles = $DB->get_fieldset_select(
        'format_vle_section_roles',
        'roleid',
        'sectionid = ?',
        [$section->id]
    );

    if (empty($allowed_roles)) {
        return false;
    }

    $my_assignments = get_user_roles($context, $USER->id, true);
    $my_role_ids = array_column($my_assignments, 'roleid');

    return !empty(array_intersect($allowed_roles, $my_role_ids));
}
