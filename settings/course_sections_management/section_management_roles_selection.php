<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir.'/adminlib.php');

global $DB, $PAGE, $OUTPUT;

$courseid  = required_param('courseid', PARAM_INT);
$sectionid = required_param('sectionid', PARAM_INT);

require_login($courseid);
$context = context_course::instance($courseid);
$PAGE->set_context($context);

$PAGE->set_url(new moodle_url('/course/format/vle/settings/course_sections_management/section_management_roles_selection.php', [
    'courseid' => $courseid,
    'sectionid' => $sectionid
]));
$PAGE->set_pagelayout('course');
$PAGE->set_title(get_string('section_management_roles_selection:title', 'format_vle'));
$PAGE->set_heading(get_string('section_management_roles_selection:title', 'format_vle'));

$course = $DB->get_record('course', ['id'=>$courseid], '*', MUST_EXIST);
$section = $DB->get_record('course_sections', ['id'=>$sectionid, 'course'=>$courseid], '*', MUST_EXIST);
$sectionname = !empty($section->name) ? format_string($section->name) : get_string('section').' '.$section->section;

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('section_management_roles_selection:page_heading', 'format_vle', $sectionname));

$allroles = get_all_roles();
$roleoptions = [];
$systemcontext = context_system::instance();

foreach ($allroles as $role) {
    $cap = $DB->get_record('role_capabilities', [
        'roleid' => $role->id,
        'capability' => 'moodle/course:manageactivities',
        'permission' => CAP_ALLOW
    ]);
    if ($cap) {
        $roleoptions[$role->id] = role_get_name($role, $systemcontext);
    }
}

$assignedrolesrecords = $DB->get_records('format_vle_section_roles', ['sectionid'=>$sectionid]);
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

                <td>
                    <p class="arrow_button mt-4">
                        <button type="button" class="btn btn-primary mb-2" id="add-role"><?php echo get_string('section_management_roles_selection:add', 'format_vle'); ?></button>
                        <br />
                        <button type="button" class="btn btn-secondary" id="remove-role"><?php echo get_string('section_management_roles_selection:remove', 'format_vle'); ?></button>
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


<?php

$PAGE->requires->js_call_amd(
    'format_vle/settings/section_management_roles_selection',
    'init',
    [$sectionid]
);

$backurl = new moodle_url('/course/format/vle/settings/course_sections_management/course_sections_management.php');

echo html_writer::tag(
    'p',
    html_writer::tag('a', get_string('section_management_roles_selection:back_to_menu', 'format_vle'), [
        'href' => $backurl,
        'class' => 'btn btn-secondary',
        'name' => 'cancel'
    ])
);

echo $OUTPUT->footer();
