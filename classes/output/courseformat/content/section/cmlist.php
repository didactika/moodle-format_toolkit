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
 * Contains the default activity list from a section.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_toolkit\output\courseformat\content\section;

use core_courseformat\base as course_format;
use core_courseformat\output\local\content\section\cmlist as cmlist_base;
use format_toolkit\features\view_manager;
use format_toolkit\output\courseformat\format_toolkit_named_templatable;
use section_info;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../format_toolkit_named_templatable.php');

/**
 * Base class to render a section activity list.
 *
 * @package   format_toolkit
 * @copyright 2020 Ferran Recio <ferran@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cmlist extends cmlist_base {
    use format_toolkit_named_templatable;

    /** @var course_format the course format class */
    protected $format;

    /** @var section_info the course section class */
    protected $section;

    /** @var array optional display options */
    protected $displayoptions;

    /** @var string the item output class name */
    protected $itemclass;

    /** @var string Optional move here output class. */
    protected $movehereclass;

    /**
     * Constructor.
     *
     * @param course_format $format the course format
     * @param section_info $section the section info
     * @param array $displayoptions optional extra display options
     */
    public function __construct(course_format $format, section_info $section, array $displayoptions = []) {
        $this->format = $format;
        $this->section = $section;
        $this->displayoptions = $displayoptions;

        // Get the necessary classes.
        $this->itemclass = $format->get_output_classname('content\\section\\cmitem');
    }

    /**
     * Exports activity list data, delegating to the active course view if it overrides cmlist data.
     *
     * @param \renderer_base $output The renderer instance.
     * @return stdClass Template data context.
     */
    public function export_for_template(\renderer_base $output): stdClass {
        $activeview = view_manager::get_active_view_instance($this->format);
        if ($activeview !== null) {
            $viewdata = $activeview->export_cmlist_data($this->section, $output, $this->format, $this->displayoptions);
            if ($viewdata !== null) {
                return $viewdata;
            }
        }

        return parent::export_for_template($output);
    }
}
