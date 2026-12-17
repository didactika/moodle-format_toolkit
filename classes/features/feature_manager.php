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

use action_menu;
use cm_info;
use core_courseformat\base as format_base;
use section_info;
use stdClass;

/**
 * Coordinates features registered with format_toolkit via Moodle's Hook API.
 *
 * External plugins (such as local_toolkit_*) subscribe to \format_toolkit\hook\register_features
 * to expose tools, layout extensions, and exclusive course views.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_manager {
    /** @var feature_base[]|null Cached registered feature instances keyed by component. */
    private static ?array $registered = null;

    /** @var feature_base[]|null Cached enabled feature instances keyed by component. */
    private static ?array $instances = null;

    /**
     * Clears cached feature registries and view resolution caches.
     */
    public static function reset_cache(): void {
        self::$registered = null;
        self::$instances = null;
        view_manager::reset_cache();
    }

    /**
     * Checks whether format_toolkit itself has completed installation.
     *
     * @return bool
     */
    private static function is_format_installed(): bool {
        if (function_exists('during_initial_install') && during_initial_install()) {
            return false;
        }
        return !empty(get_config('format_toolkit', 'version'));
    }

    /**
     * Returns all feature instances registered via \format_toolkit\hook\register_features, enabled or not.
     *
     * @return feature_base[] Keyed by frankenstyle component name.
     */
    public static function get_registered_features(): array {
        if (self::$registered !== null) {
            return self::$registered;
        }

        self::$registered = [];
        $hook = new \format_toolkit\hook\register_features();
        \core\di::get(\core\hook\manager::class)->dispatch($hook);

        foreach ($hook->get_features() as $component => $feature) {
            if ($feature instanceof feature_base) {
                self::$registered[$component] = $feature;
            }
        }

        return self::$registered;
    }

    /**
     * Returns all enabled feature instances registered via hooks.
     *
     * @return feature_base[] Keyed by frankenstyle component name.
     */
    public static function get_all_features(): array {
        if (self::$instances !== null) {
            return self::$instances;
        }

        self::$instances = [];
        foreach (self::get_registered_features() as $component => $feature) {
            if ($feature->is_enabled()) {
                self::$instances[$component] = $feature;
            }
        }

        return self::$instances;
    }

    /**
     * Returns a specific enabled feature instance by component name, or null if absent/disabled.
     *
     * @param string $component Frankenstyle component name.
     * @return feature_base|null
     */
    public static function get_feature(string $component): ?feature_base {
        $all = self::get_all_features();
        return $all[$component] ?? null;
    }

    /**
     * Checks if a registered feature component is enabled.
     *
     * @param string $component Frankenstyle component name.
     * @return bool
     */
    public static function is_feature_enabled(string $component): bool {
        $registered = self::get_registered_features();
        if (isset($registered[$component])) {
            return $registered[$component]->is_enabled();
        }

        $enabled = get_config('format_toolkit', "enable_feature_{$component}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        return false;
    }

    /**
     * Enables or disables a registered feature component in site configuration.
     *
     * @param string $component Frankenstyle component name.
     * @param bool $enabled Whether the feature should be active.
     */
    public static function set_feature_enabled(string $component, bool $enabled): void {
        set_config("enable_feature_{$component}", $enabled ? 1 : 0, 'format_toolkit');
        self::reset_cache();
    }

    /**
     * Returns metadata about a registered feature component for overview/status pages.
     *
     * @param string $component Frankenstyle component name.
     * @return stdClass|null Feature info object, or null if not registered.
     */
    public static function get_feature_info(string $component): ?stdClass {
        $registered = self::get_registered_features();
        if (!isset($registered[$component])) {
            return null;
        }

        $feature = $registered[$component];
        $stringmanager = get_string_manager();

        $info = new stdClass();
        $info->component = $component;
        $info->type = $feature->get_feature_type();
        $info->iscourseview = ($feature instanceof view_base);
        $info->enabled = $feature->is_enabled();
        $info->displayname = $stringmanager->string_exists('pluginname', $component)
            ? get_string('pluginname', $component)
            : $component;
        $info->description = $stringmanager->string_exists('plugindescription', $component)
            ? get_string('plugindescription', $component)
            : '';

        $version = '';
        if (class_exists('\core_plugin_manager')) {
            $plugininfo = \core_plugin_manager::instance()->get_plugin_info($component);
            if ($plugininfo) {
                $version = (string)($plugininfo->versiondb ?? $plugininfo->versiondisk ?? '');
            }
        }
        if ($version === '') {
            $cfgver = get_config($component, 'version');
            $version = $cfgver !== false && $cfgver !== null ? (string)$cfgver : '-';
        }
        $info->version = $version;

        return $info;
    }

    /**
     * Returns metadata objects for all registered features.
     *
     * @return stdClass[] Keyed by frankenstyle component name.
     */
    public static function get_all_features_info(): array {
        $list = [];
        foreach (array_keys(self::get_registered_features()) as $component) {
            $info = self::get_feature_info($component);
            if ($info !== null) {
                $list[$component] = $info;
            }
        }
        return $list;
    }

    /**
     * Notifies all enabled features to extend activity (cm) template data.
     *
     * @param stdClass $data Template data passed by reference.
     * @param cm_info $cm Current course module object.
     */
    public static function extend_cm_data(stdClass &$data, cm_info $cm): void {
        foreach (self::get_all_features() as $feature) {
            if (method_exists($feature, 'extend_cm_data')) {
                $feature->extend_cm_data($data, $cm);
            }
        }
    }

    /**
     * Checks if any enabled feature provides a decisive permission for the section.
     *
     * @param section_info|stdClass $section Section object.
     * @param int $userid The user ID being evaluated.
     * @return bool|null True/false if a feature makes a decision, or null if all abstain.
     */
    public static function check_section_permission(section_info|stdClass $section, int $userid): ?bool {
        foreach (self::get_all_features() as $feature) {
            if (method_exists($feature, 'check_section_permission')) {
                $result = $feature->check_section_permission($section, $userid);
                if ($result !== null) {
                    return $result;
                }
            }
        }
        return null;
    }

    /**
     * Resolves the active course view ID for the current $COURSE if it uses the toolkit format.
     *
     * @return string|null Active view ID, or null if not in a toolkit course context.
     */
    private static function get_current_course_view_id(): ?string {
        global $COURSE;

        if (!empty($COURSE->id) && !empty($COURSE->format) && $COURSE->format === 'toolkit') {
            return view_manager::resolve_active_view(course_get_format($COURSE));
        }

        return null;
    }

    /**
     * Checks whether a general hook should invoke the given feature for the active course view.
     *
     * Exclusive course views (view_base) are handled separately by view_manager and never
     * run alongside another active view. Compatible layout extensions run only when
     * compatible with the active view.
     *
     * @param feature_base $feature Feature instance.
     * @param string|null $activeviewid Active view ID, or null outside toolkit courses.
     * @return bool
     */
    private static function is_feature_active_for_course_view(feature_base $feature, ?string $activeviewid): bool {
        if ($feature instanceof view_base) {
            return false;
        }
        if ($feature instanceof layout_base && $activeviewid !== null) {
            return $feature->is_compatible_with_view($activeviewid);
        }
        return true;
    }

    /**
     * Notifies all active features to extend course content template data.
     *
     * @param stdClass $data Template data passed by reference.
     */
    public static function extend_content_data(stdClass &$data): void {
        $activeviewid = self::get_current_course_view_id();
        foreach (self::get_all_features() as $feature) {
            if (!self::is_feature_active_for_course_view($feature, $activeviewid)) {
                continue;
            }
            if (method_exists($feature, 'extend_content_data')) {
                $feature->extend_content_data($data);
            }
        }
    }

    /**
     * Notifies all enabled features to extend the section control menu.
     *
     * @param action_menu $menu The section action menu.
     * @param section_info $section The section object.
     * @param format_base $format The course format instance.
     */
    public static function extend_section_control_menu(action_menu $menu, section_info $section, format_base $format): void {
        foreach (self::get_all_features() as $feature) {
            if (method_exists($feature, 'extend_section_control_menu')) {
                $feature->extend_section_control_menu($menu, $section, $format);
            }
        }
    }

    /**
     * Executes before_http_headers across the active course view and compatible features.
     */
    public static function execute_before_http_headers(): void {
        global $COURSE;

        if (!self::is_format_installed()) {
            return;
        }

        $activeviewid = null;
        if (!empty($COURSE->id) && !empty($COURSE->format) && $COURSE->format === 'toolkit') {
            $activeviewid = view_manager::execute_active_view_before_http_headers($COURSE);
        }

        foreach (self::get_all_features() as $feature) {
            if (!self::is_feature_active_for_course_view($feature, $activeviewid)) {
                continue;
            }
            if (method_exists($feature, 'before_http_headers')) {
                $feature->before_http_headers();
            }
        }
    }

    /**
     * Checks if a registered feature component is installed and enabled.
     * If not registered/installed or disabled, renders a status notice and returns false.
     *
     * @param string $component Frankenstyle component name.
     * @param string $title Page heading title.
     * @param string $adminpagekey Optional admin externalpage key for setup.
     * @return bool True if registered and enabled; false if notice rendered.
     */
    public static function handle_feature_status(string $component, string $title, string $adminpagekey = ''): bool {
        $info = self::get_feature_info($component);

        if (!$info) {
            self::render_status_notice($title, $adminpagekey, 'not_installed', $title, false);
            return false;
        }

        if (empty($info->enabled)) {
            self::render_status_notice($title, $adminpagekey, 'disabled', $info->displayname ?: $title, true);
            return false;
        }

        return true;
    }

    /**
     * Renders a standardized status notice page with optional management button and Back button.
     *
     * @param string $title Page heading.
     * @param string $adminpagekey Admin external page key.
     * @param string $mode One of 'not_installed' or 'disabled'.
     * @param string $label Display name of the feature.
     * @param bool $showmanagebtn Whether to include the link to features management.
     */
    protected static function render_status_notice(
        string $title,
        string $adminpagekey,
        string $mode,
        string $label,
        bool $showmanagebtn
    ): void {
        global $OUTPUT, $PAGE;

        if ($adminpagekey !== '') {
            try {
                admin_externalpage_setup($adminpagekey);
            } catch (\Exception $e) {
                $PAGE->set_context(\context_system::instance());
            }
        } else {
            $PAGE->set_context(\context_system::instance());
        }

        echo $OUTPUT->header();
        echo \html_writer::start_div('ftk');
        echo $OUTPUT->heading($title);

        $stringmap = [
            'not_installed' => ['feature_not_installed', 'alert-warning', 'i/warning', 'alert'],
            'disabled' => ['feature_disabled', 'alert-info', 'i/info', 'status'],
        ];

        [$strkey, $alertclass, $iconname, $role] = $stringmap[$mode];
        $msg = get_string($strkey, 'format_toolkit', $label);
        echo \html_writer::div(
            \html_writer::span($OUTPUT->pix_icon($iconname, ''), 'icon-box', ['aria-hidden' => 'true'])
                . \html_writer::div(s($msg), 'ftk-alert-body'),
            "alert {$alertclass} ftk-alert-rich mb-0",
            ['role' => $role]
        );

        $buttons = '';
        if ($showmanagebtn) {
            $manageurl = new \moodle_url('/course/format/toolkit/settings/subplugins_management.php');
            $buttons .= \html_writer::link(
                $manageurl,
                get_string('goto_subplugins_management', 'format_toolkit'),
                ['class' => 'btn btn-primary']
            );
        }

        $backurl = new \moodle_url('/admin/settings.php?section=formatsettingtoolkit');
        $ref = function_exists('get_local_referer') ? get_local_referer(false) : '';
        if ($ref) {
            $backurl = new \moodle_url($ref);
        }
        $buttons .= \html_writer::link(
            $backurl,
            get_string('back'),
            [
                'class' => 'btn btn-secondary',
                'onclick' => 'if (window.history.length > 1) { window.history.back(); return false; }',
            ]
        );

        echo \html_writer::div($buttons, 'ftk-actions');
        echo \html_writer::end_div();
        echo $OUTPUT->footer();
    }
}
