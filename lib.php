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
 * This file contains main class for topics course format.
 *
 * @since     Moodle 2.0
 * @package    format_toolkit
 * @copyright 2009 Sam Hemelryk
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();
require_once($CFG->dirroot . '/course/format/topics/lib.php');
require_once(__DIR__ . '/constants.php');
require_once(__DIR__ . '/classes/features/feature_base.php');
require_once(__DIR__ . '/classes/features/feature_manager.php');
\format_toolkit\features\feature_manager::register_autoloader();

use format_toolkit\features\view_base;
use format_toolkit\features\view_manager;

/**
 * Main class for the toolkit course format.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class format_toolkit extends format_topics {
    /**
     * Whether this course format allows activity indentation.
     *
     * @return bool True if indentation is enabled.
     */
    public function uses_indentation(): bool {
        return (get_config('format_toolkit', 'indentation')) ? true : false;
    }

    /**
     * Returns the active view identifier for the current user and course.
     *
     * @return string Active view ID ('standard' or view component name).
     */
    public function get_active_view(): string {
        return view_manager::resolve_active_view($this);
    }

    /**
     * Returns the active view subplugin instance, or null when standard view is active.
     *
     * @return view_base|null
     */
    public function get_active_view_instance(): ?view_base {
        return view_manager::get_active_view_instance($this);
    }

    /**
     * Returns the default section name for the toolkit course format.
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
            return get_string('section0name', 'format_toolkit');
        }

        return get_string('newsection', 'format_toolkit');
    }

    /**
     * Definitions of the additional options that this course format uses for course.
     *
     * Toolkit format uses the following options:
     * - hiddensections
     * - defaultlayout
     * - rolelayout_{roleid} (for each visible role configured by administrators)
     *
     * @param bool $foreditform True when returning form definitions for edit course settings.
     * @return array of options
     */
    public function course_format_options($foreditform = false) {
        $allroleids = view_manager::get_role_priority_order();
        $courseformatoptions = [
            'hiddensections' => [
                'default' => 1,
                'type' => PARAM_INT,
            ],
            'defaultlayout' => [
                'default' => '',
                'type' => PARAM_ALPHANUMEXT,
            ],
        ];

        foreach ($allroleids as $roleid) {
            $courseformatoptions["rolelayout_{$roleid}"] = [
                'default' => '',
                'type' => PARAM_ALPHANUMEXT,
            ];
        }

        if ($foreditform) {
            $context = $this->resolve_format_context();
            $courseformatoptionsedit = [
                'hiddensections' => [
                    'label' => new lang_string('hiddensections'),
                    'help' => 'hiddensections',
                    'help_component' => 'moodle',
                    'element_type' => 'select',
                    'element_attributes' => [
                        [
                            0 => new lang_string('hiddensectionscollapsed'),
                            1 => new lang_string('hiddensectionsinvisible'),
                        ],
                    ],
                ],
            ];

            if (has_capability('format/toolkit:selectlayout', $context)) {
                $selectableviews = view_manager::get_selectable_views($context);
                $sitedefault = view_manager::get_site_default_view();
                $sitedefaultname = view_manager::get_view_display_name($sitedefault);
                $defaultinheritlabel = get_string('view_inherit_site', 'format_toolkit', $sitedefaultname);
                $defaultchoices = ['' => $defaultinheritlabel] + $selectableviews;

                $courseformatoptionsedit['defaultlayout'] = [
                    'label' => new lang_string('courseoption:defaultlayout', 'format_toolkit'),
                    'help' => 'courseoption:defaultlayout',
                    'help_component' => 'format_toolkit',
                    'element_type' => 'select',
                    'element_attributes' => [$defaultchoices],
                ];

                $roles = view_manager::get_assignable_course_roles();
                $visibleroleids = view_manager::get_visible_role_ids();
                $roledefaults = view_manager::get_role_default_views();
                $existingoptions = !empty($this->courseid) ? $this->get_format_options() : [];
                $inheritlabel = get_string('view_inherit_default', 'format_toolkit');

                foreach ($allroleids as $roleid) {
                    $isvisible = in_array($roleid, $visibleroleids, true);
                    $hasexisting = !empty($existingoptions["rolelayout_{$roleid}"]);
                    if (!isset($roles[$roleid]) || (!$isvisible && !$hasexisting)) {
                        unset($courseformatoptions["rolelayout_{$roleid}"]);
                        continue;
                    }

                    $roleinheritlabel = $inheritlabel;
                    if (!empty($roledefaults[$roleid]) && view_manager::is_valid_view_id($roledefaults[$roleid])) {
                        $roledefaultname = view_manager::get_view_display_name($roledefaults[$roleid]);
                        $roleinheritlabel = get_string('view_inherit_role_site', 'format_toolkit', $roledefaultname);
                    }
                    $rolechoices = ['' => $roleinheritlabel] + $selectableviews;

                    $rolelabel = $roles[$roleid]->localname;
                    $courseformatoptionsedit["rolelayout_{$roleid}"] = [
                        'label' => get_string('courseoption:rolelayout', 'format_toolkit', $rolelabel),
                        'help' => 'courseoption:rolelayout',
                        'help_component' => 'format_toolkit',
                        'element_type' => 'select',
                        'element_attributes' => [$rolechoices],
                    ];
                }
            } else {
                unset($courseformatoptions['defaultlayout']);
                foreach ($allroleids as $roleid) {
                    unset($courseformatoptions["rolelayout_{$roleid}"]);
                }
            }

            $courseformatoptions = array_merge_recursive($courseformatoptions, $courseformatoptionsedit);
        }

        return $courseformatoptions;
    }

    /**
     * Resolves the context used to evaluate layout selection permissions.
     *
     * @return context
     */
    private function resolve_format_context(): context {
        global $PAGE;

        if (!empty($this->courseid)) {
            $coursecontext = context_course::instance($this->courseid, IGNORE_MISSING);
            if ($coursecontext) {
                return $coursecontext;
            }
        }
        if (isset($PAGE) && is_object($PAGE)) {
            if ($PAGE instanceof \moodle_page) {
                try {
                    $pagecontext = $PAGE->context;
                    if ($pagecontext instanceof context) {
                        return $pagecontext;
                    }
                } catch (\coding_exception $e) {
                    return context_system::instance();
                }
            } else if (!empty($PAGE->context) && $PAGE->context instanceof context) {
                return $PAGE->context;
            }
        }
        return context_system::instance();
    }

    /**
     * Updates course format options with server-side capability and view validation.
     *
     * @param stdClass|array $data Form or course update data.
     * @param stdClass|null $oldcourse Previous course record if updating.
     * @return bool True if any format option values changed.
     */
    public function update_course_format_options($data, $oldcourse = null) {
        $data = (array)$data;
        $context = $this->resolve_format_context();

        if (!has_capability('format/toolkit:selectlayout', $context)) {
            unset($data['defaultlayout']);
            foreach (array_keys($data) as $key) {
                if (strpos($key, 'rolelayout_') === 0) {
                    unset($data[$key]);
                }
            }
        } else {
            if (array_key_exists('defaultlayout', $data)) {
                $val = (string)$data['defaultlayout'];
                if ($val !== '' && !view_manager::can_user_select_view($val, $context)) {
                    unset($data['defaultlayout']);
                }
            }
            foreach ($data as $key => $val) {
                if (strpos($key, 'rolelayout_') === 0) {
                    $strval = (string)$val;
                    if ($strval !== '' && !view_manager::can_user_select_view($strval, $context)) {
                        unset($data[$key]);
                    }
                }
            }
        }

        $changed = parent::update_course_format_options($data, $oldcourse);
        view_manager::reset_cache();
        return $changed;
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
function format_toolkit_inplace_editable($itemtype, $itemid, $newvalue) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/course/lib.php');
    if ($itemtype === 'sectionname' || $itemtype === 'sectionnamenl') {
        $section = $DB->get_record_sql(
            'SELECT s.* FROM {course_sections} s JOIN {course} c ON s.course = c.id WHERE s.id = ? AND c.format = ?',
            [$itemid, 'toolkit'],
            MUST_EXIST
        );
        return course_get_format($section->course)->inplace_editable_update_section_name($section, $itemtype, $newvalue);
    }
}

/**
 * Returns the active theme name for the current page or site fallback.
 *
 * @return string|false Active theme name or false if unset.
 */
function format_toolkit_get_current_theme() {
    global $PAGE;

    if (isset($PAGE) && $PAGE->theme) {
        return $PAGE->theme->name;
    }

    return get_config('core', 'theme');
}

/**
 * Checks if the current user has permissions in the section according to the custom table.
 *
 * @param stdClass $section Section object (must have id and course).
 * @return bool True if permission is granted, False otherwise.
 */
function format_toolkit_has_custom_permission($section) {
    global $USER;

    $subdecision = \format_toolkit\features\feature_manager::check_section_permission($section, (int)$USER->id);
    if ($subdecision !== null) {
        return $subdecision;
    }

    $context = context_course::instance($section->course);
    return has_capability('moodle/course:manageactivities', $context);
}
