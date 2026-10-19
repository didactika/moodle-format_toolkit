<?php
namespace format_vle\course_filters;

defined('MOODLE_INTERNAL') || die();

/**
 * Manager for exporting filters to YAML format (No external dependencies).
 *
 * @package    format_vle
 * @category   course_filters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class export_manager {

    public function export_single_filter(int $id): array {
        global $DB;
        $filter = $DB->get_record('format_vle_filters', ['id' => $id], '*', MUST_EXIST);
        $data = [$this->format_filter_data($filter)];

        return $this->create_temp_file($data, $filter->name);
    }

    public function export_bulk_filters(array $ids = []): ?array {
        global $DB;

        if (!empty($ids)) {
            list($insql, $params) = $DB->get_in_or_equal($ids);
            $filters = $DB->get_records_select('format_vle_filters', "id $insql", $params, 'sortorder ASC');
        } else {
            $filters = $DB->get_records('format_vle_filters', null, 'sortorder ASC');
        }

        if (empty($filters)) {
            return null;
        }

        $data = array_map([$this, 'format_filter_data'], array_values($filters));

        return $this->create_temp_file($data, 'bulk_export');
    }

    protected function create_temp_file(array $data, string $prefix): array {
        $tempdir = make_request_directory();
        $filename = 'filters_' . clean_param($prefix, PARAM_ALPHANUMEXT) . '_' . date('Ymd_His') . '.yaml';
        $filepath = $tempdir . '/' . $filename;

        file_put_contents($filepath, $this->array_to_yaml($data));

        return ['path' => $filepath, 'name' => $filename];
    }

    protected function format_filter_data(\stdClass $filter): array {
        return [
            'name'            => $filter->name,
            'target_modules'  => json_decode((string)$filter->target_modules, true) ?: [],
            'target_fields'   => json_decode((string)$filter->target_fields, true) ?: [],
            'match_pattern'   => $filter->match_pattern,
            'template'        => $filter->template,
            'display_options' => json_decode((string)$filter->display_options, true) ?: [],
            'status'          => (int)$filter->status,
        ];
    }

    /**
     * Ultra-lightweight and clean native YAML generator.
     */
    protected function array_to_yaml(array $data, int $indent = 0): string {
        $out = '';
        $prefix = str_repeat('  ', $indent);
        $is_list = array_keys($data) === range(0, count($data) - 1) && !empty($data);

        foreach ($data as $key => $value) {
            if ($is_list) {
                if (is_array($value) && !empty($value)) {
                    $first_key = array_key_first($value);
                    $first_val = $value[$first_key];

                    $out .= $prefix . '- ' . $first_key . ': ' . $this->format_yaml_value($first_val) . "\n";

                    unset($value[$first_key]);
                    if (!empty($value)) {
                        $out .= $this->array_to_yaml($value, $indent + 1);
                    }
                } else {
                    $out .= $prefix . '- ' . $this->format_yaml_value($value) . "\n";
                }
            } else {
                $line_prefix = $prefix . $key . ': ';

                if (is_array($value)) {
                    if (empty($value)) {
                        $out .= $line_prefix . "[]\n";
                    } else {
                        $out .= $line_prefix . "\n" . $this->array_to_yaml($value, $indent + 1);
                    }
                } else {
                    $out .= $line_prefix . $this->format_yaml_value($value) . "\n";
                }
            }
        }
        return $out;
    }

    /**
     * Formats simple values, escaping quotes if necessary.
     */
    protected function format_yaml_value($value): string {
        if (is_string($value) && (preg_match('/[\n:#\'"|>]/', $value) || $value === '')) {
            return "'" . str_replace("'", "''", $value) . "'";
        } elseif (is_bool($value)) {
            return $value ? 'true' : 'false';
        } elseif ($value === null) {
            return 'null';
        }
        return (string)$value;
    }
}
