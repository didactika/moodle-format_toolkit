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

namespace format_vle;

use core_component;
use stdClass;
use cm_info;
use section_info;
use action_menu;
use core_courseformat\base as format_base;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/subplugin_base.php');
require_once(__DIR__ . '/section_base.php');
require_once(__DIR__ . '/coursefilter_base.php');
require_once(__DIR__ . '/security_base.php');
require_once(__DIR__ . '/feature_base.php');

/**
 * Universal manager for format subplugins grouped by functional types.
 *
 * Discovers, coordinates, and manages subplugins declared in db/subplugins.json.
 * Agnostic to parent format renaming: subplugins do not use format-specific prefixes.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_manager {

    /** @var subplugin_base[]|null Cached subplugin instances */
    private static ?array $instances = null;

    /** @var array Map of legacy components to new frankenstyle components */
    private const LEGACY_MAP = [
        'vlefeature_sectionroles'  => 'section_roles',
        'vlefeature_coursefilters' => 'coursefilter_modules',
        'sectionroles'             => 'section_roles',
        'coursefilters'            => 'coursefilter_modules',
    ];

    /**
     * Clears cached subplugin instances.
     */
    public static function reset_cache(): void {
        self::$instances = null;
    }

    /**
     * Normalizes any component or legacy name to the canonical frankenstyle component.
     *
     * @param string $name Component or legacy name.
     * @return string Canonical component name (e.g. 'section_roles').
     */
    public static function normalize_component(string $name): string {
        return self::LEGACY_MAP[$name] ?? $name;
    }

    /**
     * Returns subplugin types defined in db/subplugins.json.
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
            'section'      => 'course/format/vle/section',
            'coursefilter' => 'course/format/vle/coursefilter',
            'security'     => 'course/format/vle/security',
        ];
        return $subplugintypes;
    }

    /**
     * Discovers all subplugins installed across all declared plugintypes.
     *
     * @return stdClass[] Array of subplugin descriptors keyed by component.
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
     * Resolves the full filesystem directory for a subplugin component.
     *
     * @param string $component The component name (e.g. 'section_roles' or legacy 'vlefeature_sectionroles').
     * @return string|null Full directory path or null if not found.
     */
    public static function get_component_directory(string $component): ?string {
        global $CFG;

        $canonical = self::normalize_component($component);
        $subplugins = self::get_all_subplugins();

        if (isset($subplugins[$canonical])) {
            return $subplugins[$canonical]->dir;
        }

        // Try parsing type_name directly from declared types.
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
     * Registers a PSR-4 autoloader for all subplugins and legacy aliases.
     */
    public static function register_autoloader(): void {
        static $registered = false;
        if ($registered) {
            return;
        }
        $registered = true;

        spl_autoload_register(function (string $classname): void {
            // Handle format_vle classes directly in case Moodle core classmap cache is stale.
            if (strpos($classname, 'format_vle\\') === 0) {
                $subpath = str_replace('\\', '/', substr($classname, strlen('format_vle\\')));
                $file = __DIR__ . '/' . $subpath . '.php';
                if (file_exists($file)) {
                    global $CFG, $DB, $PAGE, $OUTPUT, $USER, $SITE;
                    require_once($file);
                    return;
                }
            }

            $parts = explode('\\', $classname);
            $component = array_shift($parts);

            // Handle legacy namespaces by aliasing to canonical component.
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

                    // If a legacy class was requested, create the alias.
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
     * Backward-compatible alias returning list of all subplugin directories.
     *
     * @return array Array of [component => full_directory_path].
     */
    public static function get_feature_list(): array {
        $list = [];
        foreach (self::get_all_subplugins() as $component => $sub) {
            $list[$component] = $sub->dir;
            // Also add legacy name for existing code expecting 'sectionroles', etc.
            $legacykey = array_search($component, self::LEGACY_MAP, true);
            if ($legacykey && strpos($legacykey, 'vlefeature_') === false) {
                $list[$legacykey] = $sub->dir;
            }
        }
        return $list;
    }

    /**
     * Standard alias to get_feature_list, mirroring core_component::get_plugin_list().
     *
     * @param string $type The subplugin type (optional).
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
     * Discovers and instantiates all enabled subplugins across all types.
     *
     * @return subplugin_base[] Array of subplugin instances keyed by component name.
     */
    public static function get_all_features(): array {
        if (self::$instances !== null) {
            return self::$instances;
        }

        self::register_autoloader();
        self::$instances = [];

        foreach (self::get_all_subplugins() as $component => $sub) {
            // Check candidate class names: \component\subplugin, \component\feature, \component\type.
            $candidates = [
                "\\{$component}\\subplugin",
                "\\{$component}\\feature",
                "\\{$component}\\{$sub->type}",
            ];

            $instance = null;
            foreach ($candidates as $candidate) {
                if (class_exists($candidate)) {
                    $instance = new $candidate();
                    break;
                }
            }

            if ($instance instanceof subplugin_base && $instance->is_enabled()) {
                self::$instances[$component] = $instance;
                // Add short name alias if not conflicting.
                if (!isset(self::$instances[$sub->name])) {
                    self::$instances[$sub->name] = $instance;
                }
            }
        }

        return self::$instances;
    }

    /**
     * Checks if a specific subplugin is enabled.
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

        // Check config flags.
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

        if ($shortname === 'modules' || $shortname === 'coursefilters') {
            $legacy = get_config('format_vle', 'enable_course_filters');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
        }

        return true;
    }

    /**
     * Ensures that any database tables defined in a subplugin's db/install.xml exist.
     *
     * @param string $component The component name.
     */
    public static function ensure_feature_tables(string $component): void {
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
        if (get_config('format_vle', $cachedflag)) {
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
            'section_roles'            => ['vlefeature_sectionroles', 'format_vle_section_roles'],
            'coursefilter_modules'     => ['vlefeature_coursefilters', 'format_vle_filters'],
            'vlefeature_sectionroles'  => ['format_vle_section_roles'],
            'vlefeature_coursefilters' => ['format_vle_filters'],
        ];

        foreach ($structure->getTables() as $table) {
            $tablename = $table->getName();
            if ($dbman->table_exists($tablename)) {
                continue;
            }

            // Check if any legacy table exists.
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
     * Synchronizes schema (tables, capabilities, services) for all subplugins.
     */
    public static function sync_all_features_schema(): void {
        foreach (array_keys(self::get_all_subplugins()) as $component) {
            self::ensure_feature_tables($component);
        }

        if (function_exists('update_capabilities')) {
            update_capabilities('format_vle');
        }

        self::ensure_feature_services(true);
    }

    /**
     * Ensures web service definitions from subplugins are registered in Moodle external_functions table.
     *
     * @param bool $force Force re-sync ignoring cache flag.
     */
    public static function ensure_feature_services(bool $force = false): void {
        global $CFG;

        $cachedflag = 'subplugins_services_synced_v6';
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
     * Retrieves detailed metadata about a subplugin for admin views.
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
     * Retrieves detailed metadata about all discovered subplugins.
     *
     * @return stdClass[] Array of subplugin info objects keyed by component name.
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
     * @param string $type The subplugin type.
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
     * Notifies all active coursefilter subplugins to extend activity (cm) template data.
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
     * Checks if any section subplugin provides a decisive permission for the section.
     *
     * @param section_info|stdClass $section Section object.
     * @param int $userid The user ID being evaluated.
     * @return bool|null True/false if a subplugin makes a decision, or null if all abstain.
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
     * Notifies all active section subplugins to extend course content template data.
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
     * Notifies all active section subplugins to extend the section control menu.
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
     * Executes before_http_headers across all active subplugins.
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
     * Discovers and merges all subplugin language strings for the requested language.
     *
     * @param string $lang Current language code.
     * @param array $string Reference to the format's $string array.
     */
    public static function load_feature_strings(string $lang, array &$string): void {
        feature_lang_manager::load_feature_strings($lang, $string);
    }

    /**
     * Discovers and merges all subplugin capabilities into the format capabilities array.
     *
     * @param array $capabilities Format base capabilities.
     * @return array Merged capabilities.
     */
    public static function merge_feature_capabilities(array $capabilities = []): array {
        return feature_capability_manager::merge_feature_capabilities($capabilities);
    }

    /**
     * Discovers and merges all subplugin web services into the format services arrays.
     *
     * @param array $functions Web service functions array passed by reference.
     * @param array $services  Web services array passed by reference.
     */
    public static function merge_feature_services(array &$functions, array &$services): void {
        feature_service_manager::merge_feature_services($functions, $services);
    }

    /**
     * Renders a Mustache template belonging to a subplugin.
     *
     * @param string $component The component name (e.g. 'section_roles').
     * @param string $templatename The template name inside templates/ (e.g. 'role_selector_items').
     * @param array|stdClass $context Template context data.
     * @return string Rendered HTML.
     */
    public static function render_feature_template(string $component, string $templatename, array|stdClass $context = []): string {
        return feature_template_manager::render($component, $templatename, $context);
    }
}
