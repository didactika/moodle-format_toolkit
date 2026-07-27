<?php
namespace format_vle\course_filters;

defined('MOODLE_INTERNAL') || die();

/**
 * Manager for the unified management and organization of Course Filters.
 *
 * @package    format_vle
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class manager {

    /** @var array|null Static cache to avoid repeated requests during the same load */
    protected static $allfilters = null;
    protected static $activefilters = null;

    /**
     * Clears the caches (static and MUC).
     * Must be called whenever a filter is modified, created, or deleted.
     */
    public static function purge_caches(): void {
        self::$allfilters = null;
        self::$activefilters = null;
        $cache = \cache::make('format_vle', 'coursefilters');
        $cache->delete('all');
    }

    /**
     * Retrieves all registered filters, sorted strictly by priority.
     * Implements static caching, MUC caching, and JSON pre-processing.
     *
     * @return array
     */
    public static function get_all_filters(): array {
        if (self::$allfilters !== null) {
            return self::$allfilters;
        }

        $cache = \cache::make('format_vle', 'coursefilters');
        $filters = $cache->get('all');

        if ($filters === false) {
            global $DB;
            $filters = $DB->get_records('format_vle_filters', [], 'sortorder ASC, id ASC');

            foreach ($filters as $filter) {
                $filter->target_modules_arr = json_decode($filter->target_modules ?? '', true) ?: [];
                $filter->target_fields_arr = json_decode($filter->target_fields ?? '', true) ?: [];
                $filter->display_options_arr = json_decode($filter->display_options ?? '', true) ?: [];

                $pattern = $filter->match_pattern ?? '';
                $filter->compiled_pattern = '#' . str_replace('#', '\#', $pattern) . '#iu';
            }

            $cache->set('all', $filters);
        }

        self::$allfilters = $filters;
        return self::$allfilters;
    }

    /**
     * Retrieves only the active filters.
     * It draws directly from get_all_filters to inherit its performance.
     *
     * @return array
     */
    public static function get_active_filters(): array {
        if (self::$activefilters !== null) {
            return self::$activefilters;
        }

        $allfilters = self::get_all_filters();
        self::$activefilters = array_filter($allfilters, function($filter) {
            return !empty($filter->status);
        });

        return self::$activefilters;
    }

    /**
     * Evaluates and applies the matching filter with the highest priority.
     * Stops execution at the first valid match.
     *
     * @param \stdClass $data Mustache template data passed by reference.
     * @param \cm_info $mod Current course module.
     * @return bool True if a filter was applied, False otherwise.
     */
    public static function apply_highest_priority_filter(\stdClass &$data, \cm_info $mod): bool {
        $filters = self::get_active_filters();
        $registeredhandlers = \format_vle\course_filters\base_filter::get_registered_handlers();

        foreach ($filters as $filter) {
            $targets = $filter->target_modules_arr;

            if (empty($targets) || !in_array($mod->modname, $targets)) {
                continue;
            }

            $applied = false;

            if (isset($registeredhandlers[$mod->modname])) {
                $handlerclass = $registeredhandlers[$mod->modname];
                if ($handlerclass::apply_rule($data, $mod, $filter)) {
                    $applied = true;
                }
            }

            if (!$applied && \format_vle\course_filters\generic::apply_rule($data, $mod, $filter)) {
                $applied = true;
            }

            if ($applied) {
                if (!empty($data->modulefilters->hide_name) && empty($data->editing)) {
                    $data->hide_native_name = true;
                }

                $options = $filter->display_options_arr;

                if (!empty($options['ignore_display'])) {
                    $standardurl = new \moodle_url('/mod/' . $mod->modname . '/view.php', ['id' => $mod->id]);
                    $standardurlstr = $standardurl->out(false);

                    $data->hasurl = true;
                    $data->url = $standardurlstr;

                    if (property_exists($data, 'onclick')) {
                        unset($data->onclick);
                    }

                    $clean_onclick = function(&$item) use (&$clean_onclick, $standardurlstr) {
                        if (is_array($item)) {
                            if (array_key_exists('onclick', $item)) {
                                unset($item['onclick']);
                            }
                            if (array_key_exists('url', $item) && is_string($item['url'])) {
                                $item['url'] = $standardurlstr;
                            }
                            if (isset($item['displayvalue']) && is_string($item['displayvalue'])) {
                                $item['displayvalue'] = preg_replace('/onclick="[^"]*"/i', '', $item['displayvalue']);
                            }
                            foreach ($item as &$val) {
                                if (is_array($val) || is_object($val)) {
                                    $clean_onclick($val);
                                }
                            }
                        } elseif (is_object($item)) {
                            if (property_exists($item, 'onclick')) {
                                unset($item->onclick);
                            }
                            if (property_exists($item, 'url') && is_string($item->url)) {
                                $item->url = $standardurlstr;
                            }
                            if (property_exists($item, 'displayvalue') && is_string($item->displayvalue)) {
                                $item->displayvalue = preg_replace('/onclick="[^"]*"/i', '', $item->displayvalue);
                            }
                            foreach (get_object_vars($item) as $key => $val) {
                                if (is_array($val) || is_object($val)) {
                                    $clean_onclick($item->$key);
                                }
                            }
                        }
                    };

                    $clean_onclick($data);
                }

                return true;
            }
        }

        return false;
    }


    /**
     * Toggles the enabled/disabled state of a filter.
     *
     * @param int $id
     */
    public static function toggle_filter_status(int $id): void {
        global $DB;
        $filter = $DB->get_record('format_vle_filters', ['id' => $id], 'id, status', MUST_EXIST);
        $filter->status = $filter->status ? 0 : 1;
        $DB->update_record('format_vle_filters', $filter);

        self::purge_caches();
    }

    /**
     * Physically removes a filter from the database.
     *
     * @param int $id
     */
    public static function delete_filter(int $id): void {
        global $DB;
        $DB->delete_records('format_vle_filters', ['id' => $id]);

        self::purge_caches();
    }

    /**
     * Shifts the hierarchy of a filter by recalculating and normalizing the numerical order.
     *
     * @param int $id
     * @param string $direction ('moveup' o 'movedown')
     */
    public static function move_filter_priority(int $id, string $direction): void {
        global $DB;
        $filters = self::get_all_filters();
        $sequence = array_keys($filters);
        $pos = array_search($id, $sequence);

        if ($pos === false) return;

        $swap_pos = ($direction === 'moveup') ? $pos - 1 : $pos + 1;

        if (isset($sequence[$swap_pos])) {
            $current = $filters[$sequence[$pos]];
            $swap = $filters[$sequence[$swap_pos]];

            $temp = $current->sortorder;
            $current->sortorder = $swap->sortorder;
            $swap->sortorder = $temp;

            if ($current->sortorder == $swap->sortorder) {
                $current->sortorder = $pos;
                $swap->sortorder = $swap_pos;
            }

            $update_current = (object)['id' => $current->id, 'sortorder' => $current->sortorder];
            $update_swap = (object)['id' => $swap->id, 'sortorder' => $swap->sortorder];

            $DB->update_record('format_vle_filters', $update_current);
            $DB->update_record('format_vle_filters', $update_swap);

            self::purge_caches();
        }
    }
}
