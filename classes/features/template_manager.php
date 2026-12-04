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

use Mustache_Engine;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/feature_manager.php');
require_once(__DIR__ . '/lang_manager.php');
require_once(__DIR__ . '/subplugin_mustache_loader.php');

/**
 * Template manager for format features.
 *
 * Enables features under any plugintype directory (tool/*, layout/*)
 * to have and render their own self-contained Mustache templates without requiring registration
 * in core_component and without placing templates in the format's root templates directory.
 *
 * @package    format_toolkit
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class template_manager {
    /** @var Mustache_Engine[] Cached mustache engines per component */
    private static array $engines = [];

    /** @var array<string, array<string, bool>> Tracks templates already pushed into client-side JS cache per page */
    private static array $registeredtemplates = [];

    /**
     * Clears cached Mustache engines and client-side registration tracking.
     */
    public static function reset_cache(): void {
        self::$engines = [];
        self::$registeredtemplates = [];
    }

    /**
     * Renders a template belonging to a feature.
     *
     * @param string $component The component name (e.g. 'tool_example').
     * @param string $templatename The template name inside templates/ (e.g. 'my_template').
     * @param array|stdClass $context Context data for the template.
     * @return string Rendered HTML.
     */
    public static function render(string $component, string $templatename, array|stdClass $context = []): string {
        global $CFG, $PAGE, $OUTPUT;

        $dir = feature_manager::get_component_directory($component);
        if (!$dir) {
            return '';
        }

        $templatedir = $dir . '/templates';
        if (!is_dir($templatedir)) {
            return '';
        }

        $canonical = feature_manager::normalize_component($component);

        if (!isset(self::$engines[$canonical])) {
            require_once($CFG->libdir . '/mustache/src/Mustache/Autoloader.php');
            \Mustache_Autoloader::register();

            $helpers = [];

            if (class_exists('\\core\\output\\mustache_string_helper')) {
                $stringhelper = new \core\output\mustache_string_helper();
                $helpers['str'] = function ($text, $lambdahelper) use ($stringhelper) {
                    $parts = explode(',', (string)$text, 3);
                    $key = trim($parts[0] ?? '');
                    $comp = isset($parts[1]) ? trim($parts[1]) : '';
                    if (
                        $key !== ''
                        && $comp !== ''
                        && feature_manager::get_component_directory($comp) !== null
                        && lang_manager::string_exists($comp, $key)
                    ) {
                        $next = isset($parts[2]) ? trim($parts[2]) : '';
                        $a = null;
                        if ($next !== '') {
                            if (strpos($next, '{') === 0 && strpos($next, '{{') !== 0) {
                                $a = json_decode($lambdahelper->render($next));
                            } else {
                                $a = $lambdahelper->render($next);
                            }
                        }
                        return lang_manager::get_string($comp, $key, $a);
                    }
                    return $stringhelper->str($text, $lambdahelper);
                };
            }
            if (class_exists('\\core\\output\\mustache_clean_string_helper')) {
                $cleanstringhelper = new \core\output\mustache_clean_string_helper();
                $helpers['cleanstr'] = [$cleanstringhelper, 'cleanstr'];
            }
            if (class_exists('\\core\\output\\mustache_quote_helper')) {
                $quotehelper = new \core\output\mustache_quote_helper();
                $helpers['quote'] = [$quotehelper, 'quote'];
            }
            if (class_exists('\\core\\output\\mustache_javascript_helper') && !empty($PAGE)) {
                $jshelper = new \core\output\mustache_javascript_helper($PAGE);
                $helpers['js'] = [$jshelper, 'help'];
            }
            if (class_exists('\\core\\output\\mustache_pix_helper') && !empty($OUTPUT)) {
                $pixhelper = new \core\output\mustache_pix_helper($OUTPUT);
                $helpers['pix'] = [$pixhelper, 'pix'];
            }
            if (class_exists('\\core\\output\\mustache_shorten_text_helper')) {
                $shortentexthelper = new \core\output\mustache_shorten_text_helper();
                $helpers['shortentext'] = [$shortentexthelper, 'shorten'];
            }
            if (class_exists('\\core\\output\\mustache_user_date_helper')) {
                $userdatehelper = new \core\output\mustache_user_date_helper();
                $helpers['userdate'] = [$userdatehelper, 'transform'];
            }
            if (class_exists('\\core\\output\\mustache_uniqid_helper')) {
                $helpers['uniqid'] = new \core\output\mustache_uniqid_helper();
            }
            if (is_object($PAGE) && !empty($OUTPUT)) {
                $requires = ($PAGE instanceof \moodle_page) ? $PAGE->requires : ($PAGE->requires ?? null);
                if (!empty($requires)) {
                    $helpers['config'] = $requires->get_config_for_javascript($PAGE, $OUTPUT);
                }
            }

            $cachedir = null;
            if (function_exists('make_localcache_directory')) {
                $cachedir = make_localcache_directory("mustache_features/v2/{$canonical}");
            }

            $loader = new subplugin_mustache_loader($canonical, $templatedir);
            $options = [
                'loader' => $loader,
                'partials_loader' => $loader,
                'escape' => function_exists('s') ? 's' : 'htmlspecialchars',
                'pragmas' => [Mustache_Engine::PRAGMA_BLOCKS],
                'disallowednestedhelpers' => ['js'],
                'disable_lambda_rendering' => true,
            ];

            if ($cachedir) {
                $options['cache'] = $cachedir;
            }
            if (!empty($helpers)) {
                $options['helpers'] = $helpers;
            }

            $engineclass = class_exists('\\core\\output\\mustache_engine')
                ? '\\core\\output\\mustache_engine'
                : Mustache_Engine::class;
            self::$engines[$canonical] = new $engineclass($options);
        }

        $engine = self::$engines[$canonical];
        $prevuniqid = $engine->hasHelper('uniqid') ? $engine->getHelper('uniqid') : null;
        if (class_exists('\\core\\output\\mustache_uniqid_helper')) {
            $engine->addHelper('uniqid', new \core\output\mustache_uniqid_helper());
        }

        $rendered = $engine->render($templatename, $context);

        if ($prevuniqid !== null) {
            $engine->addHelper('uniqid', $prevuniqid);
        }

        return $rendered;
    }

    /**
     * Preloads subplugin Mustache templates into Moodle's client-side core/templates cache.
     *
     * Because Moodle's core_component does not register subplugins under course formats,
     * AJAX external_get_fragment/output_load_template calls cannot locate them directly.
     *
     * @param string $component Subplugin frankenstyle component (e.g. 'layout_sectionnavigation').
     * @param string[] $templatenames Template paths relative to templates/ (without .mustache).
     */
    public static function register_js_templates(string $component, array $templatenames): void {
        global $PAGE;

        if (empty($templatenames) || !is_object($PAGE)) {
            return;
        }
        $requires = ($PAGE instanceof \moodle_page) ? $PAGE->requires : ($PAGE->requires ?? null);
        if (empty($requires)) {
            return;
        }

        $canonical = feature_manager::normalize_component($component);
        $dir = feature_manager::get_component_directory($canonical);
        if (!$dir) {
            return;
        }

        $pagehash = spl_object_hash($PAGE);
        if (!isset(self::$registeredtemplates[$pagehash])) {
            self::$registeredtemplates[$pagehash] = [];
        }

        $topush = [];
        foreach ($templatenames as $name) {
            $clean = ltrim((string)$name, '/');
            if ($clean === '') {
                continue;
            }
            $fullname = "{$canonical}/{$clean}";
            if (!empty(self::$registeredtemplates[$pagehash][$fullname])) {
                continue;
            }
            $file = "{$dir}/templates/{$clean}.mustache";
            if (file_exists($file)) {
                $topush[$fullname] = (string)file_get_contents($file);
                self::$registeredtemplates[$pagehash][$fullname] = true;
            }
        }

        if (empty($topush)) {
            return;
        }

        $entriesjs = json_encode($topush, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        $requires->js_amd_inline(
            "window.__formatToolkitTemplates = Object.assign(window.__formatToolkitTemplates || {}, {$entriesjs});\n"
            . "require(['core/local/templates/renderer', 'core/config'], function(Renderer, Config) {"
            . "var Loader = Renderer.getLoader();"
            . "var t = window.__formatToolkitTemplates || {};"
            . "Object.keys(t).forEach(function(k) {"
            . "var key = Loader.getSearchKey(Config.theme, k);"
            . "if (!Loader.hasTemplateInCache(key)) {"
            . "delete Loader.templatePromises[key];"
            . "delete Loader.cachePartialPromises[key];"
            . "Loader.setTemplateInCache(key, t[k]);"
            . "}"
            . "});"
            . "});"
        );
    }
}
