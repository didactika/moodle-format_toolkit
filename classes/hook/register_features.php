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

namespace format_toolkit\hook;

use core\hook\described_hook;
use format_toolkit\features\feature_base;

/**
 * Hook allowing external plugins to register tools and course views with format_toolkit.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class register_features implements described_hook {
    /** @var feature_base[] Registered feature instances keyed by frankenstyle component. */
    private array $features = [];

    /**
     * Registers a feature (tool, layout extension, or exclusive course view) with format_toolkit.
     *
     * @param feature_base $feature Feature instance to register.
     */
    public function register(feature_base $feature): void {
        $this->features[$feature->get_component()] = $feature;
    }

    /**
     * Returns all registered feature instances keyed by component name.
     *
     * @return feature_base[]
     */
    public function get_features(): array {
        return $this->features;
    }

    /**
     * Describes the hook purpose for the Moodle Hooks overview admin page.
     *
     * @return string
     */
    public static function get_hook_description(): string {
        return 'Allows external plugins to register tools and course views for format_toolkit.';
    }

    /**
     * Returns tags categorizing this hook.
     *
     * @return string[]
     */
    public static function get_hook_tags(): array {
        return ['courseformat', 'format_toolkit'];
    }
}
