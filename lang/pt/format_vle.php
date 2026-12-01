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

$string['addsections'] = 'Adicionar seção';
$string['currentsection'] = 'Esta seção';
$string['editsection'] = 'Editar seção';
$string['editsectionname'] = 'Editar nome da seção';
$string['deletesection'] = 'Excluir seção';
$string['newsectionname'] = 'Novo nome para a seção {$a}';
$string['sectionname'] = 'Tópico';
$string['newsection'] = 'Nova seção';
$string['pluginname'] = 'Formato VLE';
$string['plugin_description'] = 'O curso usa o formato de curso VLE.';
$string['section0name'] = 'Geral';
$string['page-course-view-vle'] = 'Qualquer página principal do curso no formato VLE';
$string['page-course-view-vle-x'] = 'Qualquer página do curso no formato VLE';
$string['hidefromothers'] = 'Ocultar seção';
$string['showfromothers'] = 'Mostrar seção';
$string['privacy:metadata'] = 'O plugin do formato VLE não armazena dados pessoais.';

$string['restricted'] = 'Restrito';
$string['visibletostudents'] = 'Visível para estudantes';

$string['movecm_error_permission_target'] = 'Você não tem permissão para mover atividades para a seção de destino.';
$string['movecm_error_permission_source'] = 'Você não tem permissão para mover atividades da seção de origem.';
$string['movecm_error_btn_ok'] = 'Entendido';

$string['setting:indentation'] = 'Permitir indentação na página do curso';
$string['setting:indentation_desc'] = 'Permitir que professores e outros usuários com a capacidade de gerir atividades façam recuos em itens na página do curso.';

$string['settingpage:general'] = 'Configurações gerais';

$string['vle:bulkedit'] = 'Habilitar ações em massa no formato de curso vle';
$string['vle:edit_selected_sections'] = 'Permite adicionar ou editar atividades nas seções indicadas.';
$string['vle:allow_group_name_view'] = 'Permite visualizar a visualização agrupada por nome na página do curso.';
$string['vle:allow_section_navigation_view'] = 'Permite visualizar a navegação entre seções na página do curso.';
$string['vle:allow_standard_view'] = 'Permite visualizar a visualização padrão na página do curso.';







$string['subplugins_overview'] = 'Visão geral dos subplugins';
$string['subplugins_overview_desc'] = 'Gerencie o status de ativação de cada subplugin do formato VLE. Desmarcar a caixa desativará completamente os recursos do subplugin.';
$string['subplugin_type'] = 'Tipo';
$string['subplugintype_tool'] = 'Ferramentas';
$string['subplugintype_layout'] = 'Layout';
$string['subplugin_name'] = 'Subplugin';
$string['subplugin_component'] = 'Componente';
$string['subplugin_version'] = 'Versão';
$string['subplugin_description'] = 'Descrição';
$string['subplugin_settings'] = 'Configurações';
$string['subplugin_status'] = 'Status';
$string['subplugin_enable'] = 'Habilitar';
$string['subplugin_enabled'] = 'Habilitado';
$string['subplugin_disabled'] = 'Desabilitado';
$string['feature:coursefilters'] = 'Filtros de curso';
$string['feature:coursefilters_desc'] = 'Transforma conteúdos e URLs de módulos dinamicamente usando regras de expressões regulares e modelos HTML.';
$string['feature:sectionroles'] = 'Papéis por seção';
$string['feature:sectionroles_desc'] = 'Permite restringir as permissões de edição de seções específicas a papéis e usuários designados.';
$string['settingpage:massive_section_permissions'] = 'Permissões por seção';
$string['settingpage:course_sections_management'] = 'Gerenciamento de seção por função';
$string['subplugintype_not_installed'] = 'Nenhum subplugin do tipo "{$a}" está instalado atualmente no sistema.';
$string['subplugintype_all_disabled'] = 'Todos os subplugins do tipo "{$a}" estão desativados atualmente.';
$string['feature_not_installed'] = 'O recurso "{$a}" não está instalado atualmente no sistema.';
$string['feature_disabled'] = 'O recurso "{$a}" está desativado atualmente.';
$string['goto_subplugins_management'] = 'Ir para o gerenciamento de subplugins';
$string['changes_saved_success'] = 'Alterações atualizadas';

if (!class_exists('\format_vle\features\lang_manager')) {
    require_once(__DIR__ . '/../../classes/features/lang_manager.php');
}

\format_vle\features\lang_manager::load_feature_strings(basename(__DIR__), $string);
