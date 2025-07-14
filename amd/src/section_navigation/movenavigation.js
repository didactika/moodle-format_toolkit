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

    const $target = $('#page-header .header-actions-container');
    if ($target.length) {
        $target.append($nav);
    }
};

/**
 * Module entry point. Called by Moodle when initializing the AMD module.
 */
export const init = () => {
    // Execute the move immediately
    moveSectionNav();
};
