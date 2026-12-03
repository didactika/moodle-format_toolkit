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

namespace format_toolkit\features;

use context;
use context_course;
use context_system;
use core_courseformat\base as course_format;
use stdClass;

/**
 * Manages discovery, capability filtering, role priority configuration, and
 * deterministic single-view resolution for format_toolkit course views.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class view_manager {
    /** @var string Identifier for the built-in standard course view. */
    public const VIEW_STANDARD = 'standard';

    /** @var string Config key storing comma-separated role IDs shown in course format dropdowns. */
    public const CONFIG_VISIBLE_ROLES = 'view_visible_roles';

    /** @var string Config key storing comma-separated role IDs in priority order (highest first). */
    public const CONFIG_ROLE_PRIORITY = 'view_role_priority';

    /** @var array<string, string> Cached resolved active view keyed by courseid:userid:isediting. */
    private static array $resolvedcache = [];

    /** @var int[]|null Cached visible role IDs. */
    private static ?array $visiblecache = null;

    /** @var int[]|null Cached ordered role priority IDs. */
    private static ?array $prioritycache = null;

    /**
     * Clears per-request caches.
     */
    public static function reset_cache(): void {
        self::$resolvedcache = [];
        self::$visiblecache = null;
        self::$prioritycache = null;
    }

    /**
     * Returns all enabled, runnable exclusive course view instances keyed by view ID.
     *
     * @return view_base[]
     */
    public static function get_all_views(): array {
        $views = [];
        foreach (feature_manager::get_all_features() as $feature) {
            if ($feature instanceof view_base) {
                $views[$feature->get_view_id()] = $feature;
            }
        }
        return $views;
    }

    /**
     * Returns an active course view instance by view ID, or null for standard/unavailable views.
     *
     * @param string $viewid View identifier or component name.
     * @return view_base|null
     */
    public static function get_view(string $viewid): ?view_base {
        if ($viewid === '' || $viewid === self::VIEW_STANDARD) {
            return null;
        }
        $views = self::get_all_views();
        return $views[$viewid] ?? null;
    }

    /**
     * Returns all roles assignable at course context level, ordered by configured priority.
     *
     * @return stdClass[] Role records keyed by role ID.
     */
    public static function get_assignable_course_roles(): array {
        $allroles = self::fetch_raw_course_roles();
        $orderedids = self::get_role_priority_order($allroles);

        $ordered = [];
        foreach ($orderedids as $roleid) {
            if (isset($allroles[$roleid])) {
                $ordered[$roleid] = $allroles[$roleid];
            }
        }
        return $ordered;
    }

    /**
     * Fetches raw course-context assignable role records sorted by core role.sortorder.
     *
     * @return stdClass[] Role records keyed by role ID.
     */
    private static function fetch_raw_course_roles(): array {
        $allroles = function_exists('get_all_roles') ? get_all_roles() : [];
        if (empty($allroles)) {
            return [];
        }

        if (function_exists('get_roles_for_contextlevels')) {
            $courselevelroles = get_roles_for_contextlevels(CONTEXT_COURSE);
            if (!empty($courselevelroles)) {
                $allowedids = array_flip(array_map('intval', $courselevelroles));
                $allroles = array_intersect_key($allroles, $allowedids);
            }
        }

        if (function_exists('role_fix_names') && class_exists('context_system')) {
            $allroles = role_fix_names($allroles, context_system::instance(), ROLENAME_ORIGINAL);
        }

        $result = [];
        foreach ($allroles as $role) {
            $roleid = (int)$role->id;
            if (!isset($role->localname) || $role->localname === '') {
                $role->localname = $role->name !== '' ? $role->name : $role->shortname;
            }
            $result[$roleid] = $role;
        }
        return $result;
    }

    /**
     * Returns course-assignable role IDs ordered from highest priority to lowest.
     *
     * @param stdClass[]|null $rawroles Optional pre-fetched raw role records.
     * @return int[]
     */
    public static function get_role_priority_order(?array $rawroles = null): array {
        if ($rawroles === null && self::$prioritycache !== null) {
            return self::$prioritycache;
        }

        $roles = $rawroles ?? self::fetch_raw_course_roles();
        $validids = array_keys($roles);

        $configured = function_exists('get_config')
            ? get_config('format_toolkit', self::CONFIG_ROLE_PRIORITY)
            : false;

        $ordered = [];
        $seen = [];

        if (is_string($configured) && $configured !== '') {
            foreach (explode(',', $configured) as $rawid) {
                $roleid = (int)trim($rawid);
                if ($roleid > 0 && isset($roles[$roleid]) && !isset($seen[$roleid])) {
                    $ordered[] = $roleid;
                    $seen[$roleid] = true;
                }
            }
        }

        foreach ($validids as $roleid) {
            if (!isset($seen[$roleid])) {
                $ordered[] = $roleid;
                $seen[$roleid] = true;
            }
        }

        if ($rawroles === null) {
            self::$prioritycache = $ordered;
        }

        return $ordered;
    }

    /**
     * Returns role IDs configured to appear as per-role dropdowns in course settings.
     *
     * Defaults to all course-assignable roles when no explicit selection has been saved yet.
     *
     * @return int[] Role IDs ordered by configured role priority.
     */
    public static function get_visible_role_ids(): array {
        if (self::$visiblecache !== null) {
            return self::$visiblecache;
        }

        $priorityorder = self::get_role_priority_order();
        $configured = function_exists('get_config')
            ? get_config('format_toolkit', self::CONFIG_VISIBLE_ROLES)
            : false;

        if ($configured === false || $configured === null) {
            self::$visiblecache = $priorityorder;
            return self::$visiblecache;
        }

        if ($configured === '') {
            self::$visiblecache = [];
            return self::$visiblecache;
        }

        $selectedmap = [];
        foreach (explode(',', (string)$configured) as $rawid) {
            $roleid = (int)trim($rawid);
            if ($roleid > 0) {
                $selectedmap[$roleid] = true;
            }
        }

        $visible = [];
        foreach ($priorityorder as $roleid) {
            if (isset($selectedmap[$roleid])) {
                $visible[] = $roleid;
            }
        }

        self::$visiblecache = $visible;
        return self::$visiblecache;
    }

    /**
     * Persists role priority order and visible role IDs in plugin configuration.
     *
     * @param int[] $priorityids Ordered role IDs (highest priority first).
     * @param int[] $visibleids Role IDs enabled in course format dropdowns.
     */
    public static function save_role_settings(array $priorityids, array $visibleids): void {
        $roles = self::fetch_raw_course_roles();

        $cleanpriority = [];
        $seen = [];
        foreach ($priorityids as $rawid) {
            $roleid = (int)$rawid;
            if ($roleid > 0 && isset($roles[$roleid]) && !isset($seen[$roleid])) {
                $cleanpriority[] = $roleid;
                $seen[$roleid] = true;
            }
        }
        foreach (array_keys($roles) as $roleid) {
            if (!isset($seen[$roleid])) {
                $cleanpriority[] = $roleid;
                $seen[$roleid] = true;
            }
        }

        $cleanvisible = [];
        $visibleseen = [];
        foreach ($visibleids as $rawid) {
            $roleid = (int)$rawid;
            if ($roleid > 0 && isset($roles[$roleid]) && !isset($visibleseen[$roleid])) {
                $cleanvisible[] = $roleid;
                $visibleseen[$roleid] = true;
            }
        }

        set_config(self::CONFIG_ROLE_PRIORITY, implode(',', $cleanpriority), 'format_toolkit');
        set_config(self::CONFIG_VISIBLE_ROLES, implode(',', $cleanvisible), 'format_toolkit');
        self::reset_cache();
    }

    /**
     * Resets role priority and visibility configuration back to Moodle defaults.
     */
    public static function reset_role_settings(): void {
        unset_config(self::CONFIG_ROLE_PRIORITY, 'format_toolkit');
        unset_config(self::CONFIG_VISIBLE_ROLES, 'format_toolkit');
        self::reset_cache();
    }

    /**
     * Checks whether a user is allowed to select or assign a given view in the given context.
     *
     * @param string $viewid View identifier ('standard' or view component).
     * @param context $context Course or category context.
     * @param int|null $userid Optional user ID (defaults to current user).
     * @return bool
     */
    public static function can_user_select_view(string $viewid, context $context, ?int $userid = null): bool {
        if ($viewid === self::VIEW_STANDARD) {
            return true;
        }

        $view = self::get_view($viewid);
        if (!$view) {
            return false;
        }

        $cap = $view->get_required_capability();
        if ($cap === null || $cap === '') {
            return true;
        }

        if ($userid === null) {
            return has_capability($cap, $context);
        }
        return has_capability($cap, $context, $userid);
    }

    /**
     * Returns views selectable in course settings for the given context and user.
     *
     * @param context $context Course or category context.
     * @param int|null $userid Optional user ID (defaults to current user).
     * @return array<string, string> Map of viewid => localized label.
     */
    public static function get_selectable_views(context $context, ?int $userid = null): array {
        $standardlabel = function_exists('get_string_manager')
            && get_string_manager()->string_exists('view_standard', 'format_toolkit')
                ? get_string('view_standard', 'format_toolkit')
                : 'Standard view';

        $choices = [
            self::VIEW_STANDARD => $standardlabel,
        ];

        foreach (self::get_all_views() as $viewid => $view) {
            if (self::can_user_select_view($viewid, $context, $userid)) {
                $choices[$viewid] = $view->get_view_name();
            }
        }

        return $choices;
    }

    /**
     * Resolves a single exclusive course view ID for a format instance and user.
     *
     * Resolution rules (deterministic, single winner):
     * 1. Collect all course role assignments for the user (including inherited parent roles).
     * 2. Sort assigned roles by configured role priority order.
     * 3. Return the first non-empty role override whose view is 'standard' or an enabled view.
     * 4. Otherwise fall back to the course 'defaultlayout' option.
     * 5. If editing mode is active and the selected view does not support editing, fall back to 'standard'.
     *
     * @param course_format $format Course format instance.
     * @param int|null $userid Optional user ID (defaults to global $USER->id).
     * @return string View ID ('standard' or active view component name).
     */
    public static function resolve_active_view(course_format $format, ?int $userid = null): string {
        global $PAGE, $USER;

        if ($userid === null) {
            $userid = !empty($USER->id) ? (int)$USER->id : 0;
        }

        $courseid = (int)$format->get_courseid();
        $siteid = defined('SITEID') ? (int)SITEID : 1;
        if ($courseid <= 0 || $courseid === $siteid) {
            return self::VIEW_STANDARD;
        }

        $isediting = isset($PAGE) && method_exists($PAGE, 'user_is_editing') && $PAGE->user_is_editing();
        $cachekey = "{$courseid}:{$userid}:" . ($isediting ? '1' : '0');
        if (isset(self::$resolvedcache[$cachekey])) {
            return self::$resolvedcache[$cachekey];
        }

        $options = $format->get_format_options();
        $candidate = '';

        $context = context_course::instance($courseid, IGNORE_MISSING);
        if ($context && $userid > 0 && function_exists('get_user_roles')) {
            $assignments = get_user_roles($context, $userid, true);
            if (!empty($assignments)) {
                $userroleids = [];
                foreach ($assignments as $ra) {
                    $userroleids[(int)$ra->roleid] = true;
                }

                $priorityorder = self::get_role_priority_order();
                $ordereduserroles = [];
                $seen = [];
                foreach ($priorityorder as $roleid) {
                    if (isset($userroleids[$roleid])) {
                        $ordereduserroles[] = $roleid;
                        $seen[$roleid] = true;
                    }
                }
                foreach (array_keys($userroleids) as $roleid) {
                    if (!isset($seen[$roleid])) {
                        $ordereduserroles[] = $roleid;
                    }
                }

                foreach ($ordereduserroles as $roleid) {
                    $optkey = "rolelayout_{$roleid}";
                    if (!empty($options[$optkey]) && is_string($options[$optkey])) {
                        $val = $options[$optkey];
                        if ($val === self::VIEW_STANDARD || self::get_view($val) !== null) {
                            $candidate = $val;
                            break;
                        }
                    }
                }
            }
        }

        if ($candidate === '' && !empty($options['defaultlayout']) && is_string($options['defaultlayout'])) {
            $defaultval = $options['defaultlayout'];
            if ($defaultval === self::VIEW_STANDARD || self::get_view($defaultval) !== null) {
                $candidate = $defaultval;
            }
        }

        if ($candidate === '') {
            $candidate = self::VIEW_STANDARD;
        }

        if ($isediting && $candidate !== self::VIEW_STANDARD) {
            $view = self::get_view($candidate);
            if (!$view || !$view->supports_editing()) {
                $candidate = self::VIEW_STANDARD;
            }
        }

        self::$resolvedcache[$cachekey] = $candidate;
        return $candidate;
    }

    /**
     * Resolves and returns the active view_base instance, or null when using standard view.
     *
     * @param course_format $format Course format instance.
     * @param int|null $userid Optional user ID (defaults to current user).
     * @return view_base|null
     */
    public static function get_active_view_instance(course_format $format, ?int $userid = null): ?view_base {
        $viewid = self::resolve_active_view($format, $userid);
        return self::get_view($viewid);
    }

    /**
     * Applies body classes, loads assets, and runs before_http_headers ONLY for the active view.
     *
     * @param stdClass $course Course record.
     * @return string Active view ID ('standard' or view component name).
     */
    public static function execute_active_view_before_http_headers(stdClass $course): string {
        global $PAGE;

        $format = course_get_format($course);
        $viewid = self::resolve_active_view($format);
        $view = self::get_view($viewid);

        if (!$view) {
            if (!empty($PAGE)) {
                $PAGE->add_body_class('toolkit-view-standard');
                $PAGE->add_body_class('standard_view');
            }
            return self::VIEW_STANDARD;
        }

        if (!empty($PAGE)) {
            foreach ($view->get_body_classes() as $bodyclass) {
                $PAGE->add_body_class($bodyclass);
            }
            $view->load_assets($PAGE);
        }

        $view->before_http_headers_for_view($course);
        return $viewid;
    }
}
