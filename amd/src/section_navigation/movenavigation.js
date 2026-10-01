import $ from 'jquery';

/**
 * Detaches the section navigation element from its original location
 * and appends it into the header actions container.
 */
const moveSectionNav = () => {
    const $nav = $('.section-navigation.navigationtitle');
    if (!$nav.length) {
        return;
    }
    $nav.detach();

    const $target = $('#page-header .sectionname');
    if ($target.length) {
        $target.append($nav);

        $nav.attr('style', 'display: flex !important;');

        $('.header-container').addClass('w-100');
    }
};

/**
 * Module entry point. Called by Moodle when initializing the AMD module.
 */
export const init = () => {
    moveSectionNav();
};
