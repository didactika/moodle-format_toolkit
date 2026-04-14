<?php
namespace format_vle\hook\output;

use core\hook\output\before_http_headers as before_http_headers_hook;
use moodle_url;
require_once($CFG->dirroot.'/course/format/vle/constants.php');

use format_vle\CONSTANTS;

defined('MOODLE_INTERNAL') || die();

/**
 * Hook callback to redirect before HTTP headers are sent.
 */
final class before_http_headers {

    /**
     * Executed just before the HTTP headers are sent.
     *
     * Redirects to the main course view if on a section view page for the 'vle' format
     * and the 'section_navigation_view' body class is not present.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function redirect_to_course(before_http_headers_hook $hook): void {
        global $PAGE, $COURSE;

        if ($PAGE->pagetype === 'course-view-section-vle'
            && $COURSE->format === 'vle'
            && (is_string($PAGE->bodyclasses)
                ? strpos($PAGE->bodyclasses, 'section_navigation_view') === false
                : !in_array('section_navigation_view', $PAGE->bodyclasses, true))
        ) {
            redirect(new \moodle_url('/course/view.php', ['id' => $COURSE->id]));
        }
    }

    /**
     * Executed just before the HTTP headers are sent.
     *
     * This method checks if the current page is a course view using the 'vle' format,
     * and if so, redirects the user to a specific course section.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function redirect_to_section(before_http_headers_hook $hook): void {
        global $PAGE, $COURSE;

        if ($PAGE->pagetype === 'course-view-vle' && $COURSE->format === 'vle') {
            $format = course_get_format($COURSE);
            if ($format->get_active_view() == CONSTANTS::VIEW_SECTION_NAVIGATION) {
                $firstsectionid = format_vle_get_first_visible_section_id($COURSE);

                if ($firstsectionid) {
                    redirect(new \moodle_url('/course/section.php', ['id' => $firstsectionid]));
                } else {
                    redirect(new \moodle_url('/course/view.php', ['id' => $COURSE->id]));
                }
            }
        }
    }

    public static function add_view_body_class(before_http_headers_hook $hook){
        global $PAGE, $COURSE;

        if($COURSE->format === 'vle'){
            $format = course_get_format($PAGE->course);
            $activeview = $format->get_active_view();
            $PAGE->add_body_class(strtolower($activeview) . '_view');
        }
    }

    /**
     * Restricts access to modedit.php (add/edit activity settings) based on
     * section-level permissions defined in format_vle_section_roles.
     *
     * Moodle core only checks moodle/course:manageactivities at course level,
     * which grants access to all activities. This hook enforces the additional
     * section-level restriction so users can only access settings for activities
     * in their permitted sections.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function restrict_modedit_access(before_http_headers_hook $hook): void {
        global $PAGE, $COURSE, $DB, $CFG;

        // Only apply to VLE format courses.
        if (empty($COURSE->id) || empty($COURSE->format) || $COURSE->format !== 'vle') {
            return;
        }

        // Only intercept modedit.php.
        if (basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'modedit.php') {
            return;
        }

        // Site admins are never restricted.
        if (is_siteadmin()) {
            return;
        }

        // Users with the capability at system level bypass section restrictions
        // (consistent with format_vle_has_custom_permission logic).
        $systemcontext = \context_system::instance();
        if (has_capability('moodle/course:manageactivities', $systemcontext)) {
            return;
        }

        require_once($CFG->dirroot . '/course/format/vle/lib.php');

        $sectioninfo = null;

        // Case 1: Editing or deleting an existing module (?update=X or ?delete=X).
        // In both cases, we look up which section the module belongs to.
        $update = optional_param('update', 0, PARAM_INT);
        $delete = optional_param('delete', 0, PARAM_INT);
        $cmid = $update ?: $delete;

        if ($cmid) {
            $cmrecord = $DB->get_record('course_modules', ['id' => $cmid], 'id, section, course', IGNORE_MISSING);
            if ($cmrecord) {
                // course_modules.section stores the course_sections.id (the record ID).
                $sectioninfo = $DB->get_record('course_sections', ['id' => $cmrecord->section], 'id, course', IGNORE_MISSING);
            }
        }

        // Case 2: Adding a new module (?add=moduletype&section=N&course=X).
        // Here 'section' is the section number (0, 1, 2...), not the record ID.
        if (!$sectioninfo) {
            $add = optional_param('add', '', PARAM_ALPHA);
            $sectionnum = optional_param('section', -1, PARAM_INT);
            if ($add && $sectionnum >= 0 && !empty($COURSE->id)) {
                $sectioninfo = $DB->get_record(
                    'course_sections',
                    ['course' => $COURSE->id, 'section' => $sectionnum],
                    'id, course',
                    IGNORE_MISSING
                );
            }
        }

        // If we cannot determine the section, let Moodle handle it normally.
        if (!$sectioninfo) {
            return;
        }

        if (!format_vle_has_custom_permission($sectioninfo)) {
            redirect(
                new \moodle_url('/course/view.php', ['id' => $COURSE->id]),
                get_string('accessdenied', 'admin'),
                null,
                \core\output\notification::NOTIFY_ERROR
            );
        }
    }

    /**
     * Hides the "Settings" tab in the secondary navigation on activity view pages
     * when the user lacks section-level permission for that activity's section.
     *
     * The tab link points to modedit.php (which is already blocked by restrict_modedit_access),
     * but this method removes it from the UI to avoid confusion.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function hide_settings_tab(before_http_headers_hook $hook): void {
        global $PAGE, $COURSE, $DB, $CFG;

        // Only apply to VLE format courses with an active course module context.
        if (empty($COURSE->id) || empty($COURSE->format) || $COURSE->format !== 'vle') {
            return;
        }

        // $PAGE->cm is set on activity view/edit pages (e.g. /mod/quiz/view.php).
        if (!$PAGE->cm) {
            return;
        }

        if (is_siteadmin()) {
            return;
        }

        $systemcontext = \context_system::instance();
        if (has_capability('moodle/course:manageactivities', $systemcontext)) {
            return;
        }

        require_once($CFG->dirroot . '/course/format/vle/lib.php');

        // course_modules.section stores the course_sections primary key (record ID).
        $sectioninfo = $DB->get_record('course_sections', ['id' => $PAGE->cm->section], 'id, course', IGNORE_MISSING);

        if (!$sectioninfo || format_vle_has_custom_permission($sectioninfo)) {
            return;
        }

        // User lacks permission for this section — mark the page so CSS hides the Settings tab.
        $PAGE->add_body_class('vle-hide-module-settings');
    }

    /**
     * Handles section-restricted users on course-level management pages.
     *
     * A section-restricted user is one who has moodle/course:manageactivities at course
     * level (not system level) — they can only edit activities in their assigned sections.
     * This method:
     *   1. Redirects them away from course-level pages that expose all activities
     *      (e.g. the bulk activity completion editor).
     *   2. On all other VLE course pages, adds a body class so CSS hides the tabs
     *      that link to those restricted pages.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function restrict_section_user_course_pages(before_http_headers_hook $hook): void {
        global $PAGE, $COURSE, $CFG;

        if (empty($COURSE->id) || empty($COURSE->format) || $COURSE->format !== 'vle') {
            return;
        }

        if (is_siteadmin()) {
            return;
        }

        $coursecontext = \context_course::instance($COURSE->id);
        $systemcontext = \context_system::instance();

        // Only applies to section-restricted users: they have course-level manageactivities
        // but NOT system-level — meaning they go through the section role check.
        // Users with format/vle:bulkedit are also exempt — they have broader course-level
        // edit rights and are expected to access course-wide management pages.
        if (!has_capability('moodle/course:manageactivities', $coursecontext)
            || has_capability('moodle/course:manageactivities', $systemcontext)
            || has_capability('format/vle:bulkedit', $coursecontext)) {
            return;
        }

        // Course-level management pages that expose all activities across all sections.
        // Section-restricted users must not access these.
        $restricted_patterns = [
            '#/course/(completion|bulkcompletion|defaultcompletion)\.php#',
        ];

        $scriptpath = $_SERVER['SCRIPT_NAME'] ?? '';
        foreach ($restricted_patterns as $pattern) {
            if (preg_match($pattern, $scriptpath)) {
                redirect(
                    new \moodle_url('/course/view.php', ['id' => $COURSE->id]),
                    get_string('accessdenied', 'admin'),
                    null,
                    \core\output\notification::NOTIFY_ERROR
                );
            }
        }

        // On all other pages, add a body class so CSS hides the tabs pointing to restricted pages.
        $PAGE->add_body_class('vle-section-restricted');
    }
}
