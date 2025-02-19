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
 * Base templatable class for coursformat templateables which are typically overridden by course formats.
 *
 * @package   format_vle
 * @copyright 2022 Andrew Lyons <andrew@nicols.co.uk>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait format_vle_templatable {

    /**
     * Get the name of the template to use for this templatable.
     *
     * @param \renderer_base $renderer The renderer requesting the template name
     * @return string
     */
    public function get_template_name(\renderer_base $renderer): string {
        $fullpath = str_replace('\\', '/', get_class($this));

        $specialrenderers = '@^.*/output/(local|format_vle)/(?<template>.+)$@';
        $matches = null;

        if (preg_match($specialrenderers, $fullpath, $matches)) {
            $templateBase = $this->is_allow_group_name_view() ? "format_vle/local/" : "core_courseformat/local/";
            return "$templateBase{$matches['template']}";
        }

        throw new \coding_exception("Unable to determine template name for class " . get_class($this));
    }

    private function is_allow_group_name_view() {
        global $USER;

        $format = $this->format;
        $course = $format->get_course();
        $user = $USER;

        $allowedrolesForGroupView = format_vle_get_allowed_roles_for_group_name_view() ;
        $userroles = format_vle_get_user_roles_in_course($user->id, $course->id);

        return !empty(array_intersect($userroles, $allowedrolesForGroupView));
    }


    /**
     * Export this data so it can be used as the context for a mustache template.
     *
     * @param \renderer_base $output typically, the renderer that's calling this function
     * @return stdClass data context for a mustache template
     */
    public function export_for_template(\renderer_base $output): stdClass {

        if ($this->is_allow_group_name_view()) {
            $data = $this->export_for_group_name_view_template($output);
        } else {
            $data = parent::export_for_template($output);
        }

        return $data;
    }

}
