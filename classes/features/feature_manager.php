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

namespace format_vle\features;

use stdClass;
use cm_info;
use section_info;
use action_menu;
use core_courseformat\base as format_base;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/feature_base.php');
require_once(__DIR__ . '/tool_base.php');
require_once(__DIR__ . '/layout_base.php');

/**
 * Universal manager for format features (subplugins) grouped by types (tool, layout).
 *
 * Discovers, coordinates, and manages features declared in db/subplugins.json.
 * Agnostic to parent format renaming: features do not use format-specific prefixes.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_manager {

    /** @var feature_base[]|null Cached feature instances */
    private static ?array $instances = null;

    /** @var array Map of legacy components to canonical frankenstyle components */
    private const LEGACY_MAP = [
        'section_roles'            => 'tool_sectionroles',
        'coursefilter_modules'     => 'tool_coursefilters',
        'vlefeature_sectionroles'  => 'tool_sectionroles',
        'vlefeature_coursefilters' => 'tool_coursefilters',
        'sectionroles'             => 'tool_sectionroles',
        'coursefilters'            => 'tool_coursefilters',
    ];

    /**
     * Clears cached feature instances.
     */
    public static function reset_cache(): void {
        self::$instances = null;
    }

    /**
     * Normalizes any component or legacy name to the canonical frankenstyle component.
     *
     * @param string $name Component or legacy name.
     * @return string Canonical component name (e.g. 'tool_sectionroles').
     */
    public static function normalize_component(string $name): string {
        return self::LEGACY_MAP[$name] ?? $name;
    }

    /**
     * Returns feature subplugin types defined in db/subplugins.json.
     *
     * @return array [plugintype => relative_directory]
     */
    public static function get_subplugin_types(): array {
        global $CFG;

        static $subplugintypes = null;
        if ($subplugintypes !== null) {
            return $subplugintypes;
        }

        $jsonfile = $CFG->dirroot . '/course/format/vle/db/subplugins.json';
        if (file_exists($jsonfile)) {
            $data = json_decode(file_get_contents($jsonfile), true);
            if (!empty($data['plugintypes'])) {
                $subplugintypes = (array)$data['plugintypes'];
                return $subplugintypes;
            }
        }

        // Fallback default types.
        $subplugintypes = [
            'tool'   => 'course/format/vle/tool',
            'layout' => 'course/format/vle/layout',
        ];
        return $subplugintypes;
    }

    /**
     * Discovers all features installed across all declared plugintypes.
     *
     * @return stdClass[] Array of feature descriptors keyed by component.
     */
    public static function get_all_subplugins(): array {
        global $CFG;

        static $discovered = null;
        if ($discovered !== null) {
            return $discovered;
        }

        $discovered = [];
        $types = self::get_subplugin_types();

        foreach ($types as $type => $relativedir) {
            $typedir = $CFG->dirroot . '/' . $relativedir;
            if (!is_dir($typedir)) {
                continue;
            }

            foreach (scandir($typedir) as $item) {
                if ($item[0] === '.' || !is_dir("{$typedir}/{$item}")) {
                    continue;
                }

                $component = "{$type}_{$item}";
                $sub = new stdClass();
                $sub->type = $type;
                $sub->name = $item;
                $sub->component = $component;
                $sub->dir = "{$typedir}/{$item}";
                $sub->relativedir = "{$relativedir}/{$item}";

                $discovered[$component] = $sub;
            }
        }

        return $discovered;
    }

    /**
     * Resolves the full filesystem directory for a feature component.
     *
     * @param string $component The component name (e.g. 'tool_sectionroles' or legacy 'section_roles').
     * @return string|null Full directory path or null if not found.
     */
    public static function get_component_directory(string $component): ?string {
        global $CFG;

        $canonical = self::normalize_component($component);
        $subplugins = self::get_all_subplugins();

        if (isset($subplugins[$canonical])) {
            return $subplugins[$canonical]->dir;
        }

        $parts = explode('_', $canonical, 2);
        if (count($parts) === 2) {
            [$type, $name] = $parts;
            $types = self::get_subplugin_types();
            if (isset($types[$type])) {
                $dir = $CFG->dirroot . '/' . $types[$type] . '/' . $name;
                if (is_dir($dir)) {
                    return $dir;
                }
            }
        }

        return null;
    }

    /**
     * Registers a PSR-4 autoloader for format_vle\features, all features, and legacy aliases.
     */
    public static function register_autoloader(): void {
        static $registered = false;
        if ($registered) {
            return;
        }
        $registered = true;

        spl_autoload_register(function (string $classname): void {
            if (strpos($classname, 'format_vle\\') === 0) {
                $subpath = str_replace('\\', '/', substr($classname, strlen('format_vle\\')));
                $file = dirname(__DIR__) . '/' . $subpath . '.php';
                if (file_exists($file)) {
                    global $CFG, $DB, $PAGE, $OUTPUT, $USER, $SITE;
                    require_once($file);
                    return;
                }
            }

            $parts = explode('\\', $classname);
            $component = array_shift($parts);

            if (isset(self::LEGACY_MAP[$component])) {
                $canonical = self::LEGACY_MAP[$component];
                $canonicalclass = '\\' . $canonical . '\\' . implode('\\', $parts);
                if (class_exists($canonicalclass) || interface_exists($canonicalclass)) {
                    class_alias($canonicalclass, $classname);
                    return;
                }
            }

            $dir = self::get_component_directory($component);
            if ($dir) {
                $subpath = implode('/', $parts);
                $file = $dir . '/classes/' . $subpath . '.php';
                if (file_exists($file)) {
                    global $CFG, $DB, $PAGE, $OUTPUT, $USER, $SITE;
                    require_once($file);

                    if (isset(self::LEGACY_MAP[$component])) {
                        $canonical = self::LEGACY_MAP[$component];
                        $canonicalclass = '\\' . $canonical . '\\' . implode('\\', $parts);
                        if (class_exists($canonicalclass, false) && !class_exists($classname, false)) {
                            class_alias($canonicalclass, $classname);
                        }
                    }
                }
            }
        });
    }

    /**
     * Returns list of all feature directories keyed by component.
     *
     * @return array Array of [component => full_directory_path].
     */
    public static function get_feature_list(): array {
        $list = [];
        foreach (self::get_all_subplugins() as $component => $sub) {
            $list[$component] = $sub->dir;
        }
        return $list;
    }

    /**
     * Standard alias to get_feature_list, mirroring core_component::get_plugin_list().
     *
     * @param string $type The feature type (optional).
     * @return array
     */
    public static function get_plugin_list(string $type = ''): array {
        if ($type === '' || $type === 'vlefeature') {
            return self::get_feature_list();
        }

        $list = [];
        foreach (self::get_all_subplugins() as $component => $sub) {
            if ($sub->type === $type) {
                $list[$sub->name] = $sub->dir;
            }
        }
        return $list;
    }

    /**
     * Discovers and instantiates all enabled features across all types.
     *
     * @return feature_base[] Array of feature instances keyed by component name.
     */
    public static function get_all_features(): array {
        if (self::$instances !== null) {
            return self::$instances;
        }

        self::register_autoloader();
        self::$instances = [];

        foreach (self::get_all_subplugins() as $component => $sub) {
            $candidates = [
                "\\{$component}\\feature",
                "\\{$component}\\subplugin",
                "\\{$component}\\{$sub->type}",
            ];

            $instance = null;
            foreach ($candidates as $candidate) {
                if (class_exists($candidate)) {
                    $instance = new $candidate();
                    break;
                }
            }

            if ($instance instanceof feature_base && $instance->is_enabled()) {
                self::$instances[$component] = $instance;
            }
        }

        return self::$instances;
    }

    /**
     * Checks if a specific feature is enabled.
     *
     * @param string $component The component or legacy name.
     * @return bool
     */
    public static function is_feature_enabled(string $component): bool {
        $canonical = self::normalize_component($component);
        $instances = self::get_all_features();
        if (isset($instances[$canonical])) {
            return $instances[$canonical]->is_enabled();
        }

        $enabled = get_config('format_vle', "enable_subplugin_{$canonical}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        $parts = explode('_', $canonical, 2);
        $shortname = $parts[1] ?? $canonical;
        $enabled = get_config('format_vle', "enable_feature_{$shortname}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        if ($shortname === 'coursefilters' || $shortname === 'modules') {
            $legacy = get_config('format_vle', 'enable_course_filters');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
            $legacy = get_config('format_vle', 'enable_subplugin_coursefilter_modules');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
        }
        if ($shortname === 'sectionroles' || $shortname === 'roles') {
            $legacy = get_config('format_vle', 'enable_subplugin_section_roles');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
        }

        return true;
    }

    /**
     * Ensures that any database tables defined in a feature's db/install.xml exist.
     *
     * @param string $component The component name.
     * @param bool $force Bypass the cached tables_checked flag and re-verify DB tables.
     */
    public static function ensure_feature_tables(string $component, bool $force = false): void {
        global $CFG, $DB;

        $dir = self::get_component_directory($component);
        if (!$dir) {
            return;
        }

        $xmlfile = "{$dir}/db/install.xml";
        if (!file_exists($xmlfile)) {
            return;
        }

        $canonical = self::normalize_component($component);
        $cachedflag = "tables_checked_{$canonical}";
        if (!$force && get_config('format_vle', $cachedflag)) {
            return;
        }

        require_once($CFG->libdir . '/ddllib.php');

        $xmldbfile = new \xmldb_file($xmlfile);
        if (!$xmldbfile->loadXMLStructure()) {
            return;
        }

        $structure = $xmldbfile->getStructure();
        $dbman = $DB->get_manager();

        $legacytablemap = [
            'tool_sectionroles'        => ['section_roles', 'vlefeature_sectionroles', 'format_vle_section_roles'],
            'tool_coursefilters'       => ['coursefilter_modules', 'vlefeature_coursefilters', 'format_vle_filters'],
            'section_roles'            => ['vlefeature_sectionroles', 'format_vle_section_roles'],
            'coursefilter_modules'     => ['vlefeature_coursefilters', 'format_vle_filters'],
        ];

        foreach ($structure->getTables() as $table) {
            $tablename = $table->getName();
            if ($dbman->table_exists($tablename)) {
                continue;
            }

            $foundlegacy = false;
            if (isset($legacytablemap[$tablename])) {
                foreach ($legacytablemap[$tablename] as $legacytable) {
                    if ($dbman->table_exists($legacytable)) {
                        $foundlegacy = true;
                        break;
                    }
                }
            }
            if ($foundlegacy) {
                continue;
            }

            $dbman->create_table($table);
        }

        set_config($cachedflag, 1, 'format_vle');
    }

    /**
     * Runs install hooks and ensures database tables exist for all discovered subplugins.
     */
    public static function install_all_features(): void {
        global $CFG;

        require_once($CFG->libdir . '/ddllib.php');

        foreach (self::get_all_subplugins() as $component => $sub) {
            $installphp = "{$sub->dir}/db/install.php";
            if (file_exists($installphp)) {
                require_once($installphp);
                $installfn = "xmldb_{$component}_install";
                if (function_exists($installfn)) {
                    $installfn();
                }
            }

            self::ensure_feature_tables($component, true);
        }
    }

    /**
     * Runs uninstall hooks and drops database tables declared by all discovered subplugins.
     *
     * @return bool True on completion.
     */
    public static function uninstall_all_features(): bool {
        global $CFG, $DB;

        require_once($CFG->libdir . '/ddllib.php');
        $dbman = $DB->get_manager();

        foreach (self::get_all_subplugins() as $component => $sub) {
            $uninstallphp = "{$sub->dir}/db/uninstall.php";
            if (file_exists($uninstallphp)) {
                require_once($uninstallphp);
                $uninstallfn = "xmldb_{$component}_uninstall";
                if (function_exists($uninstallfn)) {
                    $uninstallfn();
                }
            }

            $xmlfile = "{$sub->dir}/db/install.xml";
            if (file_exists($xmlfile)) {
                $xmldbfile = new \xmldb_file($xmlfile);
                if ($xmldbfile->loadXMLStructure()) {
                    foreach ($xmldbfile->getStructure()->getTables() as $table) {
                        if ($dbman->table_exists($table)) {
                            $dbman->drop_table($table);
                        }
                    }
                }
            }
        }

        return true;
    }

    /**
     * Synchronizes schema (tables, capabilities, services) for all features.
     *
     * @param bool $force Force re-check of database tables ignoring cache flags.
     */
    public static function sync_all_features_schema(bool $force = false): void {
        foreach (array_keys(self::get_all_subplugins()) as $component) {
            self::ensure_feature_tables($component, $force);
        }

        if (function_exists('update_capabilities')) {
            update_capabilities('format_vle');
        }

        self::ensure_feature_services(true);
    }

    /**
     * Ensures web service definitions from features are registered in Moodle external_functions table.
     *
     * @param bool $force Force re-sync ignoring cache flag.
     */
    public static function ensure_feature_services(bool $force = false): void {
        global $CFG;

        $cachedflag = 'subplugins_services_synced_v8';
        if (!$force && get_config('format_vle', $cachedflag)) {
            return;
        }

        if (file_exists($CFG->dirroot . '/course/format/vle/db/services.php')) {
            require_once($CFG->libdir . '/upgradelib.php');
            if (function_exists('external_update_descriptions')) {
                external_update_descriptions('format_vle');
            }
        }

        set_config($cachedflag, 1, 'format_vle');
    }

    /**
     * Retrieves detailed metadata about a feature for admin views.
     *
     * @param string $component The component name.
     * @return stdClass|null
     */
    public static function get_feature_info(string $component): ?stdClass {
        $canonical = self::normalize_component($component);
        $subplugins = self::get_all_subplugins();
        if (!isset($subplugins[$canonical])) {
            return null;
        }

        $sub = $subplugins[$canonical];
        $plugindir = $sub->dir;

        $info = new stdClass();
        $info->type = $sub->type;
        $info->name = $sub->name;
        $info->component = $sub->component;
        $info->dir = $plugindir;

        $info->version = '—';
        $versionfile = "{$plugindir}/version.php";
        if (file_exists($versionfile)) {
            $plugin = new stdClass();
            include($versionfile);
            if (!empty($plugin->version)) {
                $info->version = (string)$plugin->version;
            }
        }

        $strman = get_string_manager();
        if ($strman->string_exists('pluginname', $info->component)) {
            $info->displayname = get_string('pluginname', $info->component);
        } else if ($strman->string_exists("subplugin:{$info->component}", 'format_vle')) {
            $info->displayname = get_string("subplugin:{$info->component}", 'format_vle');
        } else if ($strman->string_exists("feature:{$sub->name}", 'format_vle')) {
            $info->displayname = get_string("feature:{$sub->name}", 'format_vle');
        } else {
            $info->displayname = ucfirst($sub->name);
        }

        if ($strman->string_exists('plugindescription', $info->component)) {
            $info->description = get_string('plugindescription', $info->component);
        } else if ($strman->string_exists('description', $info->component)) {
            $info->description = get_string('description', $info->component);
        } else if ($strman->string_exists("feature:{$sub->name}_desc", 'format_vle')) {
            $info->description = get_string("feature:{$sub->name}_desc", 'format_vle');
        } else {
            $info->description = '';
        }

        $info->enabled = self::is_feature_enabled($canonical);

        $info->settingslinks = [];
        $instances = self::get_all_features();
        if (isset($instances[$canonical])) {
            $info->settingslinks = $instances[$canonical]->get_settings_links();
        }

        return $info;
    }

    /**
     * Retrieves detailed metadata about all discovered features.
     *
     * @return stdClass[] Array of feature info objects keyed by component name.
     */
    public static function get_all_features_info(): array {
        $list = [];
        foreach (array_keys(self::get_all_subplugins()) as $component) {
            $info = self::get_feature_info($component);
            if ($info) {
                $list[$component] = $info;
            }
        }
        return $list;
    }

    /**
     * Standard alias to get_all_features_info, mirroring core_plugin_manager::get_plugins_of_type().
     *
     * @param string $type The feature type.
     * @return stdClass[]
     */
    public static function get_plugins_of_type(string $type = ''): array {
        if ($type === '' || $type === 'vlefeature') {
            return self::get_all_features_info();
        }

        $list = [];
        foreach (self::get_all_features_info() as $comp => $info) {
            if ($info->type === $type) {
                $list[$comp] = $info;
            }
        }
        return $list;
    }

    /**
     * Standard alias to get_feature_info, mirroring core_plugin_manager::get_plugin_info().
     *
     * @param string $component The component name.
     * @return stdClass|null
     */
    public static function get_plugin_info(string $component): ?stdClass {
        return self::get_feature_info($component);
    }

    /**
     * Standard alias to is_feature_enabled, mirroring core_plugin_manager::is_plugin_enabled().
     *
     * @param string $component The component name.
     * @return bool
     */
    public static function is_plugin_enabled(string $component): bool {
        return self::is_feature_enabled($component);
    }

    /**
     * Notifies all active features to extend activity (cm) template data.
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
     * Checks if any feature provides a decisive permission for the section.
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
     * Notifies all active features to extend course content template data.
     *
     * @param stdClass $data Template data passed by reference.
     */
    public static function extend_content_data(stdClass &$data): void {
        foreach (self::get_all_features() as $feature) {
            if (method_exists($feature, 'extend_content_data')) {
                $feature->extend_content_data($data);
            }
        }
    }

    /**
     * Notifies all active features to extend the section control menu.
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
     * Executes before_http_headers across all active features.
     */
    public static function execute_before_http_headers(): void {
        self::ensure_feature_services();
        foreach (self::get_all_features() as $feature) {
            if (method_exists($feature, 'before_http_headers')) {
                $feature->before_http_headers();
            }
        }
    }

    /**
     * Discovers and merges all feature language strings for the requested language.
     *
     * @param string $lang Current language code.
     * @param array $string Reference to the format's $string array.
     */
    public static function load_feature_strings(string $lang, array &$string): void {
        lang_manager::load_feature_strings($lang, $string);
    }

    /**
     * Discovers and merges all feature capabilities into the format capabilities array.
     *
     * @param array $capabilities Format base capabilities.
     * @return array Merged capabilities.
     */
    public static function merge_feature_capabilities(array $capabilities = []): array {
        return capability_manager::merge_feature_capabilities($capabilities);
    }

    /**
     * Discovers and merges all feature web services into the format services arrays.
     *
     * @param array $functions Web service functions array passed by reference.
     * @param array $services  Web services array passed by reference.
     */
    public static function merge_feature_services(array &$functions, array &$services): void {
        service_manager::merge_feature_services($functions, $services);
    }

    /**
     * Renders a Mustache template belonging to a feature.
     *
     * @param string $component The component name (e.g. 'tool_sectionroles').
     * @param string $templatename The template name inside templates/ (e.g. 'role_selector_items').
     * @param array|stdClass $context Template context data.
     * @return string Rendered HTML.
     */
    public static function render_feature_template(string $component, string $templatename, array|stdClass $context = []): string {
        return template_manager::render($component, $templatename, $context);
    }

    /**
     * Checks if a specific feature component is installed and enabled.
     * If not installed, renders a warning with a Back button (no management link).
     * If installed but disabled, renders an info notice with Management + Back buttons.
     *
     * @param string $component Canonical or legacy component name (e.g. 'tool_coursefilters', 'tool_sectionroles').
     * @param string $title Page heading title.
     * @param string $adminpagekey Optional admin externalpage key for setup.
     * @return bool True if installed and enabled; false if handled (and output rendered).
     */
    public static function handle_feature_status(string $component, string $title, string $adminpagekey = ''): bool {
        $canonical = self::normalize_component($component);
        $info = self::get_feature_info($canonical);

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
     * Checks if features of a given type are installed and enabled.
     * If none are installed, or all are disabled, renders an appropriate notice page and returns false.
     *
     * @param string $type Feature type (e.g. 'tool', 'layout').
     * @param string $title Page heading title.
     * @param string $adminpagekey Optional admin externalpage key for setup.
     * @return bool True if at least one feature of this type is enabled; false if handled (and output rendered).
     */
    public static function handle_subplugin_type_status(string $type, string $title, string $adminpagekey = ''): bool {
        $plugins = self::get_plugins_of_type($type);
        $typename = self::get_subplugin_type_display_name($type);

        if (empty($plugins)) {
            self::render_status_notice($title, $adminpagekey, 'type_not_installed', $typename, false);
            return false;
        }

        $hasenabled = false;
        foreach ($plugins as $plugin) {
            if (!empty($plugin->enabled)) {
                $hasenabled = true;
                break;
            }
        }

        if (!$hasenabled) {
            self::render_status_notice($title, $adminpagekey, 'type_all_disabled', $typename, true);
            return false;
        }

        return true;
    }

    /**
     * Renders a standardized status notice page with optional management button and Back button.
     *
     * @param string $title Page heading.
     * @param string $adminpagekey Admin external page key.
     * @param string $mode One of 'not_installed', 'disabled', 'type_not_installed', 'type_all_disabled'.
     * @param string $label Display name of the feature or type.
     * @param bool $showmanagebtn Whether to include the link to subplugins management.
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
        echo $OUTPUT->heading($title);

        $stringmap = [
            'not_installed'      => ['feature_not_installed', \core\output\notification::NOTIFY_WARNING],
            'disabled'           => ['feature_disabled', \core\output\notification::NOTIFY_INFO],
            'type_not_installed' => ['subplugintype_not_installed', \core\output\notification::NOTIFY_WARNING],
            'type_all_disabled'  => ['subplugintype_all_disabled', \core\output\notification::NOTIFY_INFO],
        ];

        [$strkey, $notifytype] = $stringmap[$mode];
        $msg = get_string($strkey, 'format_vle', $label);
        echo $OUTPUT->notification($msg, $notifytype);

        $buttons = '';
        if ($showmanagebtn) {
            $manageurl = new \moodle_url('/course/format/vle/settings/subplugins_management.php');
            $buttons .= \html_writer::link(
                $manageurl,
                get_string('goto_subplugins_management', 'format_vle'),
                ['class' => 'btn btn-primary mr-2 mt-2']
            );
        }

        $backurl = new \moodle_url('/admin/settings.php?section=formatsettingvle');
        if (function_exists('get_local_referer') && ($ref = get_local_referer(false))) {
            $backurl = new \moodle_url($ref);
        }
        $buttons .= \html_writer::link(
            $backurl,
            get_string('back'),
            [
                'class' => 'btn btn-secondary mt-2',
                'onclick' => 'if (window.history.length > 1) { window.history.back(); return false; }',
            ]
        );

        echo \html_writer::div($buttons, 'mt-3 mb-4');
        echo $OUTPUT->footer();
    }

    /**
     * Helper to get the translated display name for a feature type.
     *
     * @param string $type
     * @return string
     */
    public static function get_subplugin_type_display_name(string $type): string {
        $typekey = "subplugintype_{$type}";
        if (function_exists('get_string_manager') && get_string_manager()->string_exists($typekey, 'format_vle')) {
            return get_string($typekey, 'format_vle');
        }
        return ucfirst($type);
    }
}
