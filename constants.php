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
 * Constants definition for format_toolkit.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit;

/**
 * Course format view constants.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class constants {
    /** @var string Standard course view identifier. */
    public const VIEW_STANDARD = 'STANDARD';

    /** @var string Section navigation view identifier. */
    public const VIEW_SECTION_NAVIGATION = 'SECTION_NAVIGATION';

    /** @var string Group name view identifier. */
    public const VIEW_GROUP_VIEW = 'GROUP_NAME';

    /** @var array Map of allowed view identifiers. */
    public const ALLOWED_VIEWS = [
        self::VIEW_STANDARD => self::VIEW_STANDARD,
        self::VIEW_SECTION_NAVIGATION => self::VIEW_SECTION_NAVIGATION,
        self::VIEW_GROUP_VIEW => self::VIEW_GROUP_VIEW,
    ];
}
