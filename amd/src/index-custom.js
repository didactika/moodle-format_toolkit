import $ from "jquery";
var lastSelectedSection = null;
export const init = () => {
  if ($("body.role-admin").length) {
    $(".courseindex-item-content").removeClass("d-none");
  }
  if (!$(".role-student").length) {
    $(".courseindex-item-content").removeClass("d-none");
    $(".sectionname.course-content-item").show();
    return;
  }

  // Marcar el indice activo
  resaltar_seccion_indice();

  // Activar el listener para cambiar la sección con el hashname
  // eslint-disable-next-line no-unused-vars
  $(window).on("hashchange", function (e) {
    resaltar_seccion_indice();
  });

  /**
   *
   */
  function resaltar_seccion_indice() {
    let urlSection = location.hash;
    // eslint-disable-next-line no-unused-vars
    let sectionNum = null;

    // eslint-disable-next-line no-console

    if (urlSection.length > 0) {
      sectionNum = urlSection ? urlSection.split("-")[1] : 0;
      lastSelectedSection = sectionNum;
    } else {
      if (lastSelectedSection !== null) {
        sectionNum = lastSelectedSection;
      } else {
        // eslint-disable-next-line no-console
        sectionNum = urlSection ? urlSection.split("-")[1] : 0;
      }
    }

    lastSelectedSection = sectionNum;
    let $t = $('.courseindex-section[data-number="' + sectionNum + '"]');
    $(".pageitem").removeClass("pageitem");
    $t.find(".courseindex-item").addClass("pageitem");
    let title = $("#section-" + sectionNum)
      .find("h3.sectionname")
      .text()
      .trim();
    $("#section-title").text(title);
  }

  /**
   *
   * @returns
   */
  function get_section_info() {
    let salida = [];
    $(".course-section").each(function () {
      let con_actividades = $(this).find(".activity").length;
      let section = $(this).attr("id");
      let title = $(this).find(".sectionname").text().trim();

      if (!section) {
        return;
      }
      let complecion_actividades = $(this).find(
        '[data-region="completion-info"]'
      );
      let is_pending = 0;
      complecion_actividades.each(function () {
        if (
          $(this).find('[data-action="toggle-manual-completion"]').length > 0 &&
          !$(this)
            .find('[data-action="toggle-manual-completion"]')
            .hasClass("btn-success")
        ) {
          is_pending++;
        }
        if ($(this).find(".badge.badge-pill.badge-light").length > 0) {
          is_pending++;
        }
      });

      let completadas = $(this).find(
        '[data-region="completion-info"] .fa-check'
      ).length;
      let con_complecion = $(this).find(
        '[data-region="completion-info"]'
      ).length;
      let act_pendientes = $(this).find(".badge.badge-pill.badge-light").length;
      let pendientes = is_pending - completadas;
      let no_leidos = $(this).find("[no-leidos]").length
        ? $(this).find("[no-leidos]").attr("no-leidos")
        : 0;
      let o = {
        pendiente: is_pending,
        id: section,
        title: title,
        actividades: con_actividades,
        completadas: completadas,
        con_complecion: con_complecion,
        pendientes: pendientes,
        no_leidos: no_leidos,
        act_pendientes: act_pendientes,
      };
      salida.push(o);
    });
    return salida;
  }

  let s_inf = get_section_info();
  for (let info of s_inf) {
    let num = info.id.replace("section-", "");
    if (info.pendiente) {
      $('[data-number="' + num + '"]')
        .find(".completion_index .badge")
        .text(info.pendiente);
    } else {
      $('[data-number="' + num + '"]')
        .find(".completion_index .badge")
        .addClass("d-none");
      $('[data-number="' + num + '"]')
        .find(".completion_index i")
        .removeClass("d-none");
    }
  }

  // Codigo para mostrar el indice en el módulo

  if ($(".path-mod ").length) {
    mostrar_seccion_activa_modulo();
  }

  /**
   *
   */
  function mostrar_seccion_activa_modulo() {
    // $('.courseindex-item-content').removeClass('d-none');
    $(".courseindex-item").removeClass("pageitem");

    let links = document.getElementsByClassName("courseindex-link");
    // eslint-disable-next-line no-unused-vars
    let sections = document.getElementsByClassName(
      "courseindex-sectioncontent"
    );
    window.links = links;

    /* Se revisa si el link del indice apunta a la actividad actual y se añaden 2 clases "active"
         y "pageitem" para resaltar el indice*/

    for (let i = 0; i < links.length; i++) {
      // eslint-disable-next-line no-unused-vars
      let parentNode = links[i].parentNode.parentElement;

      if (links[i].href == location.href) {
        links[i].parentNode.classList.add("pageitem");
        links[i].parentNode.parentElement.parentElement.classList.remove(
          "d-none"
        );
      }
    }
  }
  $(".path-mod .courseindex .courseindex-section-title").css(
    "background",
    "transparent!important"
  );
};
