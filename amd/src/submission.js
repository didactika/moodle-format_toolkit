import $ from 'jquery';

export const scroolledPageCourseView = () => {
    var body = $("body.role-student").attr('id');
    var forbidenPages = ['page-my-index'];
    if (!forbidenPages.includes(body)) {
        $("#page").scroll(function() {
            if ($(this).scrollTop() > 0) {
                $("#page-header").addClass(["scrolled"]);
            } else {
                $("#page-header").removeClass(["scrolled"]);
            }
        });
    }
};

export const moveSubmissionButton = () => {
    // eslint-disable-next-line no-console
    var button = $("#page-mod-assign-view.role-student").find("div.singlebutton");
    if (button.length > 0) {
        $("#page-mod-assign-view.role-student").find("div.singlebutton").parent().parent().parent().remove();
        var buttonsSecction = document.createElement("div");
        $(buttonsSecction).addClass(["group-bottom-activity-buttons"]);
        $(buttonsSecction).append(button);
        $("#page-mod-assign-view.role-student").find("div.completion-info").append(buttonsSecction.outerHTML);
        $("#page-mod-assign-view.role-student").find("div.completion-info").addClass(["d-flex", "justify-content-between"]);
        // eslint-disable-next-line max-len
        $("#page-mod-assign-view.role-student").find("div.automatic-completion-conditions").addClass(["d-flex", "align-items-center"]);
        var elementfixedbottom = document.createElement("div");
        $(elementfixedbottom).addClass(['d-flex', "justify-content-center", "p-2", "card", "bottomSubmission"]);
        var seccionBottom = $("#page-mod-assign-view.role-student").find("div.completion-info").clone(true);
        $(elementfixedbottom).append(seccionBottom);
        // eslint-disable-next-line max-len
        Object.assign(elementfixedbottom.style, {
            "width": "98.5%",
            "background-color": "#FFFFFF",
            "position": "sticky",
            "bottom": "-80px",
            "margin": "auto",
            "visibility": "hidden",
            "z-index": "1000"
        });
        $("#page-mod-assign-view.role-student").find("div#page").append(elementfixedbottom);
        $("#page").scroll(function() {
            if ($(this).scrollTop() > 120) {
                $(elementfixedbottom).addClass('showBottom');
                $(elementfixedbottom).removeClass('hiddeBottom');
            } else {
                $(elementfixedbottom).addClass('hiddeBottom');
                $(elementfixedbottom).removeClass('showBottom');
            }
        });
    }
};

export const existDescription = () => {
    var descriptionContainer = $("#collapseDescription");
    var noOverflow = $(descriptionContainer).find(".no-overflow");
    var descriptionaccordion = $(".activity-description");
    if (noOverflow.length === 0) {
        $(descriptionaccordion).empty();
    }
};

export const moveDescription = () => {
    $("#collapseDescription").on('hide.bs.collapse', function() {
        $(".icon-activity-description").empty();
        var icon = '<i class="fa fa-chevron-down" aria-hidden="true"></i>';
        $(".icon-activity-description").append(icon);
    });
    $("#collapseDescription").on('show.bs.collapse', function() {
        $(".icon-activity-description").empty();
        var icon = '<i class="fa fa-chevron-up" aria-hidden="true"></i>';
        $(".icon-activity-description").append(icon);
    });
};