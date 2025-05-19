import {exception as displayException} from 'core/notification';
import Templates from 'core/templates';

export const init = (courseInfo) => {
    const header = document.querySelector('#page-header');

    if (!header) {
        return;
    }

    const breadcrumbElement = document.querySelector('.breadcrumb');
    const breadcrumbHtml = breadcrumbElement ? breadcrumbElement.outerHTML : '';

    const context = {
        ...courseInfo,
        breadcrumb: breadcrumbHtml,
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
