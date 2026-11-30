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

use Mustache_Engine;
use Mustache_Loader_FilesystemLoader;
use stdClass;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/feature_manager.php');

/**
 * Template manager for format subplugins.
 *
 * Enables subplugins under any plugintype directory (section/*, coursefilter/*, security/*)
 * to have and render their own self-contained Mustache templates without requiring registration
 * in core_component and without placing templates in the format's root templates directory.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Maikol Toyo <maikoladriantoyoroque@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class feature_template_manager {

    /** @var Mustache_Engine[] Cached mustache engines per component */
    private static array $engines = [];

    /**
     * Renders a template belonging to a subplugin.
     *
     * @param string $component The component name (e.g. 'section_roles' or legacy 'sectionroles').
     * @param string $templatename The template name inside templates/ (e.g. 'role_selector_items').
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
                $helpers['str'] = [$stringhelper, 'str'];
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

            $cachedir = null;
            if (function_exists('make_localcache_directory')) {
                $cachedir = make_localcache_directory("mustache_subplugins/{$canonical}");
            }

            $options = [
                'loader' => new Mustache_Loader_FilesystemLoader($templatedir),
                'partials_loader' => new Mustache_Loader_FilesystemLoader($templatedir),
                'escape' => function_exists('s') ? 's' : 'htmlspecialchars',
            ];

            if ($cachedir) {
                $options['cache'] = $cachedir;
            }
            if (!empty($helpers)) {
                $options['helpers'] = $helpers;
            }

            self::$engines[$canonical] = new Mustache_Engine($options);
        }

        return self::$engines[$canonical]->render($templatename, $context);
    }
}
