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

    /**
     * Retrieves all registered filters, sorted strictly by priority.
     *
     * @return array
     */
    public static function get_all_filters(): array {
        global $DB;
        return $DB->get_records('format_vle_filters', [], 'sortorder ASC, id ASC');
    }

    /**
     * Retrieves only the active filters.
     *
     * @return array
     */
    public static function get_active_filters(): array {
        global $DB;
        return $DB->get_records('format_vle_filters', ['status' => 1], 'sortorder ASC, id ASC');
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
            $targets = json_decode($filter->target_modules, true) ?: [];
            if (!empty($targets) && !in_array($mod->modname, $targets)) {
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

                $options = json_decode($filter->display_options, true) ?: [];

                if (!empty($options['ignore_display'])) {
                    $data->url = 'javascript:void(0);';
                    $data->onclick = 'event.preventDefault();';
                    $data->activitylink = 'javascript:void(0);';

                    if (isset($data->linkclasses)) {
                        $data->linkclasses = str_replace(['aalink', 'stretched-link'], '', $data->linkclasses);
                    }

                    if (isset($data->cmname)) {
                        if (is_array($data->cmname)) {
                            $data->cmname['url'] = 'javascript:void(0);';
                            $data->cmname['onclick'] = 'event.preventDefault();';
                            if (isset($data->cmname['displayvalue'])) {
                                $html_val = $data->cmname['displayvalue'];
                                $html_val = preg_replace('/href="[^"]*"/i', 'href="javascript:void(0);"', $html_val);
                                $html_val = preg_replace('/onclick="[^"]*"/i', 'onclick="event.preventDefault();"', $html_val);
                                $html_val = preg_replace('/\b(aalink|stretched-link)\b/i', '', $html_val);
                                $data->cmname['displayvalue'] = $html_val;
                            }
                        } elseif (is_object($data->cmname)) {
                            $data->cmname->url = 'javascript:void(0);';
                            $data->cmname->onclick = 'event.preventDefault();';
                            if (isset($data->cmname->displayvalue)) {
                                $html_val = $data->cmname->displayvalue;
                                $html_val = preg_replace('/href="[^"]*"/i', 'href="javascript:void(0);"', $html_val);
                                $html_val = preg_replace('/onclick="[^"]*"/i', 'onclick="event.preventDefault();"', $html_val);
                                $html_val = preg_replace('/\b(aalink|stretched-link)\b/i', '', $html_val);
                                $data->cmname->displayvalue = $html_val;
                            }
                        }
                    }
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
    }

    /**
     * Physically removes a filter from the database.
     *
     * @param int $id
     */
    public static function delete_filter(int $id): void {
        global $DB;
        $DB->delete_records('format_vle_filters', ['id' => $id]);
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

            $DB->update_record('format_vle_filters', $current);
            $DB->update_record('format_vle_filters', $swap);
        }
    }
}
