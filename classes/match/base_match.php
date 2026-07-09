<?php
namespace format_vle\match;

defined('MOODLE_INTERNAL') || die();

abstract class base_match {

    public static function get_all_types(): array {
        return [
            \format_vle\match\url_query::class,
            \format_vle\match\exact_text::class,
        ];
    }

    abstract public static function get_type(): string;
    abstract public static function get_label(): string;
    abstract public static function add_form_fields(\MoodleQuickForm $mform);
    abstract public static function prepare_data_for_db(\stdClass $data): void;

    /**
     * Processes the input and generates the replacement if there is a match.
     *
     * @param string $input The text or external URL to evaluate.
     * @param \stdClass $rule The complete rule record from the database.
     * @return string|null The resulting HTML, or null if it does not apply.
     */
    abstract public static function execute(string $input, \stdClass $rule): ?string;
}