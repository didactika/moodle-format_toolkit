/**
 * Course & section selector with search.
 *
 * @module format_vle/settings/course_section_selector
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
        methodname: 'format_vle_get_courses',
        args: {query},
    }])[0]
        .then(renderCourseSelector)
        .catch(displayException);
};

const renderCourseSelector = (courses) => {
    return Templates.renderForPromise(
        'format_vle/settings/course_sections_management/course_selector',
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
        methodname: 'format_vle_get_course_sections',
        args: {courseid},
    }])[0]
        .then(renderSections)
        .catch(displayException);
};

const renderSections = (sections) => {
    return Templates.renderForPromise(
        'format_vle/settings/course_sections_management/section_selector',
        {sections}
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
    const btn = document.querySelector(SELECTORS.manageRolesBtn);

    if (!btn) {
        return;
    }

    btn.addEventListener('click', () => {
        const courseid = document.querySelector(SELECTORS.courseSelect)?.value;
        const sectionid = document.querySelector(SELECTORS.sectionSelect)?.value;

        if (!courseid || !sectionid) {
            getString('course_sections_management:select_course_and_section', 'format_vle')
                .then((text) => {
                    alert(text);
                });
            return;
        }

        window.location = `${btn.dataset.url}?courseid=${courseid}&sectionid=${sectionid}`;
    });
};

export default {init};
