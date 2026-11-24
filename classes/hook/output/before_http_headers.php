<?php
namespace format_vle\hook\output;

use core\hook\output\before_http_headers as before_http_headers_hook;
use moodle_url;
require_once($CFG->dirroot.'/course/format/vle/constants.php');

use format_vle\CONSTANTS;

defined('MOODLE_INTERNAL') || die();

    /**
     * Executes the before_http_headers hook across all active subplugins.
     *
     * @param before_http_headers_hook $hook The hook context object.
     */
    public static function execute_subplugins(before_http_headers_hook $hook): void {
        \format_vle\feature_manager::execute_before_http_headers();
    }
}
