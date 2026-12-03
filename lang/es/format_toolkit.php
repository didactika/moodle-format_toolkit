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
 * @package   format_toolkit
 * @copyright 1999 onwards Martin Dougiamas  {@link http://moodle.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addsections'] = 'Añadir sección';
$string['changes_saved_success'] = 'Cambios actualizados';
$string['courseoption:defaultlayout'] = 'Vista predeterminada del curso';
$string['courseoption:defaultlayout_help'] = 'Seleccione la vista de diseño predeterminada del curso cuando no se aplique ninguna vista específica por rol.';
$string['courseoption:rolelayout'] = 'Vista para el rol: {$a}';
$string['courseoption:rolelayout_help'] = 'Opcionalmente sobrescribe la vista del curso para los usuarios con este rol. La prioridad entre roles (configurada en los ajustes del plugin) decide qué vista prevalece si un usuario tiene varios roles.';
$string['currentsection'] = 'Esta sección';
$string['deletesection'] = 'Eliminar sección';
$string['editsection'] = 'Editar sección';
$string['editsectionname'] = 'Editar nombre de sección';
$string['feature_disabled'] = 'La funcionalidad "{$a}" está actualmente deshabilitada.';
$string['feature_not_installed'] = 'La funcionalidad "{$a}" no está instalada actualmente en el sistema.';
$string['feature_pending_upgrade'] = 'La funcionalidad "{$a}" tiene una instalación o actualización pendiente y debe actualizarse antes de usarse.';
$string['feature_version_blocked'] = 'La funcionalidad "{$a->name}" está bloqueada por un problema de versión: {$a->error}';
$string['goto_subplugins_management'] = 'Ir a la gestión de subplugins';
$string['hidefromothers'] = 'Ocultar sección';
$string['movecm_error_btn_ok'] = 'Entendido';
$string['movecm_error_permission_source'] = 'No tienes permiso para mover actividades desde la sección de origen.';
$string['movecm_error_permission_target'] = 'No tienes permiso para mover actividades a la sección de destino.';
$string['newsection'] = 'Nueva sección';
$string['newsectionname'] = 'Nuevo nombre para la sección {$a}';
$string['page-course-view-toolkit'] = 'Cualquier página principal del curso en formato toolkit';
$string['page-course-view-toolkit-x'] = 'Cualquier página del curso en formato toolkit';
$string['plugin_description'] = 'El curso utiliza el formato de curso Toolkit.';
$string['pluginname'] = 'Formato Toolkit';
$string['privacy:metadata'] = 'El complemento de formato Toolkit no almacena ningún dato personal.';
$string['restricted'] = 'Restringido';
$string['role_views_no_roles'] = 'No se encontraron roles asignables a nivel de curso.';
$string['role_views_order_actions'] = 'Orden';
$string['role_views_reset_btn'] = 'Restablecer valores predeterminados';
$string['role_views_reset_success'] = 'Configuración de vistas por rol restablecida.';
$string['role_views_role'] = 'Rol';
$string['role_views_settings'] = 'Vistas por rol y prioridad';
$string['role_views_settings_desc'] = 'Configure qué roles aparecen en los desplegables de selección de vista en los ajustes del curso y defina su orden de prioridad de arriba a abajo cuando un usuario tenga múltiples roles en el mismo curso.';
$string['role_views_visible'] = 'Mostrar en ajustes del curso';
$string['section0name'] = 'General';
$string['sectionname'] = 'Tema';
$string['setting:indentation'] = 'Permitir sangría en la página del curso';
$string['setting:indentation_desc'] = 'Permitir que los profesores y otros usuarios con la capacidad de administrar actividades sangren elementos en la página del curso.';
$string['settingpage:general'] = 'Configuración general';
$string['showfromothers'] = 'Mostrar sección';
$string['subplugin_component'] = 'Componente';
$string['subplugin_description'] = 'Descripción';
$string['subplugin_disabled'] = 'Deshabilitado';
$string['subplugin_enable'] = 'Habilitar';
$string['subplugin_enabled'] = 'Habilitado';
$string['subplugin_error_component_mismatch'] = 'El componente no coincide: se esperaba "{$a->expected}" y se encontró "{$a->found}".';
$string['subplugin_error_downgrade'] = 'No se puede bajar de la versión instalada {$a->installed} a la versión en disco {$a->disk}.';
$string['subplugin_error_missing_dependency'] = 'Dependencia faltante o desactualizada: "{$a->dependency}" (requiere {$a->required}).';
$string['subplugin_error_missing_version'] = 'Falta el archivo version.php o la versión declarada no es válida.';
$string['subplugin_error_requires_moodle'] = 'Requiere la versión de Moodle {$a->required} (actual: {$a->current}).';
$string['subplugin_name'] = 'Subplugin';
$string['subplugin_settings'] = 'Ajustes';
$string['subplugin_status'] = 'Estado';
$string['subplugin_status_downgrade'] = 'Downgrade bloqueado';
$string['subplugin_status_incompatible'] = 'Incompatible';
$string['subplugin_status_new'] = 'Pendiente de instalar';
$string['subplugin_status_upgrade'] = 'Actualización pendiente';
$string['subplugin_type'] = 'Tipo';
$string['subplugin_version'] = 'Versión';
$string['subplugin_version_downgrade_detail'] = 'Instalada: {$a->installed} > En disco: {$a->disk}';
$string['subplugins_apply_upgrades'] = 'Actualizar base de datos de subplugins ahora';
$string['subplugins_blocked_notice'] = 'Uno o más subplugins presentan conflictos de versión (downgrade o requisitos no cumplidos) y se ha bloqueado su ejecución.';
$string['subplugins_none_installed'] = 'No hay ningún subplugin instalado actualmente.';
$string['subplugins_overview'] = 'Vista general de subplugins';
$string['subplugins_overview_desc'] = 'Gestione el estado de activación de cada subplugin del Formato Toolkit. Desmarcar la casilla desactivará completamente las funciones del subplugin en todos los cursos.';
$string['subplugins_pending_changes_notice'] = 'Hay subplugins pendientes de instalar o actualizar. Permanecerán inactivos hasta que actualices su base de datos.';
$string['subplugins_upgrades_applied'] = 'Subplugins actualizados correctamente ({$a} procesado(s)).';
$string['subplugintype_all_disabled'] = 'Los subplugins de tipo "{$a}" están actualmente deshabilitados.';
$string['subplugintype_layout'] = 'Diseño y vista';
$string['subplugintype_layout_extension'] = 'Diseño (Extensión)';
$string['subplugintype_layout_plural'] = 'Diseños';
$string['subplugintype_layout_view'] = 'Diseño (Vista)';
$string['subplugintype_not_installed'] = 'No hay ningún subplugin de tipo "{$a}" instalado en el sistema.';
$string['subplugintype_tool'] = 'Herramientas';
$string['subplugintype_tool_plural'] = 'Herramientas';
$string['toolkit:bulkedit'] = 'Habilitar acciones masivas en el formato del curso toolkit';
$string['toolkit:edit_selected_sections'] = 'Permitir añadir o editar actividades en las secciones indicadas.';
$string['toolkit:selectlayout'] = 'Seleccionar y configurar las vistas de diseño del curso';
$string['view_inherit_default'] = 'Usar vista predeterminada del curso';
$string['view_standard'] = 'Vista estándar';
$string['visibletostudents'] = 'Visible para los estudiantes';
