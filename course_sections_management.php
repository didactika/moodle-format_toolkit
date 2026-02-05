<?php
require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
global $DB, $PAGE, $OUTPUT;
admin_externalpage_setup('format_vle_course_sections_management');

echo $OUTPUT->header();
echo $OUTPUT->heading('Gestión de secciones por curso (Formato VLE)');

echo html_writer::start_div('d-flex gap-4');

echo html_writer::start_div('w-50');

echo html_writer::tag('h4', 'Cursos VLE');

$sql = "
    SELECT c.id, c.fullname, COUNT(cs.id) AS numsections
      FROM {course} c
 LEFT JOIN {course_sections} cs ON cs.course = c.id
     WHERE c.format = :format
  GROUP BY c.id, c.fullname
  ORDER BY c.fullname
";

$courses = $DB->get_records_sql($sql, ['format' => 'vle']);

$courseoptions = '';
foreach ($courses as $course) {
    $courseoptions .= html_writer::tag(
        'option',
        $course->fullname . ' (' . $course->numsections . ')',
        ['value' => $course->id]
    );
}


echo html_writer::tag(
    'select',
    $courseoptions,
    [
        'id' => 'course-list',
        'size' => 10,
        'class' => 'form-control',
        'style' => 'height: 300px;'
    ]
);

echo html_writer::end_div();

echo html_writer::start_div('w-50');

echo html_writer::tag('h4', 'Secciones del curso seleccionado');

echo html_writer::tag(
    'select',
    '',
    [
        'id' => 'section-list',
        'size' => 10,
        'class' => 'form-control',
        'style' => 'height: 300px;'
    ]
);


echo html_writer::start_div('mt-3');

echo html_writer::tag('button', 'Agregar / eliminar roles permitidos a editar esta sección', [
    'class' => 'btn btn-primary mt-3',
    'onclick' => 'var c=document.getElementById("course-list").value;
              var s=document.getElementById("section-list").value;
              if(!c||!s){alert("Selecciona curso y sección primero");return;}
              window.location="' . $CFG->wwwroot . '/course/format/vle/section_management_roles_selection.php?courseid="+c+"&sectionid="+s;'
]);


echo html_writer::end_div();

echo html_writer::end_div();

echo html_writer::end_div();


$PAGE->requires->js_init_code(<<<JS
document.getElementById('course-list').addEventListener('change', function() {
    const courseid = this.value;
    const sectionlist = document.getElementById('section-list');

    sectionlist.innerHTML = '';

    if (!courseid) {
        return;
    }

    fetch(M.cfg.wwwroot + '/course/format/vle/ajax_get_sections.php?courseid=' + courseid)
        .then(response => response.json())
        .then(sections => {
            Object.values(sections).forEach(section => {
                const option = document.createElement('option');
                option.value = section.id;
let label = section.name;

if (section.editors > 0) {
    label += ' (' + section.editors + ')';
}

option.text = label;

if (section.hidden) {
    option.text += ' 🔒';
    option.style.color = '#999';
    option.style.fontStyle = 'italic';
}


                sectionlist.appendChild(option);
            });
        });
    
});
JS
);

echo $OUTPUT->footer();
