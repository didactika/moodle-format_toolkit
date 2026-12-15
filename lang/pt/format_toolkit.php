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

$string['addsections'] = 'Adicionar seção';
$string['changes_saved_success'] = 'Alterações atualizadas';
$string['cohort_rules_add_btn'] = 'Adicionar regra';
$string['cohort_rules_added_success'] = 'Regra de coorte adicionada.';
$string['cohort_rules_all_roles'] = 'Todos os papéis';
$string['cohort_rules_category'] = 'Escopo da categoria';
$string['cohort_rules_cohort'] = 'Coorte';
$string['cohort_rules_deleted_success'] = 'Regra de coorte removida.';
$string['cohort_rules_desc'] = 'Atribua visualizações de curso dinamicamente aos membros de uma coorte. As regras são avaliadas de cima para baixo e prevalecem sobre os padrões do site, salvo exceção no curso.';
$string['cohort_rules_duplicate'] = 'Já existe uma regra para esta combinação de coorte, papel e categoria.';
$string['cohort_rules_editing'] = 'Editando regra de coorte';
$string['cohort_rules_entire_site'] = 'Todo o site (todas as categorias)';
$string['cohort_rules_heading'] = 'Regras por coorte';
$string['cohort_rules_invalid'] = 'Não foi possível adicionar a regra. Selecione uma coorte e visualização válidas.';
$string['cohort_rules_missing_cohort'] = 'Coorte não encontrada (#{$a})';
$string['cohort_rules_no_cohorts'] = 'Ainda não existem coortes no sistema.';
$string['cohort_rules_none'] = 'Nenhuma regra de coorte configurada.';
$string['cohort_rules_role'] = 'Filtro de papel';
$string['cohort_rules_updated_success'] = 'Regra de coorte atualizada.';
$string['cohort_rules_view'] = 'Visualização';
$string['courseoption:defaultlayout'] = 'Visualização padrão do curso';
$string['courseoption:defaultlayout_help'] = 'Substitui opcionalmente a visualização deste curso. Deixar como herdar aplica automaticamente regras de coorte e padrões do site.';
$string['courseoption:rolelayout'] = 'Visualização para o papel: {$a}';
$string['courseoption:rolelayout_help'] = 'Opcionalmente substitui a visualização do curso para usuários com este papel. A ordem de prioridade dos papéis (configurada nas definições do plugin) determina qual visualização vence se um usuário tiver vários papéis.';
$string['currentsection'] = 'Esta seção';
$string['deletesection'] = 'Excluir seção';
$string['editsection'] = 'Editar seção';
$string['editsectionname'] = 'Editar nome da seção';
$string['feature_disabled'] = 'O recurso "{$a}" está desativado atualmente.';
$string['feature_not_installed'] = 'O recurso "{$a}" não está instalado atualmente no sistema.';
$string['feature_pending_upgrade'] = 'O recurso "{$a}" possui uma instalação ou atualização pendente e precisa ser atualizado antes do uso.';
$string['feature_version_blocked'] = 'O recurso "{$a->name}" está bloqueado devido a um problema de versão: {$a->error}';
$string['goto_subplugins_management'] = 'Ir para o gerenciamento de subplugins';
$string['hidefromothers'] = 'Ocultar seção';
$string['movecm_error_btn_ok'] = 'Entendido';
$string['movecm_error_permission_source'] = 'Você não tem permissão para mover atividades da seção de origem.';
$string['movecm_error_permission_target'] = 'Você não tem permissão para mover atividades para a seção de destino.';
$string['newsection'] = 'Nova seção';
$string['newsectionname'] = 'Novo nome para a seção {$a}';
$string['page-course-view-toolkit'] = 'Qualquer página principal do curso no formato Toolkit';
$string['page-course-view-toolkit-x'] = 'Qualquer página do curso no formato Toolkit';
$string['plugin_description'] = 'O curso usa o formato de curso Toolkit.';
$string['pluginname'] = 'Formato Toolkit';
$string['privacy:metadata'] = 'O plugin do formato Toolkit não armazena dados pessoais.';
$string['restricted'] = 'Restrito';
$string['role_views_default_view'] = 'Visualização padrão (Site)';
$string['role_views_drag_handle'] = 'Arrastar para reordenar {$a}';
$string['role_views_inherit_site_default'] = 'Herdar padrão do site';
$string['role_views_no_roles'] = 'Nenhum papel atribuível no contexto do curso foi encontrado.';
$string['role_views_order_actions'] = 'Ordem';
$string['role_views_reset_btn'] = 'Redefinir padrões';
$string['role_views_reset_success'] = 'Configurações de visualização por papel redefinidas.';
$string['role_views_role'] = 'Papel';
$string['role_views_settings'] = 'Visualizações por papel e prioridade';
$string['role_views_settings_desc'] = 'Defina visualizações padrão no site por papel, controle quais papéis são configuráveis por curso e defina a prioridade de cima para baixo.';
$string['role_views_site_default'] = 'Visualização padrão do site';
$string['role_views_site_default_desc'] = 'Usada em todos os cursos Toolkit quando não se aplica nenhuma exceção do curso, regra de coorte ou padrão global por papel.';
$string['role_views_visible'] = 'Configurável por curso';
$string['section0name'] = 'Geral';
$string['sectionname'] = 'Tópico';
$string['setting:indentation'] = 'Permitir indentação na página do curso';
$string['setting:indentation_desc'] = 'Permitir que professores e outros usuários com a capacidade de gerir atividades façam recuos em itens na página do curso.';
$string['settingpage:general'] = 'Configurações gerais';
$string['showfromothers'] = 'Mostrar seção';
$string['subplugin_component'] = 'Componente';
$string['subplugin_description'] = 'Descrição';
$string['subplugin_disabled'] = 'Desabilitado';
$string['subplugin_enable'] = 'Habilitar';
$string['subplugin_enabled'] = 'Habilitado';
$string['subplugin_error_component_mismatch'] = 'Incompatibilidade de componente: esperado "{$a->expected}", encontrado "{$a->found}".';
$string['subplugin_error_downgrade'] = 'Não é possível fazer downgrade da versão instalada {$a->installed} para {$a->disk}.';
$string['subplugin_error_missing_dependency'] = 'Dependência ausente ou desatualizada: "{$a->dependency}" (requer {$a->required}).';
$string['subplugin_error_missing_version'] = 'Definição version.php ausente ou inválida.';
$string['subplugin_error_requires_moodle'] = 'Requer a versão do Moodle {$a->required} (atual: {$a->current}).';
$string['subplugin_name'] = 'Subplugin';
$string['subplugin_settings'] = 'Configurações';
$string['subplugin_status'] = 'Status';
$string['subplugin_status_downgrade'] = 'Downgrade bloqueado';
$string['subplugin_status_incompatible'] = 'Incompatível';
$string['subplugin_status_new'] = 'A instalar';
$string['subplugin_status_upgrade'] = 'Atualização pendente';
$string['subplugin_type'] = 'Tipo';
$string['subplugin_version'] = 'Versão';
$string['subplugin_version_downgrade_detail'] = 'Instalada: {$a->installed} > Disco: {$a->disk}';
$string['subplugins_apply_upgrades'] = 'Atualizar banco de dados de subplugins agora';
$string['subplugins_blocked_notice'] = 'Um ou mais subplugins apresentam conflitos de versão (downgrade ou requisitos não atendidos) e tiveram sua execução bloqueada.';
$string['subplugins_none_installed'] = 'Nenhum subplugin está instalado atualmente.';
$string['subplugins_overview'] = 'Visão geral dos subplugins';
$string['subplugins_overview_desc'] = 'Gerencie o status de ativação de cada subplugin do formato Toolkit. Desmarcar a caixa desativará completamente os recursos do subplugin.';
$string['subplugins_pending_changes_notice'] = 'Existem subplugins pendentes de instalação ou atualização. Eles permanecerão inativos até que o banco de dados seja atualizado.';
$string['subplugins_upgrades_applied'] = 'Subplugins atualizados com sucesso ({$a} processado(s)).';
$string['subplugintype_all_disabled'] = 'Todos os subplugins do tipo "{$a}" estão desativados atualmente.';
$string['subplugintype_layout'] = 'Layout';
$string['subplugintype_layout_extension'] = 'Layout (Extensão)';
$string['subplugintype_layout_plural'] = 'Layouts';
$string['subplugintype_layout_view'] = 'Layout (Visualização)';
$string['subplugintype_not_installed'] = 'Nenhum subplugin do tipo "{$a}" está instalado atualmente no sistema.';
$string['subplugintype_tool'] = 'Ferramentas';
$string['subplugintype_tool_plural'] = 'Ferramentas';
$string['toolkit:bulkedit'] = 'Habilitar ações em massa no formato de curso toolkit';
$string['toolkit:edit_selected_sections'] = 'Permite adicionar ou editar atividades nas seções indicadas.';
$string['toolkit:selectlayout'] = 'Selecionar e configurar visualizações de layout do curso';
$string['view_inherit_default'] = 'Usar visualização padrão do curso';
$string['view_inherit_role_site'] = 'Herdar (padrão do site por papel: {$a})';
$string['view_inherit_site'] = 'Herdar (regras de coorte/site — base: {$a})';
$string['view_standard'] = 'Visualização padrão';
$string['visibletostudents'] = 'Visível para estudantes';
