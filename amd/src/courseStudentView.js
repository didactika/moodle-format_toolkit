import $ from 'jquery';

let $seccion_activa = null;

export const CourseStudentView = () => {

    var firstCharge = true;

    addStickyMenu();
    customizeUserMenu('all', ['user/files.php']);

    let is_student = $('body').hasClass('role-student');
    // eslint-disable-next-line max-len
    $(".role-student").find("#theme_boost-drawers-blocks.drawer.drawer-right").find('.drawerheader').addClass(["d-flex", "justify-space-between"]);

    if (is_student) {
        customizeUserMenu('student');
        customizePreferencesPage('student');
        customizeForumSettingsPage('student');

        $("#page-course-view-vle").find(".course-section-header").find(".icons-collapse-expand").hide();
        $('.sectionname.course-content-item').hide();

        if (currentPathHasCriteria('profile')) {
            const nodeCategories = [...document.querySelectorAll('.node_category')];
            nodeCategories.forEach(nodeCategory => {
                if (!nodeCategory.innerHTML.includes('course=')) {
                    return;
                }

                nodeCategory.remove();
            });
        }

        // eslint-disable-next-line no-unused-vars
        var $lastSelectedSection = null;
        /**
         *Es distinto a la otra seleccion ya que este busca por id osea un texto
         */
        // eslint-disable-next-line no-inner-declarations
        function mostrar_seccion() {
            let url_section = location.hash;
            // eslint-disable-next-line max-len
            if (url_section.length !== 0) {
                // eslint-disable-next-line max-len
                 $seccion_activa = url_section ? $(url_section) : $('#section-0'); // Debería ser la primera visible, por defecto es la 0 pero pudiera estar oculta. Riesgo muy bajo, la sección 0 no se puede ocultar pero sí condicionar su visibilidad, cosa que por configuración nunca haremos.
            } else {
                if ($lastSelectedSection) {
                    $seccion_activa = $lastSelectedSection;
                } else {
                    $seccion_activa = url_section ? $(url_section) : $('#section-0');
                }
            }
            $lastSelectedSection = $seccion_activa;
            $('.section.course-section.main').hide();
            $seccion_activa.show();
            modificar_boton('siguiente', "1", true, 'Siguiente'); // Por defecto el botón siguiente apunta a la sección 1

            if (firstCharge) {
                firstCharge = false;
                // eslint-disable-next-line max-len
                let $seccion_activa = url_section ? $(url_section) : $('#section-0'); // Debería ser la primera visible, por defecto es la 0 pero pudiera estar oculta. Riesgo muy bajo, la sección 0 no se puede ocultar pero sí condicionar su visibilidad, cosa que por configuración nunca haremos.
                $('.section.course-section.main').hide();
                $seccion_activa.show();
                modificar_boton('siguiente', "1", true, 'Siguiente'); // Por defecto el botón siguiente apunta a la sección 1
            } else if (url_section.length > 0) {
                // eslint-disable-next-line max-len
                let $seccion_activa = url_section ? $(url_section) : $('#section-0'); // Debería ser la primera visible, por defecto es la 0 pero pudiera estar oculta. Riesgo muy bajo, la sección 0 no se puede ocultar pero sí condicionar su visibilidad, cosa que por configuración nunca haremos.
                $('.section.course-section.main').hide();
                $seccion_activa.show();
                modificar_boton('siguiente', "1", true, 'Siguiente'); // Por defecto el botón siguiente apunta a la sección 1
            }
        }
        /**
         * Genera la navegación entre secciones
         */
        const generar_navegacion = () => {
            let sections_ids = [...$('.course-section')].map(o => $(o).attr('data-sectionid'));
            let section_requested = null;
            if (location.hash) {
                section_requested = location.hash.split('-')[1] || 0;
            } else {
                section_requested = $seccion_activa.attr("data-sectionid");
            }

            let pos_actual_by_index = sections_ids.indexOf(section_requested);
            // Request a secction not allowed
            if (pos_actual_by_index == -1) {
                pos_actual_by_index = 0;
            }

            let prev_index = pos_actual_by_index - 1;// Da -1
            let next_index = pos_actual_by_index + 1;
            let prev_section_id = sections_ids[prev_index];// En caso de -1  da undefined
            let next_section_id = sections_ids[next_index];

            if (pos_actual_by_index === 0) {
                modificar_boton('anterior', pos_actual_by_index, false);
            } else {
                let t_anterior = $('#section-' + prev_section_id);
                let anterior_title = t_anterior.find('h3.sectionname').text().trim();
                modificar_boton('anterior', prev_section_id, true, anterior_title);
            }
            if (next_index < sections_ids.length) {
                let t_siguiente = $('#section-' + next_section_id);
                let siguiente_title = t_siguiente.find('h3.sectionname').text().trim();
                modificar_boton('siguiente', next_section_id, true, siguiente_title);
            } else {
                modificar_boton('siguiente', pos_actual_by_index, false, '');
            }

            // Quick solution to the problem of not changing the course title
            if (window.location.href.includes('section')) {
                const url_section = location.hash;
                const sectionNumber = url_section ? url_section.split('-')[1] : 0;

                const textTitle = $('#section-' + sectionNumber).find('h3.sectionname').text().trim();
                const greenTitle = document.querySelector('.green-section-title');
                greenTitle.textContent = textTitle;

                if (sectionNumber === null) {
                    let $t = $('.courseindex-section[data-number="' + sectionNumber + '"]');
                    $('.pageitem').removeClass('pageitem');
                    $t.find('.courseindex-item').addClass('pageitem');
                } else {
                    let $t = $('.courseindex-section[data-number="' + sectionNumber + '"]');
                    $('.pageitem').removeClass('pageitem');
                    $t.find('.courseindex-item').addClass('pageitem');
                }
            }
        };

        // Mostrar todos los contenidos
        $('.course-content ul.vle li.section .content').addClass('show');
        // Mostrar la sección activa
        mostrar_seccion();
        // Generar la navegación
        generar_navegacion();
        // Activar el listener para cambiar la sección con el hashname
        // eslint-disable-next-line no-unused-vars
        $(window).on('hashchange', function(e) {
            mostrar_seccion();
            generar_navegacion();
        });
        /**
         *
         * @param {string} tipo    | 'anterior' o 'siguiente'
         * @param {string} seccion | id de la sección actual
         * @param {boolean} show   | booleano para mostrar o no el botón
         * @param {string} texto   | texto a mostrar en el title del botón
         */
        // eslint-disable-next-line no-inner-declarations
        function modificar_boton(tipo, seccion, show, texto) {
            let $btn = $("a[aria-label='" + tipo + "']");
            let href_base = null;
            if (location.hash) {
                href_base = location.href.replace(location.hash, '');
            } else {
                if (location.href.slice(-1) === "#") {
                    href_base = location.href.substring(0, location.href.length - 1);
                } else {
                    href_base = location.href.replace(location.hash, '');
                }
            }
            if (show) {
                $btn.attr('title', texto).attr('href', href_base + '#section-' + seccion);
                $btn.removeClass('disabled');
            } else {
                $btn.addClass('disabled');
            }
        }
        /**
         *
         */
        // eslint-disable-next-line no-inner-declarations,no-unused-vars
        function cambiar_inconos() {
            let anchor_automatic = $('.automatic-completion-conditions');
            window.anchor_automatic = anchor_automatic;
            // eslint-disable-next-line no-unused-vars
            let anchor_manual = $('button[data-action="toggle-manual-completion"]');
            let icon = `<i class="fa fa-exclamation-circle pull-right" aria-hidden="true" style="color:var(--primary)" ></i>`;
            for (let i = 0; i < anchor_automatic.length; i++) {
                let anchor = $(anchor_automatic[i]);
                if (!anchor.hasClass('btn-success') || !anchor_automatic[i].children[0].classList.contains("alert-success")) {
                    anchor.append(icon);
                }
            }
            let success = document.getElementsByClassName('alert-success');
            for (let i = 0; i < success.length; i++) {
                if (success[i].nextElementSibling.classList.contains("fa-exclamation-circle")) {
                    success[i].nextElementSibling.remove();
                }
            }
        }
        changeWorkshopView();
    }
    // Revisamos el tipo de vista ya que cada mod tiene elementos iternos distintos el uno al otro

    var bodyview = $(".role-student");
    if (bodyview.attr("id") == "page-mod-chat-view") {
        // ChangeChatModView();
    } else if (bodyview.attr("id") == "page-mod-glossary-view") {
        changeGlossaryView();
    }
    addDescriptionWithDates();
    // Revisamos que el usuario sea administrador

    if ($('body').hasClass('role-admin')) {
        let titles = document.getElementsByTagName('h3');
        for (let i = 0; i < titles.length; i++) {
            let title = titles[i];
            title.classList.remove('hidden');
        }

    }
};

const addStickyMenu = () => {
    var title = $(".role-student").find("#page-header");
    title.addClass(["sticky-top"]);
    var titleCourseView = $("#page-course-view-vle").find("#page-header");
    titleCourseView.addClass(["sticky-top"]);
    var titleModView = $(".path-mod").find("#page-header");
    titleModView.addClass(["sticky-top"]);

};

// eslint-disable-next-line no-unused-vars
const changeChatModView = () => {
    var modChatView = $("#page-mod-chat-view");
    // eslint-disable-next-line no-unused-vars
    var navigationButtons = $(modChatView).find(".tertiary-navigation").children().first();
    navigationButtons.removeClass('row');
    navigationButtons.addClass('navigations-header-buttons');
    $(".completion-info").append(navigationButtons);
};

const changeGlossaryView = () => {
    var entry = $(".tertiary-navigation").find(".navitem")[0];
    $(".completion-info").append(entry);

    var search = $(".tertiary-navigation").find(".navitem").last()[0];
    var extraActions = $(".tertiary-navigation").find(".navitem")[0];

    var urlselect = $("div.urlselect")[0];

    var bottomHeader = document.createElement("div");
    bottomHeader.classList.add("bottomHeader");
    bottomHeader.append(search);
    $(bottomHeader).children().first().prepend(urlselect);
    bottomHeader.append(extraActions);
    $(".tertiary-navigation").find(".row").remove();

    $(".tertiary-navigation").append(bottomHeader);

};

const changeWorkshopView = () => {
    if ($("body").attr("id") === 'page-mod-workshop-view') {
        var submision = $("#page-content").find("div.singlebutton");
        var completionInfo = $(".completion-info");
        var secondheader = document.createElement("div");
        secondheader.classList.add("secondHeader");
        $(secondheader).append(submision);
        $(secondheader).append(completionInfo);
        $(".activity-information").append(secondheader);
    }
};

const addDescriptionWithDates = () => {
    if ($("body").attr("id") != 'page-course-view-vle') {
        var activityDates = $(".activity-dates");
        var activityDescription = $(".activity-description");
        var containerSecondHead = document.createElement("div");
        // eslint-disable-next-line no-console
        if (activityDates.length > 0) {
            $(containerSecondHead).append(activityDates);
            $(containerSecondHead).append(activityDescription);
        }
        containerSecondHead.classList.add('containerSecondHead');
        $(".activity-information").append(containerSecondHead);
    }
};

export const customizePreferencesPage = (role = 'student', urlSegments = []) => {
    if (currentPathHasCriteria('preferences')) {
        const preferencesGroupsUrl = document.querySelectorAll('.preferences-groups__anchor-url');
        const urlsToRemove = ['change_password', 'editor.php', 'contentbank.php', 'notificationpreferences.php'];
        const itemsToRemove = urlSegments.length && role === 'all' ? urlSegments : urlsToRemove;

        preferencesGroupsUrl.forEach(preferenceOption => {
            itemsToRemove.forEach(itemToRemove => {
                // eslint-disable-next-line babel/no-unused-expressions
                preferenceOption.href.includes(itemToRemove) &&
                preferenceOption.closest('.preferences-groups__anchor-container').remove();
            });
        });
    }
};

export const customizeForumSettingsPage = (role = 'student', urlSegments = []) => {
    if (currentPathHasCriteria('user/forum.php?id')) {
        const segmentsToRemove = ['id_useexperimentalui_label', 'id_trackforums_label'];
        const itemsToRemove = urlSegments.length && role === 'all' ? urlSegments : segmentsToRemove;

        const forumSettingLabelElements = document.querySelectorAll('.option-label__label');

        forumSettingLabelElements.forEach(forumLabel => {
            itemsToRemove.forEach(itemToRemove => {
                // eslint-disable-next-line babel/no-unused-expressions
                forumLabel.id.includes(itemToRemove) &&
                forumLabel.closest('.option-label__container').remove();
            });
        });
    }
};

export const changeProfileReportUrls = (url = '') => {
    if (!isStudent() || !currentPathHasCriteria('profile')) {
        return;
    }

    const nodeCategories = document.querySelectorAll('.node_category');
    nodeCategories.forEach(nodeCategory => {
        const reportsLinks = nodeCategory.querySelectorAll('a');

        reportsLinks.forEach(link => {
            if (link.href.includes('grade/report/overview')) {
                link.href = url;
                link.setAttribute('target', '_blank');
            }
        });
    });
};

export const customizeUserMenu = (role = 'student', urlSegments = []) => {
    const userActionMenuItems = document.querySelectorAll('#user-action-menu-items__anchor');
    const urlsToRemove = ['reportbuilder/index.php'];
    const itemsToRemove = urlSegments.length && role === 'all' ? urlSegments : urlsToRemove;

    userActionMenuItems.forEach(item => {
        itemsToRemove.forEach(itemToRemove => {
            // eslint-disable-next-line babel/no-unused-expressions
            item.href.includes(itemToRemove) && item?.remove();
        });
    });
};

const isStudent = () => document.querySelector('body').classList.contains('role-student');

const currentPathHasCriteria = (criteria) => window.location.href.includes(criteria);