<?php

namespace format_toolkit;

defined('MOODLE_INTERNAL') || die();

class CONSTANTS {
    public const VIEW_STANDARD           = 'STANDARD';
    public const VIEW_SECTION_NAVIGATION = 'SECTION_NAVIGATION';
    public const VIEW_GROUP_VIEW         = 'GROUP_NAME';

    public const ALLOWED_VIEWS = [
        self::VIEW_STANDARD           => self::VIEW_STANDARD,
        self::VIEW_SECTION_NAVIGATION => self::VIEW_SECTION_NAVIGATION,
        self::VIEW_GROUP_VIEW         => self::VIEW_GROUP_VIEW,
    ];
}
