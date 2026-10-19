<?php
namespace format_vle\course_filters;

defined('MOODLE_INTERNAL') || die();

/**
 * Manager for importing filters from YAML files.
 *
 * @package    format_vle
 * @category   course_filters
 * @copyright  2026 Didactika.org
 * @author     Miguel Rivas Morantes <miguelrivasmorantes@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class import_manager {

    public function process_import(int $draftitemid, string $conflictaction): array {
        global $USER;

        $results = ['imported' => 0, 'skipped' => 0, 'errors' => []];
        $fs = get_file_storage();
        $context = \context_user::instance($USER->id);
        $files = $fs->get_area_files($context->id, 'user', 'draft', $draftitemid, '', false);

        if (empty($files)) {
            $results['errors'][] = get_string('course_modules_filters:no_file_uploaded', 'format_vle');
            return $results;
        }

        $file = reset($files);
        return $this->import_from_yaml($file->get_content(), $conflictaction);
    }

    /**
     * Intelligent YAML parsing fallback.
     * Reads indentation to capture nested arrays and processes string escapes.
     */
    protected function fallback_parse(string $content): array {
        $lines = explode("\n", $content);
        $result = [];
        $filter = null;
        $current_key = null;
        $sub_key = null;

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || strpos($trimmed, '#') === 0) continue;

            if (preg_match('/^-\s*name:\s*(.*)$/', $line, $matches)) {
                if ($filter !== null) {
                    $result[] = $filter;
                }
                $filter = ['name' => $this->parse_yaml_value($matches[1])];
                $current_key = null;
                $sub_key = null;
                continue;
            }

            if ($filter === null) continue;

            if (preg_match('/^(\s*)-\s+(.*)$/', $line, $matches)) {
                if ($current_key) {
                    if (!isset($filter[$current_key]) || !is_array($filter[$current_key])) {
                        $filter[$current_key] = [];
                    }
                    $filter[$current_key][] = $this->parse_yaml_value($matches[2]);
                }
                continue;
            }

            if (preg_match('/^(\s*)([a-zA-Z0-9_]+):\s*(.*)$/', $line, $matches)) {
                $indent = strlen($matches[1]);
                $key = $matches[2];
                $val = $matches[3];

                $clean_val = $this->parse_yaml_value($val);

                if ($indent === 2) {
                    $current_key = $key;
                    $sub_key = null;
                    $filter[$key] = ($val === '' || $val === '[]') ? [] : $clean_val;
                } elseif ($indent === 4 && $current_key !== null) {
                    $sub_key = $key;
                    if (!isset($filter[$current_key]) || !is_array($filter[$current_key])) {
                        $filter[$current_key] = [];
                    }
                    $filter[$current_key][$key] = ($val === '' || $val === '[]') ? [] : $clean_val;
                } elseif ($indent >= 6 && $current_key !== null && $sub_key !== null) {
                    if (!isset($filter[$current_key][$sub_key]) || !is_array($filter[$current_key][$sub_key])) {
                        $filter[$current_key][$sub_key] = [];
                    }
                    $filter[$current_key][$sub_key][$key] = $clean_val;
                }
            }
        }

        if ($filter !== null) {
            $result[] = $filter;
        }

        return $result;
    }

    /**
     * Cleans the values, converting booleans and processing quote escapes.
     */
    protected function parse_yaml_value(string $val) {
        $val = trim($val);

        if ($val === '[]') return [];
        if ($val === 'true') return true;
        if ($val === 'false') return false;
        if ($val === 'null') return null;
        if ($val === '') return '';

        if (strpos($val, '"') === 0 && substr($val, -1) === '"') {
            $decoded = json_decode($val);
            return $decoded !== null ? $decoded : trim($val, '"');
        }

        if (strpos($val, "'") === 0 && substr($val, -1) === "'") {
            $clean = trim($val, "'");
            return str_replace("''", "'", $clean);
        }

        return $val;
    }

    public function import_from_yaml(string $yamlcontent, string $conflictaction): array {
        global $DB;
        $results = ['imported' => 0, 'skipped' => 0, 'errors' => []];

        try {
            if (function_exists('yaml_parse')) {
                $parsed = @yaml_parse($yamlcontent);
            } else {
                $parsed = $this->fallback_parse($yamlcontent);
            }

            if (empty($parsed) || !is_array($parsed)) {
                throw new \Exception(get_string('course_modules_filters:invalid_file_format', 'format_vle'));
            }

            if (isset($parsed['name'])) {
                $parsed = [$parsed];
            }

            $maxsort = $DB->get_field_sql('SELECT MAX(sortorder) FROM {format_vle_filters}') ?: 0;
            $now = time();

            foreach ($parsed as $f) {
                if (empty($f['name']) || empty($f['match_pattern'])) {
                    $results['errors'][] = get_string('course_modules_filters:missing_required_fields', 'format_vle');
                    continue;
                }

                $filtername = $f['name'];
                $existing = $DB->get_record('format_vle_filters', ['name' => $filtername]);

                if ($existing) {
                    if ($conflictaction === 'skip') {
                        $results['skipped']++;
                        continue;
                    } else if ($conflictaction === 'overwrite') {
                        $existing->target_modules  = is_array($f['target_modules'] ?? '') ? json_encode($f['target_modules']) : '[]';
                        $existing->target_fields   = is_array($f['target_fields'] ?? '') ? json_encode($f['target_fields']) : '[]';
                        $existing->match_pattern   = $f['match_pattern'];
                        $existing->template        = $f['template'] ?? '';
                        $existing->display_options = is_array($f['display_options'] ?? '') ? json_encode($f['display_options']) : '[]';
                        $existing->status          = isset($f['status']) ? (int)$f['status'] : 1;
                        $existing->timemodified    = $now;

                        $DB->update_record('format_vle_filters', $existing);
                        $results['imported']++;
                        continue;
                    } else if ($conflictaction === 'rename') {
                        $counter = 1;
                        $newname = $filtername . ' (Imported)';
                        while ($DB->record_exists('format_vle_filters', ['name' => $newname])) {
                            $newname = $filtername . " (Imported $counter)";
                            $counter++;
                        }
                        $filtername = $newname;
                    }
                }

                $maxsort++;
                $record = new \stdClass();
                $record->name            = $filtername;
                $record->target_modules  = is_array($f['target_modules'] ?? '') ? json_encode($f['target_modules']) : '[]';
                $record->target_fields   = is_array($f['target_fields'] ?? '') ? json_encode($f['target_fields']) : '[]';
                $record->match_pattern   = $f['match_pattern'];
                $record->template        = $f['template'] ?? '';
                $record->display_options = is_array($f['display_options'] ?? '') ? json_encode($f['display_options']) : '[]';
                $record->status          = isset($f['status']) ? (int)$f['status'] : 1;
                $record->sortorder       = $maxsort;
                $record->timecreated     = $now;
                $record->timemodified    = $now;

                $DB->insert_record('format_vle_filters', $record);
                $results['imported']++;
            }
        } catch (\Exception $e) {
            $results['errors'][] = $e->getMessage();
        }

        return $results;
    }
}
