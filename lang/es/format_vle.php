<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component Topics course format.
 *
 * @package   format_vle
 * @copyright 1999 onwards Martin Dougiamas  {@link http://moodle.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['addsections'] = 'Añadir sección';
$string['currentsection'] = 'Esta sección';
$string['editsection'] = 'Editar sección';
$string['editsectionname'] = 'Editar nombre de sección';
$string['deletesection'] = 'Eliminar sección';
$string['newsectionname'] = 'Nuevo nombre para la sección {$a}';
$string['editsectionroles'] = 'Seleccionar roles de edición';
$string['sectionname'] = 'Tema';
$string['newsection'] = 'Nueva sección';
$string['pluginname'] = 'Formato VLE';
$string['plugin_description'] = 'El curso utiliza el formato de curso VLE.';
$string['section0name'] = 'General';
$string['page-course-view-vle'] = 'Cualquier página principal del curso en formato vle';
$string['page-course-view-vle-x'] = 'Cualquier página del curso en formato vle';
$string['hidefromothers'] = 'Ocultar sección';
$string['showfromothers'] = 'Mostrar sección';
$string['privacy:metadata'] = 'El complemento de formato VLE no almacena ningún dato personal.';

$string['restricted'] = 'Restringido';
$string['visibletostudents'] = 'Visible para los estudiantes';

$string['movecm_error_permission_target'] = 'No tienes permiso para mover actividades a la sección de destino.';
$string['movecm_error_permission_source'] = 'No tienes permiso para mover actividades desde la sección de origen.';
$string['movecm_error_btn_ok'] = 'Entendido';

$string['setting:indentation'] = 'Permitir sangría en la página del curso';
$string['setting:indentation_desc'] = 'Permitir que los profesores y otros usuarios con la capacidad de administrar actividades sangren elementos en la página del curso.';

$string['settingpage:general'] = 'Configuración general';
$string['settingpage:massive_section_permissions'] = 'Permisos por secciones';
$string['settingpage:course_sections_management'] = 'Gestión de secciones por rol';

$string['massive_section_permissions:title'] = 'Permisos por sección masivos';
$string['massive_section_permissions:only_vle_courses_apply_info'] = 'Estos cambios se aplicarán exclusivamente a los cursos que utilicen el formato VLE';
$string['massive_section_permissions:action_on_permission'] = 'Acción sobre los permisos';
$string['massive_section_permissions:grant_permission'] = 'Otorgar permiso';
$string['massive_section_permissions:revoke_permission'] = 'Revocar permiso';
$string['massive_section_permissions:apply_to_all_categories'] = 'Aplicar a todas las categorías';
$string['massive_section_permissions:specific_categories'] = 'Aplicar a categorías específicas';
$string['massive_section_permissions:apply_to_all_courses'] = 'Aplicar a todos los cursos';
$string['massive_section_permissions:specific_courses'] = 'Cursos específicos';
$string['massive_section_permissions:section_names_to_apply_permissions'] = 'Nombres de las secciones a las que se aplican permisos de edición';
$string['massive_section_permissions:section_names_to_apply_permissions_help'] = 'Nombres de las secciones separados por comas (",") donde se aplican los permisos para agregar actividades';
$string['massive_section_permissions:applicable_roles'] = 'Roles aplicables';

$string['course_sections_management:title'] = 'Gestión de secciones por curso (Formato VLE)';
$string['course_sections_management:courses'] = 'Cursos';
$string['course_sections_management:selected_course_sections'] = 'Secciones del curso seleccionado';
$string['course_sections_management:add_remove_sections'] = 'Agregar / eliminar roles permitidos a editar esta sección';
$string['course_sections_management:select_course_and_section'] = 'Selecciona curso y sección primero';

$string['section_management_roles_selection:title'] = 'Roles permitidos';
$string['section_management_roles_selection:heading'] = 'Roles permitidos';
$string['section_management_roles_selection:page_heading'] = 'Roles permitidos para editar la sección: {$a}';
$string['section_management_roles_selection:roles_with_permission'] = 'Roles con permiso de editar esta sección';
$string['section_management_roles_selection:roles_without_permission'] = 'Roles con permiso de editar esta sección';
$string['section_management_roles_selection:add'] = '◄ Agregar';
$string['section_management_roles_selection:remove'] = 'Quitar ►';
$string['section_management_roles_selection:back_to_menu'] = 'Volver al menú de secciones';

$string['course_modules_filters:course_filters'] = 'Gestión de filtros del curso';
$string['course_modules_filters:enable_course_filters'] = 'Habilitar filtros de módulos del curso';
$string['course_modules_filters:enable_course_filters_desc'] = 'Permite escanear y transformar aspectos específicos de módulos en la vista de cursos basados en filtros dinámicos.';
$string['course_modules_filters:filter_disabled_warning'] = 'Atención: El motor de filtros del curso está deshabilitado en la configuración general.';
$string['course_modules_filters:filter_management_desc'] = 'Configure aquí los fragmentos a reemplazar y los parámetros que el plugin deberá detectar para transformarlos automáticamente en elementos interactivos.';
$string['course_modules_filters:addnewfilter'] = 'Añadir nuevo filtro';
$string['course_modules_filters:import_filters'] = 'Importar filtros';
$string['course_modules_filters:conflict_action'] = 'Acción en caso de conflicto';
$string['course_modules_filters:conflict_rename'] = 'Renombrar (mantener ambos)';
$string['course_modules_filters:conflict_overwrite'] = 'Sobrescribir existentes';
$string['course_modules_filters:conflict_skip'] = 'Omitir existentes';
$string['course_modules_filters:import_success'] = 'Se importaron correctamente {$a->imported} filtro(s), {$a->skipped} omitido(s).';
$string['course_modules_filters:selected_count'] = '{$a} seleccionado(s)';
$string['course_modules_filters:deletecheckbulk'] = '¿Está seguro de que desea eliminar los filtros seleccionados?';
$string['course_modules_filters:export_all'] = 'Exportar todos';
$string['course_modules_filters:filter_configuration'] = 'Configuración del filtro';
$string['course_modules_filters:filter_name'] = 'Nombre del filtro';
$string['course_modules_filters:filter_match_pattern'] = 'Patrón de coincidencia (Regex)';
$string['course_modules_filters:target_modules'] = 'Módulos objetivo';
$string['course_modules_filters:target_fields'] = 'Campos objetivo';
$string['course_modules_filters:url_options'] = 'Opciones de URL';
$string['course_modules_filters:type_replace_name'] = 'Reemplazar nombre';
$string['course_modules_filters:filter_match_pattern_help'] = 'Expresión regular que disparará el filtro. No necesitas añadir delimitadores (como / o #). Puedes usar grupos de captura clásicos () o nombrados, por ejemplo: ^https:\/\/www\.youtube\.com\/watch\?v=(?P<id_video>[a-zA-Z0-9_-]+)$';
$string['course_modules_filters:filter_match_type'] = 'Tipo de módulo a aplicar';
$string['course_modules_filters:match_type_text'] = 'Módulo tipo texto';
$string['course_modules_filters:match_type_url'] = 'Módulo tipo URL';
$string['course_modules_filters:filter_replace_type'] = 'Formato de Salida';
$string['course_modules_filters:hide_name'] = 'Ocultar nombre del módulo';
$string['course_modules_filters:hide_name_desc'] = 'Ocultar nombre de los módulos que se verán afectados por el filtro.';
$string['course_modules_filters:align'] = 'Alineación del recurso';
$string['course_modules_filters:align_center'] = 'Centro';
$string['course_modules_filters:width'] = 'Ancho máximo';
$string['course_modules_filters:width_help'] = 'Define el tamaño horizontal del elemento. Puedes usar píxeles (ej. 320px, 600px) o porcentajes (ej. 100%, 50%). Por defecto es 320px.';
$string['course_modules_filters:type_preview'] = 'Preview de miniatura embebida';
$string['course_modules_filters:type_html'] = 'Fragmento HTML / Texto';
$string['course_modules_filters:type_iframe_embed'] = 'Iframe embebido';
$string['course_modules_filters:filter_template'] = 'Plantilla de Reemplazo';
$string['course_modules_filters:filter_template_help'] = 'Código HTML resultante. Usa llaves o el símbolo de dólar para inyectar los grupos de captura de tu Expresión Regular. Puedes usar números para grupos normales ({1}, $1) o nombres para grupos nombrados ({id_video}, $id_video). Ejemplo: <iframe src="https://youtube.com/embed/{id_video}"></iframe>';
$string['course_modules_filters:ignore_display'] = 'Ignorar ajuste de visualización de Moodle (permite interactuar con incrustados como iframes)';
$string['course_modules_filters:filter_status'] = 'Estado del filtro';
$string['course_modules_filters:test_header'] = 'Probador en Tiempo Real';
$string['course_modules_filters:test_desc'] = 'Prueba tu Expresión Regular y tu Plantilla antes de guardar.';
$string['course_modules_filters:test_input'] = 'Texto / URL de prueba';
$string['course_modules_filters:test_initial'] = 'El resultado de la plantilla aparecerá aquí...';
$string['course_modules_filters:test_waiting'] = 'Esperando datos de prueba... Escribe el Patrón Regex y una URL/Texto de prueba.';
$string['course_modules_filters:test_success'] = '¡Coincidencia exitosa! Resultado HTML:';
$string['course_modules_filters:test_nomatch'] = 'El texto de prueba no coincide con tu Patrón Regex.';
$string['course_modules_filters:test_error'] = 'Error de sintaxis en la Expresión Regular:';
$string['course_modules_filters:test_warn'] = 'Filtro VLE: No se encontraron todos los elementos del probador.';
$string['course_modules_filters:editfilter'] = 'Editar filtro';
$string['course_modules_filters:invalidregex'] = 'La expresión regular no es válida. Por favor, revisa los paréntesis y la sintaxis Regex.';
$string['course_modules_filters:filtersaved'] = 'El filtro se ha guardado correctamente.';
$string['course_modules_filters:filteradded'] = 'Nuevo filtro añadido con éxito.';
$string['course_modules_filters:filterdeleted'] = 'El filtro se ha eliminado con éxito.';
$string['course_modules_filters:nofilters'] = 'Todavía no hay ningún filtro configurado. Pulsa en "Añadir nuevo filtro" para empezar.';
$string['course_modules_filters:no_file_uploaded'] = 'No se ha subido ningún archivo.';
$string['course_modules_filters:invalid_yaml_file'] = 'El archivo subido no contiene datos válidos en formato YAML o JSON.';
$string['course_modules_filters:item_missing_required_fields'] = 'Al elemento #{$a} le faltan campos obligatorios (nombre, match_pattern o plantilla).';

$string['vle:bulkedit'] = 'Habilitar acciones masivas en el formato del curso vle';
$string['vle:edit_selected_sections'] = 'Permitir añadir o editar actividades en las secciones indicadas.';
$string['vle:allow_group_name_view'] = 'Permitir ver la vista de nombres agrupados en la página del curso.';
$string['vle:allow_section_navigation_view'] = 'Permitir ver la vista de navegación de secciones en la página del curso.';
$string['vle:allow_standard_view'] = 'Permitir ver la vista estándar en la página del curso.';


$string['subplugins_overview'] = 'Vista general de subplugins';
$string['subplugins_overview_desc'] = 'Gestione el estado de activación de cada subplugin del Formato VLE. Desmarcar la casilla desactivará completamente las funciones del subplugin en todos los cursos.';
$string['subplugin_name'] = 'Subplugin';
$string['subplugin_component'] = 'Componente';
$string['subplugin_version'] = 'Versión';
$string['subplugin_description'] = 'Descripción';
$string['subplugin_settings'] = 'Ajustes';
$string['subplugin_status'] = 'Estado';
$string['subplugin_enable'] = 'Habilitar';
$string['subplugin_enabled'] = 'Habilitado';
$string['subplugin_disabled'] = 'Deshabilitado';
$string['feature:coursefilters'] = 'Filtros de curso';
$string['feature:coursefilters_desc'] = 'Transforma contenidos y enlaces de módulos de forma dinámica mediante reglas de expresiones regulares y plantillas HTML.';
$string['feature:sectionroles'] = 'Roles por sección';
$string['feature:sectionroles_desc'] = 'Permite restringir los permisos de edición de secciones específicas a roles y usuarios designados.';
$string['sectionroles:disabled_warning'] = 'El subplugin de roles por sección está actualmente deshabilitado. Las restricciones de sección no se aplicarán en los cursos hasta que vuelva a habilitarse.';
$string['changes_saved_success'] = 'Cambios actualizados';

if (!class_exists('\format_vle\feature_lang_manager')) {
    require_once(__DIR__ . '/../../classes/feature_lang_manager.php');
}

\format_vle\feature_lang_manager::load_feature_strings(basename(__DIR__), $string);
