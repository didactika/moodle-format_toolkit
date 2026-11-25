/**
 * Course & section selector with search.
 *
 * @module vlefeature_sectionroles/course_sections_management
 */

import Ajax from 'core/ajax';
import {getString} from 'core/str';
import Templates from 'core/templates';
import {exception as displayException} from 'core/notification';

const SELECTORS = {
    courseSelectorWrapper: '#course-selector',
    courseSelect: '#course-list',
    sectionSelectorWrapper: '#section-selector',
    sectionSelect: '#section-list',
    courseSearch: '#course-search',
    manageRolesBtn: '#manage-roles',
};

export const init = () => {
    courseSearch();
    courseChange();
    manageRolesButton();
};

const courseSearch = () => {
    const searchInput = document.querySelector(SELECTORS.courseSearch);

    if (!searchInput) {
        return;
    }

    let debounce;

    searchInput.addEventListener('input', (e) => {
        clearTimeout(debounce);

        debounce = setTimeout(() => {
            loadCourses(e.target.value.trim());
        }, 300);
    });
};

const loadCourses = (query) => {
    Ajax.call([{
        methodname: 'vlefeature_sectionroles_get_courses',
        args: {query},
    }])[0]
        .then(renderCourseSelector)
        .catch(() => {
            // Fallback to legacy function name if needed
            return Ajax.call([{
                methodname: 'format_vle_get_courses',
                args: {query},
            }])[0].then(renderCourseSelector);
        })
        .catch(displayException);
};

const renderCourseSelector = (courses) => {
    return Templates.renderForPromise(
        'vlefeature_sectionroles/course_sections_management/course_selector',
        {courses}
    )
        .then(({html, js}) => {
            Templates.replaceNodeContents(
                SELECTORS.courseSelectorWrapper,
                html,
                js
            );

            courseChange();
        });
};

const courseChange = () => {
    const courseSelect = document.querySelector(SELECTORS.courseSelect);
    const sectionSelect = document.querySelector(SELECTORS.sectionSelect);

    if (!courseSelect || !sectionSelect) {
        return;
    }

    courseSelect.addEventListener('change', () => {
        const courseid = Number(courseSelect.value);
        sectionSelect.innerHTML = '';

        if (!courseid) {
            return;
        }

        loadSections(courseid);
    });
};

const loadSections = (courseid) => {
    Ajax.call([{
        methodname: 'vlefeature_sectionroles_get_course_sections',
        args: {courseid},
    }])[0]
        .then(renderSections)
        .catch(() => {
            return Ajax.call([{
                methodname: 'format_vle_get_course_sections',
                args: {courseid},
            }])[0].then(renderSections);
        })
        .catch(displayException);
};

const renderSections = (sections) => {
    return Templates.renderForPromise(
        'vlefeature_sectionroles/course_sections_management/section_selector',
        {
            sections: sections.map((s) => ({
                id: s.id,
                name: s.name,
                editors: s.assignededitors,
                hidden: !s.visible,
            })),
        }
    )
        .then(({html, js}) => {
            Templates.replaceNodeContents(
                SELECTORS.sectionSelectorWrapper,
                html,
                js
            );
        });
};

const manageRolesButton = () => {
    const button = document.querySelector(SELECTORS.manageRolesBtn);

    if (!button) {
        return;
    }

    button.addEventListener('click', () => {
        const courseSelect = document.querySelector(SELECTORS.courseSelect);
        const sectionSelect = document.querySelector(SELECTORS.sectionSelect);

        if (!courseSelect || !sectionSelect) {
            return;
        }

        const courseid = courseSelect.value;
        const sectionid = sectionSelect.value;

        if (!courseid || !sectionid) {
            getString(
                'course_sections_management:select_course_and_section',
                'format_vle'
            ).then((msg) => alert(msg));
            return;
        }

        const baseUrl = button.dataset.url;
        const url = new URL(baseUrl, window.location.origin);

        url.searchParams.set('courseid', courseid);
        url.searchParams.set('sectionid', sectionid);

        window.location.href = url.toString();
    });
};

export default {
    init,
};
