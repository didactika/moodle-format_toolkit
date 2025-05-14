<?php

namespace format_vle;

defined('MOODLE_INTERNAL') || die();

class CONSTANTS {
    public const VIEW_STANDART           = 'STANDART';
    public const VIEW_SECTION_NAVIGATION = 'SECTION_NAVIGATION';
    public const VIEW_GROUP_VIEW         = 'GROUP_NAME';

    public const ALLOWED_VIEWS = [
        self::VIEW_STANDART           => self::VIEW_STANDART,
        self::VIEW_SECTION_NAVIGATION => self::VIEW_SECTION_NAVIGATION,
        self::VIEW_GROUP_VIEW         => self::VIEW_GROUP_VIEW,
    ];
}