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

namespace format_toolkit\output\courseformat;

use format_toolkit\features\view_manager;
use renderer_base;

/**
 * Base templatable trait for courseformat templateables supporting active view overrides.
 *
 * @package   format_toolkit
 * @copyright 2022 Andrew Lyons <andrew@nicols.co.uk>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait format_toolkit_named_templatable {
    /** @var \core_courseformat\base The course format. */
    protected $format;

    /**
     * Get the name of the template to use for this templatable.
     *
     * Delegates to the active course view subplugin when it provides an override for
     * the requested template path; otherwise falls back to format_toolkit/standard/.
     *
     * @param renderer_base $renderer The renderer requesting the template name.
     * @return string
     */
    public function get_template_name(renderer_base $renderer): string {
        $fullpath = str_replace('\\', '/', get_class($this));

        $specialrenderers = '@^.*/output/(local|courseformat|format_toolkit)/(?<template>.+)$@';
        $matches = null;

        if (preg_match($specialrenderers, $fullpath, $matches)) {
            $relative = $matches['template'];
            $activeview = view_manager::get_active_view_instance($this->format);
            if ($activeview !== null && $activeview->has_template($relative)) {
                return "{$activeview->get_component()}/{$relative}";
            }
            return "format_toolkit/standard/{$relative}";
        }

        throw new \coding_exception('Unable to determine template name for class ' . get_class($this));
    }
}
