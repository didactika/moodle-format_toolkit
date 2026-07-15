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
$string['editsectionroles'] = 'Selecione as funções de edição';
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
$string['settingpage:massive_section_permissions'] = 'Permissões por seção';
$string['settingpage:course_sections_management'] = 'Gerenciamento de seção por função';

$string['massive_section_permissions:title'] = 'Permissões da Seção em Massa';
$string['massive_section_permissions:only_vle_courses_apply_info'] = 'Essas alterações serão aplicadas exclusivamente aos cursos que utilizam o formato AVA';
$string['massive_section_permissions:action_on_permission'] = 'Ação sobre Permissões';
$string['massive_section_permissions:grant_permission'] = 'Conceder Permissão';
$string['massive_section_permissions:revoke_permission'] = 'Revogar Permissão';
$string['massive_section_permissions:apply_to_all_categories'] = 'Applica a tutte le categorie';
$string['massive_section_permissions:specific_categories'] = 'Applica a categorie specifiche';
$string['massive_section_permissions:apply_to_all_courses'] = 'Aplicar a Todos os Cursos';
$string['massive_section_permissions:specific_courses'] = 'Cursos Específicos';
$string['massive_section_permissions:section_names_to_apply_permissions'] = 'Nomes das seções às quais se aplicam as permissões de edição';
$string['massive_section_permissions:section_names_to_apply_permissions_help'] = 'Nomes das seções separados por vírgula onde se aplicam as permissões para adicionar atividades';
$string['massive_section_permissions:applicable_roles'] = 'Funções aplicáveis';

$string['course_sections_management:title'] = 'Gerenciamento de Seções do Curso (Formato VLE)';
$string['course_sections_management:courses'] = 'Cursos';
$string['course_sections_management:selected_course_sections'] = 'Seções do Curso Selecionado';
$string['course_sections_management:add_remove_sections'] = 'Adicionar/Remover Permissões para Editar Esta Seção';
$string['course_sections_management:select_course_and_section'] = 'Selecionar Curso e Seção Primeiro';

$string['section_management_roles_selection:title'] = 'Permissões';
$string['section_management_roles_selection:heading'] = 'Permissões';
$string['section_management_roles_selection:page_heading'] = 'Funções permitidas para editar a seção: {$a}';
$string['section_management_roles_selection:roles_with_permission'] = 'Funções com permissão para editar esta seção';
$string['section_management_roles_selection:roles_without_permission'] = 'Funções com permissão para editar esta seção';
$string['section_management_roles_selection:add'] = '◄ Adicionar';
$string['section_management_roles_selection:remove'] = 'Remover ►';
$string['section_management_roles_selection:back_to_menu'] = 'Voltar ao menu de seções';

$string['vle:bulkedit'] = 'Habilitar ações em massa no formato de curso vle';
$string['vle:edit_selected_sections'] = 'Permite adicionar ou editar atividades nas seções indicadas.';
$string['vle:allow_group_name_view'] = 'Permite visualizar a visualização agrupada por nome na página do curso.';
$string['vle:allow_section_navigation_view'] = 'Permite visualizar a navegação entre seções na página do curso.';
$string['vle:allow_standard_view'] = 'Permite visualizar a visualização padrão na página do curso.';





$string['course_modules_filters:content_rules'] = 'Gerenciamento de Regras de Conteúdo';
$string['course_modules_filters:enable_content_rules'] = 'Habilitar Substituição de Conteúdo';
$string['course_modules_filters:enable_content_rules_desc'] = 'Permite analisar e transformar aspectos específicos dos módulos na visualização do curso com base em regras dinâmicas.';
$string['course_modules_filters:rules_disabled_warning'] = 'Aviso: O mecanismo de substituição de conteúdo do formato está desabilitado nas configurações gerais.';
$string['course_modules_filters:rules_management_desc'] = 'Configure os trechos a serem substituídos e os parâmetros que o plugin deve detectar para transformá-los automaticamente em elementos interativos.';
$string['course_modules_filters:addnewrule'] = 'Adicionar nova regra';
$string['course_modules_filters:rule_geometry'] = 'Configuração de Substituição';
$string['course_modules_filters:rule_name'] = 'Nome da Regra';
$string['course_modules_filters:rule_match_pattern'] = 'Padrão de correspondência (Regex)';
$string['course_modules_filters:rule_match_pattern_help'] = 'Expressão regular que acionará o filtro. Não é necessário adicionar delimitadores (como / ou #). Você pode usar grupos de captura padrão ou nomeados — por exemplo: ^https:\/\/www\.youtube\.com\/watch\?v=(?P<id_video>[a-zA-Z0-9_-]+)$';
$string['course_modules_filters:rule_match_type'] = 'Tipo de correspondência';
$string['course_modules_filters:edit_rule'] = 'Editar regra de substituição';
$string['course_modules_filters:match_type_text'] = 'Correspondência de texto';
$string['course_modules_filters:match_type_url'] = 'Correspondência de URL';
$string['course_modules_filters:rule_replace_type'] = 'Formato de Saída';
$string['course_modules_filters:hide_name'] = "Ocultar nome do módulo";
$string['course_modules_filters:hide_name_desc'] = "Ocultar o nome dos módulos onde o recurso configurado será exibido";
$string['course_modules_filters:align'] = 'Alinhamento do recurso';
$string['course_modules_filters:align_center'] = 'Centro';
$string['course_modules_filters:width'] = 'Largura máxima';
$string['course_modules_filters:width_help'] = 'Define a dimensão horizontal do elemento. Você pode usar pixels (ex.: 320px, 600px) ou porcentagens (ex.: 100%, 50%). O padrão é 320px.';
$string['course_modules_filters:type_preview'] = 'Pré-visualização de miniatura incorporada';
$string['course_modules_filters:type_html'] = 'Trecho HTML / Texto';
$string['course_modules_filters:type_iframe_embed'] = 'Incorporação via iframe';
$string['course_modules_filters:rule_template'] = 'Modelo de Substituição';
$string['course_modules_filters:rule_template_help'] = 'Código HTML resultante. Use chaves ou o símbolo de cifrão para inserir os grupos de captura da sua expressão regular. Você pode usar números para grupos padrão ({1}, $1) ou nomes para grupos nomeados ({id_video}, $id_video). Exemplo: <iframe src="https://youtube.com/embed/{id_video}"></iframe>';
$string['course_modules_filters:rule_status'] = 'Status da regra';
$string['course_modules_filters:test_header'] = 'Testador em tempo real';
$string['course_modules_filters:test_desc'] = 'Teste sua expressão regular e o modelo antes de salvar.';
$string['course_modules_filters:test_input'] = 'Texto/URL de teste';
$string['course_modules_filters:test_initial'] = 'O resultado do modelo aparecerá aqui...';
$string['course_modules_filters:test_waiting'] = 'Aguardando dados de teste... Insira o padrão Regex e uma URL ou texto de teste.';
$string['course_modules_filters:test_success'] = 'Correspondência bem-sucedida! Resultado HTML:';
$string['course_modules_filters:test_nomatch'] = 'O texto de teste não corresponde ao seu padrão Regex.';
$string['course_modules_filters:test_error'] = 'Erro de sintaxe na expressão regular:';
$string['course_modules_filters:test_warn'] = 'Filtro VLE: Nem todos os elementos do testador foram encontrados.';
$string['course_modules_filters:editrule'] = 'Editar regra de conteúdo';
$string['course_modules_filters:invalidregex'] = 'A expressão regular é inválida. Verifique os parênteses e a sintaxe Regex.';
$string['course_modules_filters:rulesaved'] = 'A regra de substituição foi salva com sucesso.';
$string['course_modules_filters:ruleadded'] = 'Nova regra de substituição adicionada com sucesso.';
$string['course_modules_filters:active'] = 'Ativa';
$string['course_modules_filters:inactive'] = 'Inativa';
$string['course_modules_filters:ruledeleted'] = 'A regra foi excluída com sucesso.';
$string['course_modules_filters:norules'] = 'Nenhuma regra de substituição foi configurada ainda. Clique em "Adicionar nova regra" para começar.';
