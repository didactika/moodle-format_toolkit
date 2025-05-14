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

namespace format_vle\output\courseformat;

use stdClass;

/**
 * Base templatable class for courseformat templateables which are typically overridden by course formats.
 *
 * @package   format_vle
 * @copyright 2022 Andrew Lyons <andrew@nicols.co.uk>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait format_vle_named_templatable {
    protected $format;
    /**
     * Get the name of the template to use for this templatable.
     *
     * @param \renderer_base $renderer The renderer requesting the template name
     * @return string
     */
    public function get_template_name(\renderer_base $renderer): string {
        $fullpath = str_replace('\\', '/', get_class($this));

        $specialrenderers = '@^.*/output/(local|courseformat|format_vle)/(?<template>.+)$@';
        $matches = null;

        if (preg_match($specialrenderers, $fullpath, $matches)) {
            if (format_vle_is_allow_group_name_view()) {
                $templateBase = "format_vle/group_name/";
            } else if (format_vle_is_allow_section_navigation_view()) {
                $templateBase = "format_vle/section_navigation/";
            } else {
                $templateBase = "format_vle/local/";
            }
            return "$templateBase{$matches['template']}";
        }

        throw new \coding_exception("Unable to determine template name for class " . get_class($this));
    }

    /**
     * Exports data for the group name view template.
     *
     * @param renderer_base $output The renderer instance.
     * @return stdClass The exported data.
     */
    public function export_for_group_name_view_template(\renderer_base $output): stdClass {
        return parent::export_for_template($output);
    }

    /**
     * Exports data for the group name view template.
     *
     * @param renderer_base $output The renderer instance.
     * @return stdClass The exported data.
     */
    public function export_for_section_navigation_view_template(\renderer_base $output): stdClass {
        return parent::export_for_template($output);
    }


    /**
     * Export this data so it can be used as the context for a mustache template.
     *
     * @param \renderer_base $output typically, the renderer that's calling this function
     * @return stdClass data context for a mustache template
     */
    public function export_for_template(\renderer_base $output): stdClass {
        if (format_vle_is_allow_standart_view()) {
            $data = parent::export_for_template($output);
        } else if (format_vle_is_allow_section_navigation_view()) {
            $data = $this->export_for_section_navigation_view_template($output);
        } else if(format_vle_is_allow_group_name_view()) {
            $data = $this->export_for_group_name_view_template($output);
        }
            
        return $data;
    }

}
