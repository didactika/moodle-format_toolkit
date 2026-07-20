<?php
namespace format_vle\course_filters;

defined('MOODLE_INTERNAL') || die();

abstract class base_filter {

    public static function get_all_types(): array {
        return [
            \format_vle\course_filters\url_query::class,
            \format_vle\course_filters\exact_text::class,
        ];
    }

    abstract public static function get_type(): string;
    abstract public static function get_label(): string;
    abstract public static function add_form_fields(\MoodleQuickForm $mform);
    abstract public static function prepare_data_for_db(\stdClass $data): void;

    /**
     * Evaluates the module and applies the necessary modifications to the template object.
     *
     * @param \stdClass $data Data for the Mustache template.
     * @param \cm_info $mod Information about the current Moodle module.
     * @param \stdClass $rule Rule record from the database.
     * @return bool True if processing of other rules should stop, false if it should continue.
     */
    abstract public static function apply_rule(\stdClass $data, \cm_info $mod, \stdClass $rule): bool;
}
