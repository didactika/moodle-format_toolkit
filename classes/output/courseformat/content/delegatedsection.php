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
 * Contains the default delegated section course format output class.
 *
 * @package   format_toolkit
 * @copyright 2024 Mikel Martín <mikel@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat\content;

use core_courseformat\output\local\content\delegatedsection as delegatedsection_base;
use format_toolkit\output\courseformat\format_toolkit_named_templatable;
use format_toolkit\output\interfaces\format_toolkit_export_templatable;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../format_toolkit_named_templatable.php');
require_once(__DIR__ . '/../../interfaces/format_toolkit_export_templatable.php');

/**
 * Base class to render a delegated section.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class delegatedsection extends delegatedsection_base implements format_toolkit_export_templatable {
    use format_toolkit_named_templatable;
}
