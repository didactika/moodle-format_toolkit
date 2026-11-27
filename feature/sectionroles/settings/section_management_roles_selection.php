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

require_once(__DIR__ . '/../../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/format/vle/lib.php');

use vlefeature_sectionroles\sectionroles_manager;

global $DB, $PAGE, $OUTPUT;

$courseid  = required_param('courseid', PARAM_INT);
$sectionid = required_param('sectionid', PARAM_INT);

admin_externalpage_setup('vlefeature_sectionroles_management');

$PAGE->set_url(new moodle_url('/course/format/vle/feature/sectionroles/settings/section_management_roles_selection.php', [
    'courseid' => $courseid,
    'sectionid' => $sectionid
]));
$PAGE->set_pagelayout('course');
$PAGE->set_title(get_string('section_management_roles_selection:title', 'format_vle'));
$PAGE->set_heading(get_string('section_management_roles_selection:title', 'format_vle'));

$course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
$section = $DB->get_record('course_sections', ['id' => $sectionid, 'course' => $courseid], '*', MUST_EXIST);
$sectionname = !empty($section->name) ? format_string($section->name) : get_string('section') . ' ' . $section->section;

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('section_management_roles_selection:page_heading', 'format_vle', $sectionname));

$coursecontext = \context_course::instance(SITEID);
$roleoptions = get_assignable_roles($coursecontext);

$table = sectionroles_manager::get_table_name();
$assignedrolesrecords = $DB->get_records($table, ['sectionid' => $sectionid]);
$assignedroleids = array_map(function($r) { return $r->roleid; }, $assignedrolesrecords);

$assigned = [];
$notassigned = [];

foreach ($roleoptions as $roleid => $rolename) {
    $roleobj = (object)[
        'id' => $roleid,
        'name' => $rolename
    ];
    if (in_array($roleid, $assignedroleids)) {
        $assigned[] = $roleobj;
    } else {
        $notassigned[] = $roleobj;
    }
}
?>

    <form id="rolesform">
        <table class="generaltable generalbox groupmanagementtable boxaligncenter">
            <tr>
                <td>
                    <p><label><?php echo get_string('section_management_roles_selection:roles_with_permission', 'format_vle'); ?></label></p>
                    <select id="assigned-roles" size="10" class="form-control" style="height:300px;" multiple>
                        <?php foreach ($assigned as $r): ?>
                            <option value="<?php echo $r->id; ?>"><?php echo $r->name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td class="text-center align-middle" style="width: 150px;">
                    <p>
                        <button type="button" id="add-role" class="btn btn-secondary btn-block">
                            <?php echo get_string('section_management_roles_selection:add', 'format_vle'); ?>
                        </button>
                    </p>
                    <p>
                        <button type="button" id="remove-role" class="btn btn-secondary btn-block">
                            <?php echo get_string('section_management_roles_selection:remove', 'format_vle'); ?>
                        </button>
                    </p>
                </td>
                <td>
                    <p><label><?php echo get_string('section_management_roles_selection:roles_without_permission', 'format_vle'); ?></label></p>
                    <select id="available-roles" size="10" class="form-control" style="height:300px;" multiple>
                        <?php foreach ($notassigned as $r): ?>
                            <option value="<?php echo $r->id; ?>"><?php echo $r->name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </table>
    </form>

    <div class="mt-4">
        <a href="<?php echo (new moodle_url('/course/format/vle/feature/sectionroles/settings/course_sections_management.php'))->out(); ?>" class="btn btn-secondary">
            <?php echo get_string('section_management_roles_selection:back_to_menu', 'format_vle'); ?>
        </a>
    </div>

<?php
\vlefeature_sectionroles\feature::register_amd();

$PAGE->requires->js_call_amd('format_vle/settings/section_management_roles_selection', 'init', [$sectionid]);

echo $OUTPUT->footer();
