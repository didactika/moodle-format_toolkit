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
        return $DB->get_records('format_vle_content_rules', null, 'sortorder ASC, id ASC');
    }

    /**
     * Retrieves only the active filters.
     *
     * @return array
     */
    public static function get_active_filters(): array {
        global $DB;
        return $DB->get_records('format_vle_content_rules', ['status' => 1], 'sortorder ASC, id ASC');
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

        foreach ($filters as $filter) {
            foreach (\format_vle\course_filters\base_filter::get_all_types() as $class) {
                if ($class::get_type() === $filter->match_type) {

                    if ($class::apply_rule($data, $mod, $filter)) {
                        if (!empty($data->modulefilters->hide_name) && empty($data->editing)) {
                            $data->hide_native_name = true;
                        }
                        return true;
                    }
                }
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
        $filter = $DB->get_record('format_vle_content_rules', ['id' => $id], '*', MUST_EXIST);
        $filter->status = $filter->status ? 0 : 1;
        $filter->timemodified = time();
        $DB->update_record('format_vle_content_rules', $filter);
    }

    /**
     * Physically removes a filter from the database.
     *
     * @param int $id
     */
    public static function delete_filter(int $id): void {
        global $DB;
        $DB->delete_records('format_vle_content_rules', ['id' => $id]);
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
        $filterlist = array_values($filters);
        $currentindex = false;

        foreach ($filterlist as $i => $f) {
            if ($f->id == $id) {
                $currentindex = $i;
                break;
            }
        }

        if ($currentindex !== false) {
            if ($direction === 'moveup' && $currentindex > 0) {
                $temp = $filterlist[$currentindex - 1];
                $filterlist[$currentindex - 1] = $filterlist[$currentindex];
                $filterlist[$currentindex] = $temp;
            } elseif ($direction === 'movedown' && $currentindex < count($filterlist) - 1) {
                $temp = $filterlist[$currentindex + 1];
                $filterlist[$currentindex + 1] = $filterlist[$currentindex];
                $filterlist[$currentindex] = $temp;
            }

            foreach ($filterlist as $index => $f) {
                $neworder = $index + 1;
                if ($f->sortorder != $neworder) {
                    $DB->set_field('format_vle_content_rules', 'sortorder', $neworder, ['id' => $f->id]);
                }
            }
        }
    }
}
