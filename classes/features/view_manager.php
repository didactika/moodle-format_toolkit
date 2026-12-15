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

    /** @var string Config key storing global site default view ID. */
    public const CONFIG_SITE_DEFAULT = 'view_site_default';

    /** @var string Config key storing JSON map of roleid => default view ID at site level. */
    public const CONFIG_ROLE_DEFAULTS = 'view_role_defaults';

    /** @var string Config key storing JSON list of ordered cohort view rules. */
    public const CONFIG_COHORT_RULES = 'view_cohort_rules';

    /** @var array<string, string> Cached resolved active view keyed by courseid:userid:isediting. */
    private static array $resolvedcache = [];

    /** @var int[]|null Cached visible role IDs. */
    private static ?array $visiblecache = null;

    /** @var int[]|null Cached ordered role priority IDs. */
    private static ?array $prioritycache = null;

    /** @var string|null Cached global site default view ID. */
    private static ?string $sitedefaultcache = null;

    /** @var array<int, string>|null Cached site per-role default views. */
    private static ?array $roledefaultscache = null;

    /** @var array|null Cached cohort rules list. */
    private static ?array $cohortrulescache = null;

    /** @var array<int, array<int, bool>> Cached cohort ID maps keyed by userid. */
    private static array $usercohortcache = [];

    /** @var array<int, array<int, bool>> Cached category ancestry maps keyed by categoryid. */
    private static array $catancestrycache = [];

    /**
     * Clears per-request caches.
     */
    public static function reset_cache(): void {
        self::$resolvedcache = [];
        self::$visiblecache = null;
        self::$prioritycache = null;
        self::$sitedefaultcache = null;
        self::$roledefaultscache = null;
        self::$cohortrulescache = null;
        self::$usercohortcache = [];
        self::$catancestrycache = [];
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
     * Checks whether a view ID is either 'standard' or an active, runnable view plugin.
     *
     * @param string $viewid Candidate view identifier.
     * @return bool
     */
    public static function is_valid_view_id(string $viewid): bool {
        return $viewid === self::VIEW_STANDARD || self::get_view($viewid) !== null;
    }

    /**
     * Returns the human-readable display name for a view ID.
     *
     * @param string $viewid View identifier ('standard' or view component name).
     * @return string
     */
    public static function get_view_display_name(string $viewid): string {
        if ($viewid === '' || $viewid === self::VIEW_STANDARD) {
            return function_exists('get_string_manager')
                && get_string_manager()->string_exists('view_standard', 'format_toolkit')
                    ? get_string('view_standard', 'format_toolkit')
                    : 'Standard view';
        }

        $view = self::get_view($viewid);
        return $view ? $view->get_view_name() : $viewid;
    }

    /**
     * Returns the configured global site default view ID, falling back to 'standard'.
     *
     * @return string
     */
    public static function get_site_default_view(): string {
        if (self::$sitedefaultcache !== null) {
            return self::$sitedefaultcache;
        }

        $configured = function_exists('get_config')
            ? get_config('format_toolkit', self::CONFIG_SITE_DEFAULT)
            : false;

        $resolved = self::VIEW_STANDARD;
        if (is_string($configured) && $configured !== '' && self::is_valid_view_id($configured)) {
            $resolved = $configured;
        }

        self::$sitedefaultcache = $resolved;
        return self::$sitedefaultcache;
    }

    /**
     * Returns site-level default view overrides configured per role ID.
     *
     * @return array<int, string> Map of roleid => viewid.
     */
    public static function get_role_default_views(): array {
        if (self::$roledefaultscache !== null) {
            return self::$roledefaultscache;
        }

        $configured = function_exists('get_config')
            ? get_config('format_toolkit', self::CONFIG_ROLE_DEFAULTS)
            : false;

        $result = [];
        if (is_string($configured) && $configured !== '') {
            $decoded = json_decode($configured, true);
            if (is_array($decoded)) {
                foreach ($decoded as $rawroleid => $viewid) {
                    $roleid = (int)$rawroleid;
                    if ($roleid > 0 && is_string($viewid) && $viewid !== '') {
                        $result[$roleid] = $viewid;
                    }
                }
            }
        }

        self::$roledefaultscache = $result;
        return self::$roledefaultscache;
    }

    /**
     * Persists role priority order, course-form visibility, and optional site/role defaults.
     *
     * @param int[] $priorityids Ordered role IDs (highest priority first).
     * @param int[] $visibleids Role IDs shown as configurable in course settings.
     * @param array|null $roledefaults Optional map of roleid => site default view ID.
     * @param string|null $sitedefault Optional global site default view ID.
     */
    public static function save_role_settings(
        array $priorityids,
        array $visibleids,
        ?array $roledefaults = null,
        ?string $sitedefault = null
    ): void {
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

        if ($roledefaults !== null) {
            $cleanroledefaults = [];
            foreach ($roledefaults as $rawroleid => $rawviewid) {
                $roleid = (int)$rawroleid;
                $viewid = trim((string)$rawviewid);
                if ($roleid > 0 && isset($roles[$roleid]) && $viewid !== '' && self::is_valid_view_id($viewid)) {
                    $cleanroledefaults[$roleid] = $viewid;
                }
            }
            set_config(self::CONFIG_ROLE_DEFAULTS, json_encode($cleanroledefaults), 'format_toolkit');
        }

        if ($sitedefault !== null) {
            $cleansite = trim($sitedefault);
            if (!self::is_valid_view_id($cleansite)) {
                $cleansite = self::VIEW_STANDARD;
            }
            set_config(self::CONFIG_SITE_DEFAULT, $cleansite, 'format_toolkit');
        }

        self::reset_cache();
    }

    /**
     * Updates only the role priority order while preserving visibility and default view settings.
     *
     * @param int[] $priorityids Ordered role IDs (highest priority first).
     */
    public static function save_role_priority_order(array $priorityids): void {
        $roles = self::fetch_raw_course_roles();
        $existingorder = self::get_role_priority_order($roles);

        $cleanpriority = [];
        $seen = [];
        foreach ($priorityids as $rawid) {
            $roleid = (int)$rawid;
            if ($roleid > 0 && isset($roles[$roleid]) && !isset($seen[$roleid])) {
                $cleanpriority[] = $roleid;
                $seen[$roleid] = true;
            }
        }
        foreach ($existingorder as $roleid) {
            if (!isset($seen[$roleid])) {
                $cleanpriority[] = $roleid;
                $seen[$roleid] = true;
            }
        }

        set_config(self::CONFIG_ROLE_PRIORITY, implode(',', $cleanpriority), 'format_toolkit');
        self::reset_cache();
    }

    /**
     * Resets role priority, course-form visibility, and site/role default views back to defaults.
     */
    public static function reset_role_settings(): void {
        unset_config(self::CONFIG_ROLE_PRIORITY, 'format_toolkit');
        unset_config(self::CONFIG_VISIBLE_ROLES, 'format_toolkit');
        unset_config(self::CONFIG_ROLE_DEFAULTS, 'format_toolkit');
        unset_config(self::CONFIG_SITE_DEFAULT, 'format_toolkit');
        self::reset_cache();
    }

    /**
     * Returns configured cohort view rules in priority order (highest priority first).
     *
     * Each item is ['id' => string, 'cohortid' => int, 'roleid' => int, 'categoryid' => int, 'viewid' => string].
     *
     * @return array[]
     */
    public static function get_cohort_rules(): array {
        if (self::$cohortrulescache !== null) {
            return self::$cohortrulescache;
        }

        $configured = function_exists('get_config')
            ? get_config('format_toolkit', self::CONFIG_COHORT_RULES)
            : false;

        $rules = [];
        if (is_string($configured) && $configured !== '') {
            $decoded = json_decode($configured, true);
            if (is_array($decoded)) {
                foreach ($decoded as $entry) {
                    $normalized = self::normalize_cohort_rule($entry);
                    if ($normalized !== null) {
                        $rules[] = $normalized;
                    }
                }
            }
        }

        self::$cohortrulescache = $rules;
        return self::$cohortrulescache;
    }

    /**
     * Normalizes a single cohort rule entry, returning null when required fields are invalid.
     *
     * @param mixed $entry Raw rule array or object.
     * @return array|null
     */
    private static function normalize_cohort_rule(mixed $entry): ?array {
        if (is_object($entry)) {
            $entry = (array)$entry;
        }
        if (!is_array($entry)) {
            return null;
        }

        $cohortid = isset($entry['cohortid']) ? (int)$entry['cohortid'] : 0;
        $roleid = isset($entry['roleid']) ? max(0, (int)$entry['roleid']) : 0;
        $categoryid = isset($entry['categoryid']) ? max(0, (int)$entry['categoryid']) : 0;
        $viewid = isset($entry['viewid']) ? trim((string)$entry['viewid']) : '';

        if ($cohortid <= 0 || $viewid === '') {
            return null;
        }

        $rawid = isset($entry['id']) ? (string)$entry['id'] : '';
        $id = preg_replace('/[^a-zA-Z0-9_-]/', '', $rawid);
        if ($id === '') {
            $id = 'cr_' . bin2hex(random_bytes(6));
        }

        return [
            'id' => $id,
            'cohortid' => $cohortid,
            'roleid' => $roleid,
            'categoryid' => $categoryid,
            'viewid' => $viewid,
        ];
    }

    /**
     * Persists the ordered list of cohort view rules.
     *
     * @param array[] $rules Ordered list of rule definitions.
     */
    public static function save_cohort_rules(array $rules): void {
        $clean = [];
        $seenids = [];
        foreach ($rules as $entry) {
            $normalized = self::normalize_cohort_rule($entry);
            if ($normalized !== null && !isset($seenids[$normalized['id']])) {
                $seenids[$normalized['id']] = true;
                $clean[] = $normalized;
            }
        }

        set_config(self::CONFIG_COHORT_RULES, json_encode($clean), 'format_toolkit');
        self::reset_cache();
    }

    /**
     * Checks whether a cohort view rule already exists for the same cohort, role filter, and category scope.
     *
     * @param int $cohortid Cohort ID.
     * @param int $roleid Optional role ID filter (0 = any role).
     * @param int $categoryid Optional category scope ID (0 = entire site).
     * @param string|null $excluderuleid Optional rule ID to exclude when checking during updates.
     * @return bool
     */
    public static function cohort_rule_exists(
        int $cohortid,
        int $roleid,
        int $categoryid,
        ?string $excluderuleid = null
    ): bool {
        foreach (self::get_cohort_rules() as $rule) {
            if ($excluderuleid !== null && $rule['id'] === $excluderuleid) {
                continue;
            }
            if (
                (int)$rule['cohortid'] === $cohortid
                && (int)$rule['roleid'] === $roleid
                && (int)$rule['categoryid'] === $categoryid
            ) {
                return true;
            }
        }
        return false;
    }

    /**
     * Validates and appends a new cohort view rule.
     *
     * @param int $cohortid Cohort ID.
     * @param int $roleid Optional role ID filter (0 = any role).
     * @param int $categoryid Optional category scope ID (0 = entire site).
     * @param string $viewid View ID to apply when matched.
     * @return bool True if added, false if validation failed or a duplicate exists.
     */
    public static function add_cohort_rule(int $cohortid, int $roleid, int $categoryid, string $viewid): bool {
        $viewid = trim($viewid);
        if (
            $cohortid <= 0
            || $roleid < 0
            || $categoryid < 0
            || !self::is_valid_view_id($viewid)
            || self::cohort_rule_exists($cohortid, $roleid, $categoryid)
        ) {
            return false;
        }

        $rules = self::get_cohort_rules();
        $rules[] = [
            'id' => 'cr_' . bin2hex(random_bytes(6)),
            'cohortid' => $cohortid,
            'roleid' => $roleid,
            'categoryid' => $categoryid,
            'viewid' => $viewid,
        ];
        self::save_cohort_rules($rules);
        return true;
    }

    /**
     * Validates and updates an existing cohort view rule in place.
     *
     * @param string $ruleid Rule identifier.
     * @param int $cohortid Cohort ID.
     * @param int $roleid Optional role ID filter (0 = any role).
     * @param int $categoryid Optional category scope ID (0 = entire site).
     * @param string $viewid View ID to apply when matched.
     * @return bool True if updated, false if validation failed, rule was not found, or duplicate exists.
     */
    public static function update_cohort_rule(
        string $ruleid,
        int $cohortid,
        int $roleid,
        int $categoryid,
        string $viewid
    ): bool {
        $ruleid = trim($ruleid);
        $viewid = trim($viewid);
        if (
            $ruleid === ''
            || $cohortid <= 0
            || $roleid < 0
            || $categoryid < 0
            || !self::is_valid_view_id($viewid)
            || self::cohort_rule_exists($cohortid, $roleid, $categoryid, $ruleid)
        ) {
            return false;
        }

        $rules = self::get_cohort_rules();
        $updated = false;
        foreach ($rules as &$rule) {
            if ($rule['id'] === $ruleid) {
                $rule['cohortid'] = $cohortid;
                $rule['roleid'] = $roleid;
                $rule['categoryid'] = $categoryid;
                $rule['viewid'] = $viewid;
                $updated = true;
                break;
            }
        }
        unset($rule);

        if (!$updated) {
            return false;
        }

        self::save_cohort_rules($rules);
        return true;
    }

    /**
     * Removes a cohort rule by its rule ID.
     *
     * @param string $ruleid Rule identifier.
     */
    public static function delete_cohort_rule(string $ruleid): void {
        $rules = array_values(array_filter(
            self::get_cohort_rules(),
            static fn(array $rule): bool => $rule['id'] !== $ruleid
        ));
        self::save_cohort_rules($rules);
    }

    /**
     * Moves a cohort rule one position up (direction < 0) or down (direction > 0).
     *
     * @param string $ruleid Rule identifier.
     * @param int $direction Negative to move up, positive to move down.
     */
    public static function move_cohort_rule(string $ruleid, int $direction): void {
        if ($direction === 0) {
            return;
        }

        $rules = self::get_cohort_rules();
        $targetidx = null;
        foreach ($rules as $idx => $rule) {
            if ($rule['id'] === $ruleid) {
                $targetidx = $idx;
                break;
            }
        }
        if ($targetidx === null) {
            return;
        }

        $swapidx = $direction < 0 ? $targetidx - 1 : $targetidx + 1;
        if ($swapidx < 0 || $swapidx >= count($rules)) {
            return;
        }

        $tmp = $rules[$swapidx];
        $rules[$swapidx] = $rules[$targetidx];
        $rules[$targetidx] = $tmp;
        self::save_cohort_rules($rules);
    }

    /**
     * Reorders cohort rules to match the submitted rule ID sequence.
     *
     * @param string[] $orderedids Ordered list of cohort rule identifiers.
     */
    public static function reorder_cohort_rules(array $orderedids): void {
        $rules = self::get_cohort_rules();
        if (empty($rules)) {
            return;
        }

        $byid = [];
        foreach ($rules as $rule) {
            $byid[$rule['id']] = $rule;
        }

        $reordered = [];
        $seen = [];
        foreach ($orderedids as $rawid) {
            $id = trim((string)$rawid);
            if ($id !== '' && isset($byid[$id]) && !isset($seen[$id])) {
                $reordered[] = $byid[$id];
                $seen[$id] = true;
            }
        }
        foreach ($rules as $rule) {
            if (!isset($seen[$rule['id']])) {
                $reordered[] = $rule;
                $seen[$rule['id']] = true;
            }
        }

        self::save_cohort_rules($reordered);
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
        $choices = [
            self::VIEW_STANDARD => self::get_view_display_name(self::VIEW_STANDARD),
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
     * 1. Collect all course role assignments for the user ordered by configured role priority.
     * 2. Course per-role override ('rolelayout_{roleid}'), in role priority order.
     * 3. Course explicit default ('defaultlayout'), when set and non-empty.
     * 4. Cohort rules (Scenario A), in configured rule priority order (cohort + optional role + optional category).
     * 5. Site per-role default ('view_role_defaults'), in role priority order.
     * 6. Site global default ('view_site_default'), or 'standard'.
     * 7. If editing mode is active and the selected view does not support editing, fall back to 'standard'.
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
        $userroleids = [];
        $ordereduserroles = [];

        $context = context_course::instance($courseid, IGNORE_MISSING);
        if ($context && $userid > 0 && function_exists('get_user_roles')) {
            $assignments = get_user_roles($context, $userid, true);
            if (!empty($assignments)) {
                foreach ($assignments as $ra) {
                    $userroleids[(int)$ra->roleid] = true;
                }

                $priorityorder = self::get_role_priority_order();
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
            }
        }

        $candidate = '';

        // 1. Course per-role overrides (in configured role priority order).
        foreach ($ordereduserroles as $roleid) {
            $optkey = "rolelayout_{$roleid}";
            if (!empty($options[$optkey]) && is_string($options[$optkey])) {
                $val = $options[$optkey];
                if (self::is_valid_view_id($val)) {
                    $candidate = $val;
                    break;
                }
            }
        }

        // 2. Course explicit default layout (when not set to Inherit '').
        if ($candidate === '' && !empty($options['defaultlayout']) && is_string($options['defaultlayout'])) {
            $defaultval = $options['defaultlayout'];
            if (self::is_valid_view_id($defaultval)) {
                $candidate = $defaultval;
            }
        }

        // 3. Cohort rules (Scenario A), ordered top-to-bottom by priority.
        if ($candidate === '' && $userid > 0) {
            $candidate = self::resolve_cohort_rule_view($format, $userid, $userroleids);
        }

        // 4. Site per-role defaults (in configured role priority order).
        if ($candidate === '' && !empty($ordereduserroles)) {
            $roledefaults = self::get_role_default_views();
            foreach ($ordereduserroles as $roleid) {
                if (!empty($roledefaults[$roleid]) && self::is_valid_view_id($roledefaults[$roleid])) {
                    $candidate = $roledefaults[$roleid];
                    break;
                }
            }
        }

        // 5. Site global default (falls back to VIEW_STANDARD).
        if ($candidate === '') {
            $candidate = self::get_site_default_view();
        }

        // 6. Safety editing fallback.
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
     * Evaluates ordered cohort rules (Scenario A) for a user and course format instance.
     *
     * @param course_format $format Course format instance.
     * @param int $userid User ID.
     * @param array $userroleids Map of role IDs assigned to the user in the course.
     * @return string Matched valid view ID, or '' if no rule matched.
     */
    private static function resolve_cohort_rule_view(course_format $format, int $userid, array $userroleids): string {
        $rules = self::get_cohort_rules();
        if (empty($rules)) {
            return '';
        }

        $usercohorts = self::get_user_cohort_map($userid);
        if (empty($usercohorts)) {
            return '';
        }

        $catancestry = null;
        foreach ($rules as $rule) {
            if (!isset($usercohorts[$rule['cohortid']])) {
                continue;
            }
            if ($rule['roleid'] > 0 && !isset($userroleids[$rule['roleid']])) {
                continue;
            }
            if ($rule['categoryid'] > 0) {
                if ($catancestry === null) {
                    $catancestry = self::get_course_category_ancestry($format);
                }
                if (!isset($catancestry[$rule['categoryid']])) {
                    continue;
                }
            }
            if (self::is_valid_view_id($rule['viewid'])) {
                return $rule['viewid'];
            }
        }

        return '';
    }

    /**
     * Returns a lookup map of cohort IDs the given user belongs to.
     *
     * @param int $userid User ID.
     * @return array<int, bool>
     */
    private static function get_user_cohort_map(int $userid): array {
        global $DB;

        if ($userid <= 0 || empty($DB)) {
            return [];
        }
        if (isset(self::$usercohortcache[$userid])) {
            return self::$usercohortcache[$userid];
        }

        $records = $DB->get_records('cohort_members', ['userid' => $userid], '', 'cohortid, id');
        $map = [];
        if (is_array($records)) {
            foreach ($records as $rec) {
                $cid = (int)$rec->cohortid;
                if ($cid > 0) {
                    $map[$cid] = true;
                }
            }
        }

        self::$usercohortcache[$userid] = $map;
        return self::$usercohortcache[$userid];
    }

    /**
     * Returns a lookup map containing the course's category ID and all ancestor category IDs.
     *
     * @param course_format $format Course format instance.
     * @return array<int, bool>
     */
    private static function get_course_category_ancestry(course_format $format): array {
        global $DB;

        if (!method_exists($format, 'get_course')) {
            return [];
        }
        $course = $format->get_course();
        $catid = !empty($course->category) ? (int)$course->category : 0;
        if ($catid <= 0) {
            return [];
        }
        if (isset(self::$catancestrycache[$catid])) {
            return self::$catancestrycache[$catid];
        }

        $ancestry = [$catid => true];
        if (!empty($DB)) {
            $cat = $DB->get_record('course_categories', ['id' => $catid], 'id, path', IGNORE_MISSING);
            if ($cat && !empty($cat->path)) {
                foreach (explode('/', trim((string)$cat->path, '/')) as $part) {
                    $ancestorid = (int)$part;
                    if ($ancestorid > 0) {
                        $ancestry[$ancestorid] = true;
                    }
                }
            }
        }

        self::$catancestrycache[$catid] = $ancestry;
        return self::$catancestrycache[$catid];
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
