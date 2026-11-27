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

use format_vle\feature_base;
use core_component;
use stdClass;
use cm_info;
use section_info;

defined('MOODLE_INTERNAL') || die();

/**
 * Manager class to discover and coordinate format_vle subplugins (type: vlefeature).
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_manager {

    /** @var feature_base[]|null Cached subplugin instances */
    private static ?array $instances = null;

    /**
     * Clears cached subplugin instances.
     */
    public static function reset_cache(): void {
        self::$instances = null;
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

        $subplugintypes = ['vlefeature' => 'course/format/vle/feature'];
        return $subplugintypes;
    }

    /**
     * Resolves the full filesystem directory for a subplugin component (e.g. 'vlefeature_sectionroles').
     *
     * @param string $component The component name (e.g. 'vlefeature_sectionroles').
     * @return string|null Full directory path or null if not found.
     */
    public static function get_component_directory(string $component): ?string {
        global $CFG;

        if (strpos($component, 'vlefeature_') !== 0) {
            return null;
        }

        $featurename = substr($component, strlen('vlefeature_'));
        $types = self::get_subplugin_types();
        $relativedir = $types['vlefeature'] ?? 'course/format/vle/feature';

        $fulldir = $CFG->dirroot . '/' . $relativedir . '/' . $featurename;
        return is_dir($fulldir) ? $fulldir : null;
    }

    /**
     * Registers a PSR-4 autoloader for subplugins (vlefeature_*).
     */
    public static function register_autoloader(): void {
        static $registered = false;
        if ($registered) {
            return;
        }
        $registered = true;

        spl_autoload_register(function (string $classname): void {
            if (strpos($classname, 'vlefeature_') !== 0) {
                return;
            }
            $parts = explode('\\', $classname);
            $component = array_shift($parts);
            $dir = self::get_component_directory($component);
            if ($dir) {
                $subpath = implode('/', $parts);
                $file = $dir . '/classes/' . $subpath . '.php';
                if (file_exists($file)) {
                    global $CFG, $DB, $PAGE, $OUTPUT, $USER, $SITE;
                    require_once($file);
                }
            }
        });
    }

    /**
     * Discovers all feature directories declared in db/subplugins.json.
     *
     * @return array Array of [feature_name => full_directory_path].
     */
    public static function get_feature_list(): array {
        global $CFG;

        if (class_exists('core_component')) {
            $plugins = core_component::get_plugin_list('vlefeature');
            if (!empty($plugins)) {
                return $plugins;
            }
        }

        $types = self::get_subplugin_types();
        $relativedir = $types['vlefeature'] ?? 'course/format/vle/feature';
        $featuresdir = $CFG->dirroot . '/' . $relativedir;

        $discovered = [];
        if (is_dir($featuresdir)) {
            foreach (scandir($featuresdir) as $item) {
                if ($item[0] === '.' || !is_dir("$featuresdir/$item")) {
                    continue;
                }
                $discovered[$item] = "$featuresdir/$item";
            }
        }
        return $discovered;
    }

    /**
     * Standard alias to get_feature_list, mirroring core_component::get_plugin_list().
     *
     * @param string $type The subplugin type (defaults to 'vlefeature').
     * @return array
     */
    public static function get_plugin_list(string $type = 'vlefeature'): array {
        return self::get_feature_list();
    }

    /**
     * Discovers and instantiates all installed subplugins of type 'vlefeature'.
     *
     * @return feature_base[] Array of subplugin instances keyed by subplugin name.
     */
    public static function get_all_features(): array {
        if (self::$instances !== null) {
            return self::$instances;
        }

        self::register_autoloader();
        self::$instances = [];
        $plugins = self::get_feature_list();

        foreach ($plugins as $pluginname => $plugindir) {
            $featurefile = "$plugindir/classes/feature.php";
            if (file_exists($featurefile)) {
                require_once($featurefile);
            }
            $classname = "\\vlefeature_{$pluginname}\\feature";
            if (class_exists($classname)) {
                $feature = new $classname();
                if ($feature instanceof feature_base && $feature->is_enabled()) {
                    self::$instances[$pluginname] = $feature;
                }
            }
        }

        return self::$instances;
    }

    /**
     * Ensures that any database tables defined in a feature's db/install.xml exist.
     *
     * @param string $featurename The feature name (e.g. 'sectionroles').
     */
    public static function ensure_feature_tables(string $featurename): void {
        global $CFG, $DB;

        $featuresdir = $CFG->dirroot . '/course/format/vle/feature/' . $featurename;
        $xmlfile = "$featuresdir/db/install.xml";
        if (!file_exists($xmlfile)) {
            return;
        }

        $cachedflag = "tables_checked_{$featurename}";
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
            'vlefeature_sectionroles' => 'format_vle_section_roles',
            'vlefeature_coursefilters' => 'format_vle_filters',
        ];

        foreach ($structure->getTables() as $table) {
            $tablename = $table->getName();
            if ($dbman->table_exists($tablename)) {
                continue;
            }
            if (isset($legacytablemap[$tablename]) && $dbman->table_exists($legacytablemap[$tablename])) {
                continue;
            }
            $dbman->create_table($table);
        }

        set_config($cachedflag, 1, 'format_vle');
    }

    /**
     * Synchronizes schema (tables and capabilities) for all subplugins.
     */
    public static function sync_all_features_schema(): void {
        $features = self::get_feature_list();
        foreach (array_keys($features) as $name) {
            self::ensure_feature_tables($name);
        }

        if (function_exists('update_capabilities')) {
            update_capabilities('format_vle');
        }
    }

    /**
     * Checks if a specific feature is enabled.
     *
     * @param string $featurename The feature name (e.g. 'coursefilters').
     * @return bool
     */
    public static function is_feature_enabled(string $featurename): bool {
        $enabled = get_config('format_vle', "enable_feature_{$featurename}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }
        if ($featurename === 'coursefilters') {
            $legacy = get_config('format_vle', 'enable_course_filters');
            if ($legacy !== false && $legacy !== null) {
                return (bool)$legacy;
            }
        }
        return true;
    }

    /**
     * Retrieves detailed metadata about a feature for admin views.
     *
     * @param string $featurename The feature name.
     * @return stdClass|null
     */
    public static function get_feature_info(string $featurename): ?stdClass {
        global $CFG;

        $features = self::get_feature_list();
        if (!isset($features[$featurename])) {
            return null;
        }

        $plugindir = $features[$featurename];
        $info = new stdClass();
        $info->name = $featurename;
        $info->component = "vlefeature_{$featurename}";
        $info->dir = $plugindir;

        // Version.
        $info->version = '—';
        $versionfile = "$plugindir/version.php";
        if (file_exists($versionfile)) {
            $plugin = new stdClass();
            include($versionfile);
            if (!empty($plugin->version)) {
                $info->version = (string)$plugin->version;
            }
        }

        // Display name.
        if (get_string_manager()->string_exists('pluginname', $info->component)) {
            $info->displayname = get_string('pluginname', $info->component);
        } else if (get_string_manager()->string_exists("feature:{$featurename}", 'format_vle')) {
            $info->displayname = get_string("feature:{$featurename}", 'format_vle');
        } else {
            $info->displayname = ucfirst($featurename);
        }

        // Description.
        if (get_string_manager()->string_exists('plugindescription', $info->component)) {
            $info->description = get_string('plugindescription', $info->component);
        } else if (get_string_manager()->string_exists('description', $info->component)) {
            $info->description = get_string('description', $info->component);
        } else if (get_string_manager()->string_exists("feature:{$featurename}_desc", 'format_vle')) {
            $info->description = get_string("feature:{$featurename}_desc", 'format_vle');
        } else {
            $info->description = '';
        }

        // Status.
        $info->enabled = self::is_feature_enabled($featurename);

        // Settings links.
        $info->settingslinks = [];
        $classname = "\\vlefeature_{$featurename}\\feature";
        if (class_exists($classname)) {
            $instance = new $classname();
            if ($instance instanceof feature_base) {
                $info->settingslinks = $instance->get_settings_links();
            }
        }
        if (empty($info->settingslinks)) {
            // Fallback for backward compatibility.
            if ($featurename === 'coursefilters') {
                $info->settingslinks[] = [
                    'url' => new \moodle_url('/course/format/vle/feature/coursefilters/settings/manage.php'),
                    'title' => get_string('course_modules_filters:course_filters', 'format_vle'),
                ];
            } else if ($featurename === 'sectionroles') {
                $info->settingslinks[] = [
                    'url' => new \moodle_url('/course/format/vle/feature/sectionroles/settings/course_sections_management.php'),
                    'title' => get_string('settingpage:course_sections_management', 'format_vle'),
                ];
                $info->settingslinks[] = [
                    'url' => new \moodle_url('/course/format/vle/feature/sectionroles/settings/massive_section_permissions.php'),
                    'title' => get_string('settingpage:massive_section_permissions', 'format_vle'),
                ];
            }
        }

        return $info;
    }

    /**
     * Retrieves detailed metadata about all discovered features.
     *
     * @return stdClass[] Array of feature info objects keyed by feature name.
     */
    public static function get_all_features_info(): array {
        $list = [];
        foreach (array_keys(self::get_feature_list()) as $featurename) {
            $info = self::get_feature_info($featurename);
            if ($info) {
                $list[$featurename] = $info;
            }
        }
        return $list;
    }

    /**
     * Standard alias to get_all_features_info, mirroring core_plugin_manager::get_plugins_of_type().
     *
     * @param string $type The subplugin type (defaults to 'vlefeature').
     * @return stdClass[]
     */
    public static function get_plugins_of_type(string $type = 'vlefeature'): array {
        return self::get_all_features_info();
    }

    /**
     * Standard alias to get_feature_info, mirroring core_plugin_manager::get_plugin_info().
     *
     * @param string $component The component name (e.g. 'vlefeature_sectionroles' or 'sectionroles').
     * @return stdClass|null
     */
    public static function get_plugin_info(string $component): ?stdClass {
        $featurename = strpos($component, 'vlefeature_') === 0
            ? substr($component, strlen('vlefeature_'))
            : $component;
        return self::get_feature_info($featurename);
    }

    /**
     * Standard alias to is_feature_enabled, mirroring core_plugin_manager::is_plugin_enabled().
     *
     * @param string $component The component name.
     * @return bool
     */
    public static function is_plugin_enabled(string $component): bool {
        $featurename = strpos($component, 'vlefeature_') === 0
            ? substr($component, strlen('vlefeature_'))
            : $component;
        return self::is_feature_enabled($featurename);
    }

    /**
     * Notifies all active subplugins to extend activity (cm) template data.
     *
     * @param stdClass $data Template data passed by reference.
     * @param cm_info $cm Current course module object.
     */
    public static function extend_cm_data(stdClass &$data, cm_info $cm): void {
        foreach (self::get_all_features() as $feature) {
            $feature->extend_cm_data($data, $cm);
        }
    }

    /**
     * Checks if any subplugin provides a decisive permission for the section.
     * Stops and returns the first non-null decision (true or false).
     *
     * @param section_info|stdClass $section Section object.
     * @param int $userid The user ID being evaluated.
     * @return bool|null True/false if a subplugin makes a decision, or null if all abstain.
     */
    public static function check_section_permission(section_info|stdClass $section, int $userid): ?bool {
        foreach (self::get_all_features() as $feature) {
            $result = $feature->check_section_permission($section, $userid);
            if ($result !== null) {
                return $result;
            }
        }
        return null;
    }

    /**
     * Notifies all active subplugins to extend course content template data.
     *
     * @param stdClass $data Template data passed by reference.
     */
    public static function extend_content_data(stdClass &$data): void {
        foreach (self::get_all_features() as $feature) {
            $feature->extend_content_data($data);
        }
    }

    /**
     * Notifies all active subplugins to extend the section control menu.
     *
     * @param \action_menu $menu The section action menu.
     * @param section_info $section The section object.
     * @param \core_courseformat\base $format The course format instance.
     */
    public static function extend_section_control_menu(\action_menu $menu, section_info $section, \core_courseformat\base $format): void {
        foreach (self::get_all_features() as $feature) {
            $feature->extend_section_control_menu($menu, $section, $format);
        }
    }

    /**
     * Executes before_http_headers across all active subplugins.
     */
    public static function execute_before_http_headers(): void {
        foreach (self::get_all_features() as $feature) {
            $feature->before_http_headers();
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
     * @param string $featurename The subplugin name (e.g. 'sectionroles').
     * @param string $templatename The template name inside templates/ (e.g. 'role_selector_items').
     * @param array|stdClass $context Template context data.
     * @return string Rendered HTML.
     */
    public static function render_feature_template(string $featurename, string $templatename, array|stdClass $context = []): string {
        return feature_template_manager::render($featurename, $templatename, $context);
    }
}
