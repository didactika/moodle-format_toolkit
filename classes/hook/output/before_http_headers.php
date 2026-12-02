<?php
namespace format_toolkit\hook\output;

use core\hook\output\before_http_headers as before_http_headers_hook;
use moodle_url;
require_once($CFG->dirroot.'/course/format/toolkit/constants.php');

use format_toolkit\CONSTANTS;

defined('MOODLE_INTERNAL') || die();

/**
 * Hook callback to redirect before HTTP headers are sent.
 */
final class before_http_headers {

    /**
     * Returns whether format_toolkit is installed and not running during initial site install.
     *
     * @return bool
     */
    private static function is_installed(): bool {
        if (function_exists('during_initial_install') && during_initial_install()) {
            return false;
        }
        return !empty(get_config('format_toolkit', 'version'));
    }

    /**
     * Executed just before the HTTP headers are sent.
     *
     * Redirects to the main course view if on a section view page for the 'toolkit' format
     * and the 'section_navigation_view' body class is not present.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function redirect_to_course(before_http_headers_hook $hook): void {
        global $PAGE, $COURSE;

        if (!self::is_installed()) {
            return;
        }

        if ($PAGE->pagetype === 'course-view-section-toolkit'
            && $COURSE->format === 'toolkit'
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
     * This method checks if the current page is a course view using the 'toolkit' format,
     * and if so, redirects the user to a specific course section.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function redirect_to_section(before_http_headers_hook $hook): void {
        global $PAGE, $COURSE;

        if (!self::is_installed()) {
            return;
        }

        if ($PAGE->pagetype === 'course-view-toolkit' && $COURSE->format === 'toolkit') {
            $format = course_get_format($COURSE);
            if ($format->get_active_view() == CONSTANTS::VIEW_SECTION_NAVIGATION) {
                $firstsectionid = format_toolkit_get_first_visible_section_id($COURSE);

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

        if (!self::is_installed()) {
            return;
        }

        if($COURSE->format === 'toolkit'){
            $format = course_get_format($PAGE->course);
            $activeview = $format->get_active_view();
            $PAGE->add_body_class(strtolower($activeview) . '_view');
        }
    }

    /**
     * Executes the before_http_headers hook across all active subplugins.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function execute_subplugins(before_http_headers_hook $hook): void {
        if (!self::is_installed()) {
            return;
        }

        \format_toolkit\features\feature_manager::execute_before_http_headers();
    }
}
