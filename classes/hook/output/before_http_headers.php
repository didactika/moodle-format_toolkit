<?php
namespace format_vle\hook\output;

use core\hook\output\before_http_headers as before_http_headers_hook;
use moodle_url;

defined('MOODLE_INTERNAL') || die();

/**
 * Hook callback to redirect before HTTP headers are sent.
 */
final class before_http_headers {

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
            if (format_vle_is_allow_section_navigation_view()) {
                $firstsectionid = format_vle_get_first_visible_section_id($COURSE);

                if ($firstsectionid) {
                    redirect(new \moodle_url('/course/section.php', ['id' => $firstsectionid]));
                } else {
                    redirect(new \moodle_url('/course/view.php', ['id' => $COURSE->id]));
                }
            }
        }
    }
}
