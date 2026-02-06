/**
 * It handles the dynamic loading of sections according to the selected course.
 *
 * @module format_vle/settings/course_section_selector
 */

import Ajax from 'core/ajax';
import {getString} from 'core/str';

/**
 * Initializes the course/section selector.
 */
export const init = () => {
    const courseSelect = document.getElementById('course-list');
    const sectionSelect = document.getElementById('section-list');
    const manageRolesBtn = document.getElementById('manage-roles');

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
            methodname: 'format_vle_get_course_sections',
            args: { courseid: courseid },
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


    if (manageRolesBtn) {
        manageRolesBtn.addEventListener('click', () => {
            const courseid = courseSelect.value;
            const sectionid = sectionSelect.value;

            if (!courseid || !sectionid) {
                alert(getString('course_sections_management:select_course_and_section', 'format_vle'));
                return;
            }

            const baseUrl = manageRolesBtn.dataset.url;
            window.location = `${baseUrl}?courseid=${courseid}&sectionid=${sectionid}`;
        });
    }
};

export default { init };
