<?php
require_once(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once(__DIR__ . '/../../classes/form/section_permissions_form.php');
use format_vle\external\section_role as section_role_ws;

admin_externalpage_setup('format_vle_massive_section_permissions');

global $DB, $PAGE, $OUTPUT;

$sql = "
    SELECT DISTINCT cc.id, cc.name
      FROM {course_categories} cc
      JOIN {course} c ON c.category = cc.id
     WHERE c.format = :format
       AND c.id <> :siteid
  ORDER BY cc.name ASC
";
$records = $DB->get_records_sql($sql, [
    'format' => 'vle',
    'siteid' => SITEID
]);
$allcategories = [];
foreach ($records as $record) {
    $allcategories[$record->id] = $record->name;
}
unset($allcategories[SITEID]);


$allcourses = $DB->get_records_menu('course', ['format' => 'vle'], 'fullname ASC', 'id, fullname');
unset($allcourses[SITEID]);

$selected = [];

$mform = new \format_vle\form\section_permissions_form(
    null,
    [
        'allcourses' => $allcourses,
        'allcategories' => $allcategories
    ]
);

if ($data = $mform->get_data()) {

    if (!empty($data->all_categories)) {

        // Todas las categorías con cursos vle
        $categoryids = $DB->get_fieldset_sql("
        SELECT DISTINCT cc.id
          FROM {course_categories} cc
          JOIN {course} c ON c.category = cc.id
         WHERE c.format = :format
           AND c.id <> :siteid
    ", [
            'format' => 'vle',
            'siteid' => SITEID
        ]);

    } else {
        $categoryids = !empty($data->selected_categories)
            ? $data->selected_categories
            : [];
    }


    if (!empty($data->all_courses)) {

        if (!empty($categoryids)) {

            list($catsql, $catparams) = $DB->get_in_or_equal($categoryids, SQL_PARAMS_NAMED);

            $courseids = $DB->get_fieldset_sql("
            SELECT id
              FROM {course}
             WHERE format = :format
               AND id <> :siteid
               AND category $catsql
        ", array_merge([
                'format' => 'vle',
                'siteid' => SITEID
            ], $catparams));

        } else {
            $courseids = [];
        }

    } else {

        $courseids = !empty($data->selected_courses)
            ? $data->selected_courses
            : [];

        if (!empty($categoryids) && !empty($courseids)) {

            list($catsql, $catparams) = $DB->get_in_or_equal($categoryids, SQL_PARAMS_NAMED);
            list($coursesql, $courseparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED);

            $courseids = $DB->get_fieldset_sql("
            SELECT id
              FROM {course}
             WHERE id $coursesql
               AND category $catsql
               AND format = :format
        ", array_merge($catparams, $courseparams, [
                'format' => 'vle'
            ]));
        }
    }


    $sectionnames = array_filter(array_map(
        'trim',
        explode(',', $data->section_names_to_apply_permissions)
    ));

    if (!empty($courseids) && !empty($sectionnames)) {

        list($courseinsql, $courseparams) = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED);
        list($nameinsql, $nameparams) = $DB->get_in_or_equal($sectionnames, SQL_PARAMS_NAMED);

        $sql = "
            SELECT cs.id
              FROM {course_sections} cs
             WHERE cs.course $courseinsql
               AND cs.name $nameinsql
        ";

        $sectionids = $DB->get_fieldset_sql(
            $sql,
            array_merge($courseparams, $nameparams)
        );
    } else {
        $sectionids = [];
    }

    $roleids = !empty($data->roleids)
        ? array_map('intval', $data->roleids)
        : [];

    $action = ((int)$data->permission_action === 1) ? 'add' : 'remove';

    if (!empty($sectionids) && !empty($roleids)) {
        section_role_ws::update($sectionids, $roleids, $action);
    }

    redirect($PAGE->url, get_string('changessaved'));
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('massive_section_permissions:title', 'format_vle'));
$mform->display();
echo $OUTPUT->footer();