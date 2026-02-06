/**
 * Maneja la carga dinámica de secciones según el curso seleccionado.
 *
 * @module format_vle/course_section_selector
 */

import Ajax from 'core/ajax';

/**
 * Inicializa el selector de curso/secciones.
 */
export const init = () => {
    const courseSelect = document.getElementById('course-list');
    const sectionSelect = document.getElementById('section-list');

    if (!courseSelect || !sectionSelect) {
        return;
    }

    courseSelect.addEventListener('change', () => {
        const courseid = parseInt(courseSelect.value, 10);

        sectionSelect.innerHTML = '';

        if (!courseid) {
            return;
        }

        Ajax.call([{
            methodname: 'format_vle_get_sections',
            args: { courseid },
        }])[0]
            .then(sections => {
                sections.forEach(section => {
                    const option = document.createElement('option');
                    option.value = section.id;

                    let label = section.name;

                    if (section.editors > 0) {
                        label += ` (${section.editors})`;
                    }

                    if (section.hidden) {
                        label += ' 🔒';
                        option.style.color = '#999';
                        option.style.fontStyle = 'italic';
                    }

                    option.textContent = label;
                    sectionSelect.appendChild(option);
                });
            });
    });
};

export default { init };
