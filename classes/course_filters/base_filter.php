<?php
namespace format_vle\course_filters;

defined('MOODLE_INTERNAL') || die();

abstract class base_filter {

    /**
     * Mapping of Moodle modules to their special filter handler classes.
     * To extend a new module (e.g., 'quiz'), simply create its class and register it here.
     */
    public static function get_registered_handlers(): array {
        return [
            'url' => \format_vle\course_filters\mod_url::class,
        ];
    }

    abstract public static function get_module_name(): string;
    abstract public static function add_form_fields(\MoodleQuickForm $mform): void;
    abstract public static function prepare_data_for_db(\stdClass $data, array &$displayoptions): void;
    abstract public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool;
}
