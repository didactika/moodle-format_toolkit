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

use stdClass;
use cm_info;
use section_info;
use action_menu;
use core_courseformat\base as format_base;

/**
 * Universal manager for format features (subplugins) grouped by types (tool, layout).
 *
 * Discovers, coordinates, and manages features declared in db/subplugins.json.
 * Agnostic to parent format renaming: features do not use format-specific prefixes.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_manager {
    /** @var string Subplugin version matches disk version and meets all requirements. */
    public const VERSION_STATUS_UPTODATE = 'uptodate';

    /** @var string Subplugin has not been installed yet in configuration. */
    public const VERSION_STATUS_NEW = 'new';

    /** @var string Subplugin on disk has a higher version than installed version. */
    public const VERSION_STATUS_UPGRADE = 'upgrade';

    /** @var string Subplugin on disk has a lower version than installed version (blocked). */
    public const VERSION_STATUS_DOWNGRADE = 'downgrade';

    /** @var string Subplugin metadata or requirements are invalid/incompatible (blocked). */
    public const VERSION_STATUS_INCOMPATIBLE = 'incompatible';

    /** @var feature_base[]|null Cached feature instances */
    private static ?array $instances = null;

    /** @var stdClass[]|null Cached subplugin version info keyed by canonical component */
    private static ?array $versioncache = null;

    /** @var array Map of shortnames to canonical frankenstyle components */
    private const LEGACY_MAP = [];

    /**
     * Clears cached feature instances and version metadata.
     */
    public static function reset_cache(): void {
        self::$instances = null;
        self::$versioncache = null;
        lang_manager::reset_cache();
        view_manager::reset_cache();
        template_manager::reset_cache();
    }

    /**
     * Normalizes any component or legacy name to the canonical frankenstyle component.
     *
     * @param string $name Component or legacy name.
     * @return string Canonical component name (e.g. 'tool_example').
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

        $jsonfile = $CFG->dirroot . '/course/format/toolkit/db/subplugins.json';
        if (file_exists($jsonfile)) {
            $data = json_decode(file_get_contents($jsonfile), true);
            if (!empty($data['plugintypes'])) {
                $subplugintypes = (array)$data['plugintypes'];
                return $subplugintypes;
            }
        }

        $subplugintypes = [
            'tool' => 'course/format/toolkit/tool',
            'layout' => 'course/format/toolkit/layout',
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
     * @param string $component The component name (e.g. 'tool_example').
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
     * Registers a PSR-4 autoloader for format_toolkit\features, all features, and legacy aliases.
     */
    public static function register_autoloader(): void {
        static $registered = false;
        if ($registered) {
            return;
        }
        $registered = true;

        spl_autoload_register(function (string $classname): void {
            if (strpos($classname, 'format_toolkit\\') === 0) {
                $subpath = str_replace('\\', '/', substr($classname, strlen('format_toolkit\\')));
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
            if (!self::is_feature_runnable($component)) {
                continue;
            }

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
     * Checks if a specific feature is enabled and runnable.
     *
     * Subplugins pending installation/upgrade or blocked by version constraints always return false.
     *
     * @param string $component The component or legacy name.
     * @return bool
     */
    public static function is_feature_enabled(string $component): bool {
        $canonical = self::normalize_component($component);
        if (!self::is_feature_runnable($canonical)) {
            return false;
        }

        $instances = self::get_all_features();
        if (isset($instances[$canonical])) {
            return $instances[$canonical]->is_enabled();
        }

        $enabled = get_config('format_toolkit', "enable_subplugin_{$canonical}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        $parts = explode('_', $canonical, 2);
        $shortname = $parts[1] ?? $canonical;
        $enabled = get_config('format_toolkit', "enable_feature_{$shortname}");
        if ($enabled !== false && $enabled !== null) {
            return (bool)$enabled;
        }

        return true;
    }

    /**
     * Formats a version validation message using lang strings when available.
     *
     * @param string $key Language string key under format_toolkit.
     * @param string $fallback Fallback English message template.
     * @param mixed $a Placeholder value(s).
     * @return string
     */
    private static function format_version_error(string $key, string $fallback, mixed $a = null): string {
        if (
            function_exists('get_string')
            && function_exists('get_string_manager')
            && get_string_manager()->string_exists($key, 'format_toolkit')
        ) {
            return get_string($key, 'format_toolkit', $a);
        }

        if (is_array($a)) {
            foreach ($a as $k => $v) {
                $fallback = str_replace('{$a->' . $k . '}', (string)$v, $fallback);
            }
        } else if ($a !== null) {
            $fallback = str_replace('{$a}', (string)$a, $fallback);
        }

        return $fallback;
    }

    /**
     * Returns the stored installed version for a subplugin component.
     *
     * @param string $component Component or legacy shortname.
     * @return int|null Stored version integer or null if not installed yet.
     */
    public static function get_installed_version(string $component): ?int {
        $canonical = self::normalize_component($component);
        $val = get_config('format_toolkit', "subplugin_version_{$canonical}");
        if ($val === false || $val === null || !is_numeric($val) || (int)$val <= 0) {
            return null;
        }
        return (int)$val;
    }

    /**
     * Reads and validates version metadata and requirements for a subplugin.
     *
     * Validation order mirrors Moodle's core_plugin_manager / upgradelib:
     * missing version -> component mismatch -> Moodle $CFG->version requires ->
     * $plugin->dependencies -> disk vs installed version comparison.
     *
     * @param string $component Component or shortname.
     * @param bool $usecache Whether to use per-request cache.
     * @return stdClass Version info object.
     */
    public static function get_version_info(string $component, bool $usecache = true): stdClass {
        global $CFG;

        $canonical = self::normalize_component($component);
        if ($usecache && self::$versioncache !== null && isset(self::$versioncache[$canonical])) {
            return self::$versioncache[$canonical];
        }

        $info = new stdClass();
        $info->component = $canonical;
        $info->version = null;
        $info->installedversion = self::get_installed_version($canonical);
        $info->requires = null;
        $info->declaredcomponent = null;
        $info->dependencies = [];
        $info->maturity = null;
        $info->release = null;
        $info->versionstatus = self::VERSION_STATUS_UPTODATE;
        $info->versionerror = '';

        $dir = self::get_component_directory($canonical);
        $versionfile = $dir ? "{$dir}/version.php" : '';
        if ($versionfile !== '' && file_exists($versionfile)) {
            $plugin = new stdClass();
            include($versionfile);

            if (isset($plugin->version) && is_numeric($plugin->version) && (int)$plugin->version > 0) {
                $info->version = (int)$plugin->version;
            }
            if (isset($plugin->requires) && is_numeric($plugin->requires)) {
                $info->requires = (int)$plugin->requires;
            }
            if (isset($plugin->component) && is_string($plugin->component)) {
                $info->declaredcomponent = $plugin->component;
            }
            if (isset($plugin->dependencies) && is_array($plugin->dependencies)) {
                $info->dependencies = $plugin->dependencies;
            }
            if (isset($plugin->maturity)) {
                $info->maturity = $plugin->maturity;
            }
            if (isset($plugin->release)) {
                $info->release = $plugin->release;
            }
        }

        // 1. Missing or invalid $plugin->version.
        if ($info->version === null) {
            $info->versionstatus = self::VERSION_STATUS_INCOMPATIBLE;
            $info->versionerror = self::format_version_error(
                'subplugin_error_missing_version',
                'Missing or invalid version.php definition.'
            );
        } else if ($info->declaredcomponent !== null && $info->declaredcomponent !== $canonical) {
            // 2. Component name mismatch.
            $info->versionstatus = self::VERSION_STATUS_INCOMPATIBLE;
            $info->versionerror = self::format_version_error(
                'subplugin_error_component_mismatch',
                'Component mismatch: expected {$a->expected}, found {$a->found}.',
                ['expected' => $canonical, 'found' => $info->declaredcomponent]
            );
        } else if ($info->requires !== null && !empty($CFG->version) && (float)$CFG->version < (float)$info->requires) {
            // 3. Moodle core version requirement.
            $info->versionstatus = self::VERSION_STATUS_INCOMPATIBLE;
            $info->versionerror = self::format_version_error(
                'subplugin_error_requires_moodle',
                'Requires Moodle version {$a->required} (current: {$a->current}).',
                ['required' => $info->requires, 'current' => $CFG->version]
            );
        } else {
            // 4. Declared plugin/subplugin dependencies.
            $subplugins = self::get_all_subplugins();
            $depfailed = false;
            foreach ($info->dependencies as $dep => $reqver) {
                $depver = null;
                if ($dep === 'format_toolkit') {
                    $depver = get_config('format_toolkit', 'version');
                } else if (isset($subplugins[self::normalize_component($dep)])) {
                    $depver = self::get_installed_version($dep);
                } else {
                    $depver = get_config($dep, 'version');
                }

                $anyver = defined('ANY_VERSION') && $reqver === ANY_VERSION;
                if (empty($depver) || (!$anyver && (int)$depver < (int)$reqver)) {
                    $info->versionstatus = self::VERSION_STATUS_INCOMPATIBLE;
                    $info->versionerror = self::format_version_error(
                        'subplugin_error_missing_dependency',
                        'Missing or outdated dependency: {$a->dependency} (requires {$a->required}).',
                        ['dependency' => $dep, 'required' => $reqver]
                    );
                    $depfailed = true;
                    break;
                }
            }

            // 5. Disk version vs installed version comparison.
            if (!$depfailed) {
                if ($info->installedversion === null) {
                    $info->versionstatus = self::VERSION_STATUS_NEW;
                } else if ($info->version < $info->installedversion) {
                    $info->versionstatus = self::VERSION_STATUS_DOWNGRADE;
                    $info->versionerror = self::format_version_error(
                        'subplugin_error_downgrade',
                        'Cannot downgrade from installed version {$a->installed} to {$a->disk}.',
                        ['installed' => $info->installedversion, 'disk' => $info->version]
                    );
                } else if ($info->version > $info->installedversion) {
                    $info->versionstatus = self::VERSION_STATUS_UPGRADE;
                } else {
                    $info->versionstatus = self::VERSION_STATUS_UPTODATE;
                }
            }
        }

        if (self::$versioncache === null) {
            self::$versioncache = [];
        }
        self::$versioncache[$canonical] = $info;

        return $info;
    }

    /**
     * Checks whether a subplugin passes version validation and is up-to-date.
     *
     * @param string $component Component or shortname.
     * @return bool
     */
    public static function is_feature_runnable(string $component): bool {
        return self::get_version_info($component)->versionstatus === self::VERSION_STATUS_UPTODATE;
    }

    /**
     * Checks whether format_toolkit is currently installed in Moodle's database.
     *
     * Prevents hooks or runtime sync helpers from recreating config, tables, or
     * external service records after uninstall while the folder is still on disk,
     * or before installation completes.
     *
     * @return bool True if format_toolkit has an installed version record.
     */
    public static function is_format_installed(): bool {
        return !empty(get_config('format_toolkit', 'version'));
    }

    /**
     * Ensures that any database tables defined in a feature's db/install.xml exist.
     *
     * @param string $component The component name.
     * @param bool $force Bypass the cached tables_checked flag and re-verify DB tables.
     */
    public static function ensure_feature_tables(string $component, bool $force = false): void {
        global $CFG, $DB;

        if (!self::is_format_installed()) {
            return;
        }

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
        if (!$force && get_config('format_toolkit', $cachedflag)) {
            return;
        }

        require_once($CFG->libdir . '/ddllib.php');

        $xmldbfile = new \xmldb_file($xmlfile);
        if (!$xmldbfile->loadXMLStructure()) {
            return;
        }

        $structure = $xmldbfile->getStructure();
        $dbman = $DB->get_manager();

        foreach ($structure->getTables() as $table) {
            $tablename = $table->getName();
            if ($dbman->table_exists($tablename)) {
                continue;
            }

            $dbman->create_table($table);
        }

        set_config($cachedflag, 1, 'format_toolkit');
    }

    /**
     * Installs or upgrades a single subplugin based on version validation.
     *
     * @param string $component Component or shortname.
     * @return array Result descriptor with keys component, action, oldversion, newversion, error.
     */
    public static function install_or_upgrade_feature(string $component): array {
        global $CFG;

        $canonical = self::normalize_component($component);
        $result = [
            'component' => $canonical,
            'action' => 'none',
            'oldversion' => null,
            'newversion' => null,
            'error' => '',
        ];

        if (!self::is_format_installed()) {
            return $result;
        }

        $subplugins = self::get_all_subplugins();
        if (!isset($subplugins[$canonical])) {
            $result['action'] = 'error';
            $result['error'] = "Unknown subplugin component: {$canonical}";
            return $result;
        }

        $sub = $subplugins[$canonical];
        $vinfo = self::get_version_info($canonical, false);
        $result['oldversion'] = $vinfo->installedversion;
        $result['newversion'] = $vinfo->version;

        if (
            $vinfo->versionstatus === self::VERSION_STATUS_INCOMPATIBLE
            || $vinfo->versionstatus === self::VERSION_STATUS_DOWNGRADE
        ) {
            $result['action'] = 'error';
            $result['error'] = $vinfo->versionerror;
            return $result;
        }

        if ($vinfo->versionstatus === self::VERSION_STATUS_UPTODATE) {
            self::ensure_feature_tables($canonical, false);
            return $result;
        }

        require_once($CFG->libdir . '/ddllib.php');

        if ($vinfo->versionstatus === self::VERSION_STATUS_NEW) {
            $installphp = "{$sub->dir}/db/install.php";
            if (file_exists($installphp)) {
                require_once($installphp);
                $installfn = "xmldb_{$canonical}_install";
                if (function_exists($installfn)) {
                    $installfn();
                }
            }

            self::ensure_feature_tables($canonical, true);
            set_config("subplugin_version_{$canonical}", $vinfo->version, 'format_toolkit');
            self::reset_cache();
            $result['action'] = 'installed';
            return $result;
        }

        if ($vinfo->versionstatus === self::VERSION_STATUS_UPGRADE) {
            $upgradephp = "{$sub->dir}/db/upgrade.php";
            if (file_exists($upgradephp)) {
                require_once($upgradephp);
                $upgradefn = "xmldb_{$canonical}_upgrade";
                if (function_exists($upgradefn)) {
                    $ok = $upgradefn($vinfo->installedversion);
                    if ($ok === false) {
                        $result['action'] = 'error';
                        $result['error'] = "Upgrade script failed for {$canonical}.";
                        return $result;
                    }
                }
            }

            self::ensure_feature_tables($canonical, true);
            set_config("subplugin_version_{$canonical}", $vinfo->version, 'format_toolkit');
            self::reset_cache();
            $result['action'] = 'upgraded';
            return $result;
        }

        return $result;
    }

    /**
     * Runs install or upgrade hooks for all discovered subplugins.
     *
     * @return array Array of install_or_upgrade_feature() results.
     */
    public static function install_all_features(): array {
        $results = [];
        foreach (array_keys(self::get_all_subplugins()) as $component) {
            $results[$component] = self::install_or_upgrade_feature($component);
        }
        self::reset_cache();
        return $results;
    }

    /**
     * Applies all pending subplugin installs/upgrades and refreshes capabilities and services.
     *
     * @return array Summary with keys updated (int), errors (string[]), results (array).
     */
    public static function apply_pending_upgrades(): array {
        $results = self::install_all_features();
        $updated = 0;
        $errors = [];

        foreach ($results as $component => $res) {
            if ($res['action'] === 'installed' || $res['action'] === 'upgraded') {
                $updated++;
            } else if ($res['action'] === 'error' && $res['error'] !== '') {
                $errors[$component] = "{$component}: {$res['error']}";
            }
        }

        if ($updated > 0) {
            if (function_exists('update_capabilities')) {
                update_capabilities('format_toolkit');
            }
            self::ensure_feature_services(true);
            self::reset_cache();
        }

        return [
            'updated' => $updated,
            'errors' => $errors,
            'results' => $results,
        ];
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
     * Synchronizes schema (tables, capabilities, services) for up-to-date features.
     *
     * Pending installs/upgrades are intentionally not applied silently here; use
     * apply_pending_upgrades() or install_all_features() for explicit version transitions.
     *
     * @param bool $force Force re-check of database tables ignoring cache flags.
     */
    public static function sync_all_features_schema(bool $force = false): void {
        if (!self::is_format_installed()) {
            return;
        }

        foreach (array_keys(self::get_all_subplugins()) as $component) {
            if (self::is_feature_runnable($component)) {
                self::ensure_feature_tables($component, $force);
            }
        }

        if (function_exists('update_capabilities')) {
            update_capabilities('format_toolkit');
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

        if ((function_exists('during_initial_install') && during_initial_install()) || !self::is_format_installed()) {
            return;
        }

        $cachedflag = 'subplugins_services_synced_v9';
        if (!$force && get_config('format_toolkit', $cachedflag)) {
            return;
        }

        if (file_exists($CFG->dirroot . '/course/format/toolkit/db/services.php')) {
            require_once($CFG->libdir . '/upgradelib.php');
            if (function_exists('external_update_descriptions')) {
                external_update_descriptions('format_toolkit');
            }
        }

        set_config($cachedflag, 1, 'format_toolkit');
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

        $vinfo = self::get_version_info($canonical);
        $info->version = $vinfo->version !== null ? (string)$vinfo->version : '—';
        $info->diskversion = $vinfo->version;
        $info->installedversion = $vinfo->installedversion;
        $info->requires = $vinfo->requires;
        $info->versionstatus = $vinfo->versionstatus;
        $info->versionerror = $vinfo->versionerror;
        $info->runnable = ($vinfo->versionstatus === self::VERSION_STATUS_UPTODATE);

        $strman = get_string_manager();
        if (lang_manager::string_exists($info->component, 'pluginname')) {
            $info->displayname = lang_manager::get_string($info->component, 'pluginname');
        } else if ($strman->string_exists('pluginname', $info->component)) {
            $info->displayname = get_string('pluginname', $info->component);
        } else {
            $info->displayname = ucfirst($sub->name);
        }

        if (lang_manager::string_exists($info->component, 'plugindescription')) {
            $info->description = lang_manager::get_string($info->component, 'plugindescription');
        } else if (lang_manager::string_exists($info->component, 'description')) {
            $info->description = lang_manager::get_string($info->component, 'description');
        } else if ($strman->string_exists('plugindescription', $info->component)) {
            $info->description = get_string('plugindescription', $info->component);
        } else if ($strman->string_exists('description', $info->component)) {
            $info->description = get_string('description', $info->component);
        } else {
            $info->description = '';
        }

        $info->enabled = self::is_feature_enabled($canonical);

        $info->iscourseview = false;
        $info->settingslinks = [];
        $instances = self::get_all_features();
        if (isset($instances[$canonical])) {
            $info->settingslinks = $instances[$canonical]->get_settings_links();
            $info->iscourseview = ($instances[$canonical] instanceof view_base);
        } else if ($sub->type === 'layout') {
            self::register_autoloader();
            $candidates = [
                "\\{$canonical}\\feature",
                "\\{$canonical}\\subplugin",
                "\\{$canonical}\\{$sub->type}",
            ];
            foreach ($candidates as $candidate) {
                if (class_exists($candidate)) {
                    $info->iscourseview = is_subclass_of($candidate, view_base::class);
                    break;
                }
            }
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
     * Executes before_http_headers across the active course view and compatible features.
     */
    public static function execute_before_http_headers(): void {
        global $COURSE;

        if ((function_exists('during_initial_install') && during_initial_install()) || !self::is_format_installed()) {
            return;
        }

        self::ensure_feature_services();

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
     * Checks if a specific feature component is installed and enabled.
     * If not installed, renders a warning with a Back button (no management link).
     * If installed but disabled, renders an info notice with Management + Back buttons.
     *
     * @param string $component Canonical or legacy component name (e.g. 'tool_example', 'layout_example').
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

        if (in_array($info->versionstatus, [self::VERSION_STATUS_NEW, self::VERSION_STATUS_UPGRADE], true)) {
            self::render_status_notice($title, $adminpagekey, 'pending_upgrade', $info->displayname ?: $title, true);
            return false;
        }

        if (in_array($info->versionstatus, [self::VERSION_STATUS_DOWNGRADE, self::VERSION_STATUS_INCOMPATIBLE], true)) {
            self::render_status_notice(
                $title,
                $adminpagekey,
                'version_blocked',
                (object)[
                    'name' => $info->displayname ?: $title,
                    'error' => $info->versionerror,
                ],
                true
            );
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
     * @param string $mode One of 'not_installed', 'disabled', 'pending_upgrade', or 'version_blocked'.
     * @param string|stdClass $label Display name or placeholder object of the feature.
     * @param bool $showmanagebtn Whether to include the link to subplugins management.
     */
    protected static function render_status_notice(
        string $title,
        string $adminpagekey,
        string $mode,
        string|stdClass $label,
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
            'pending_upgrade' => ['feature_pending_upgrade', 'alert-warning', 'i/warning', 'alert'],
            'version_blocked' => ['feature_version_blocked', 'alert-danger', 'i/risk_xss', 'alert'],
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
