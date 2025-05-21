import {exception as displayException} from 'core/notification';
import Templates from 'core/templates';

export const init = (courseInfo) => {
    const header = document.querySelector('#page-header');

    if (!header) {
        return;
    }

    const sectionNavigation = document.querySelector('.section-navigation');
    let sectionNavigationHtml = '';

    if (sectionNavigation) {
        const clonedNav = sectionNavigation.cloneNode(true);

        clonedNav.style.setProperty('display', 'flex', 'important');

        sectionNavigationHtml = clonedNav.outerHTML;

        sectionNavigation.remove();
    }

    const context = {
        ...courseInfo,
        sectionNavigation: sectionNavigationHtml,
    };

    Templates.renderForPromise('format_vle/custom_header/main', context)
        .then(({html, js}) => {
            Templates.replaceNodeContents(header, html, js);
            header.style.display = 'block';
        })
        .catch((error) => {
            displayException(error);
        });
};
