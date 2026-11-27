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






$string['course_modules_filters:course_filters'] = 'Gestão de filtros do curso';
$string['course_modules_filters:enable_course_filters'] = 'Ativar filtros de módulos do curso';
$string['course_modules_filters:enable_course_filters_desc'] = 'Permite analisar e transformar aspetos específicos dos módulos na visualização do curso com base em filtros dinâmicos.';
$string['course_modules_filters:filter_disabled_warning'] = 'Atenção: O motor de filtros do curso está desativado nas configurações gerais.';
$string['course_modules_filters:filter_management_desc'] = 'Configure aqui os fragmentos a substituir e os parâmetros que o suplemento deve detetar para transformá-los automaticamente em elementos interativos.';
$string['course_modules_filters:addnewfilter'] = 'Adicionar novo filtro';
$string['course_modules_filters:import_filters'] = 'Importar filtros';
$string['course_modules_filters:conflict_action'] = 'Ação em caso de conflito';
$string['course_modules_filters:conflict_rename'] = 'Renomear (manter ambos)';
$string['course_modules_filters:conflict_overwrite'] = 'Substituir existentes';
$string['course_modules_filters:conflict_skip'] = 'Ignorar existentes';
$string['course_modules_filters:import_success'] = '{$a->imported} filtro(s) importado(s) com sucesso, {$a->skipped} ignorado(s).';
$string['course_modules_filters:selected_count'] = '{$a} selecionado(s)';
$string['course_modules_filters:deletecheckbulk'] = 'Tem certeza de que deseja excluir os filtros selecionados?';
$string['course_modules_filters:export_all'] = 'Exportar tudo';
$string['course_modules_filters:filter_configuration'] = 'Configuração do filtro';
$string['course_modules_filters:filter_name'] = 'Nome do filtro';
$string['course_modules_filters:filter_match_pattern'] = 'Padrão de correspondência (Regex)';
$string['course_modules_filters:target_modules'] = 'Módulos alvo';
$string['course_modules_filters:target_fields'] = 'Campos alvo';
$string['course_modules_filters:url_options'] = 'Opções de URL';
$string['course_modules_filters:type_replace_name'] = 'Substituir nome';
$string['course_modules_filters:filter_match_pattern_help'] = 'Expressão regular que acionará o filtro. Não é necessário adicionar delimitadores (como / ou #). Pode usar grupos de captura clássicos () ou grupos nomeados, por exemplo: ^https:\/\/www\.youtube\.com\/watch\?v=(?P<id_video>[a-zA-Z0-9_-]+)$';
$string['course_modules_filters:filter_match_type'] = 'Tipo de módulo a aplicar';
$string['course_modules_filters:match_type_text'] = 'Módulo tipo texto';
$string['course_modules_filters:match_type_url'] = 'Módulo tipo URL';
$string['course_modules_filters:filter_replace_type'] = 'Formato de saída';
$string['course_modules_filters:hide_name'] = 'Ocultar nome do módulo';
$string['course_modules_filters:hide_name_desc'] = 'Ocultar o nome dos módulos afetados pelo filtro.';
$string['course_modules_filters:align'] = 'Alinhamento do recurso';
$string['course_modules_filters:align_center'] = 'Centro';
$string['course_modules_filters:width'] = 'Largura máxima';
$string['course_modules_filters:width_help'] = 'Define o tamanho horizontal do elemento. Pode usar píxeis (ex. 320px, 600px) ou percentagens (ex. 100%, 50%). O padrão é 320px.';
$string['course_modules_filters:type_preview'] = 'Visualização de miniatura incorporada';
$string['course_modules_filters:type_html'] = 'Fragmento HTML / Texto';
$string['course_modules_filters:type_iframe_embed'] = 'Iframe incorporado';
$string['course_modules_filters:filter_template'] = 'Modelo de substituição';
$string['course_modules_filters:filter_template_help'] = 'Código HTML resultante. Use chavetas ou o símbolo do dólar para injetar os grupos de captura da sua Expressão Regular. Pode usar números para grupos normais ({1}, $1) ou nomes para grupos nomeados ({id_video}, $id_video). Exemplo: <iframe src="https://youtube.com/embed/{id_video}"></iframe>';
$string['course_modules_filters:ignore_display'] = 'Ignorar configuração de exibição do Moodle (permite interagir com incorporações como iframes)';
$string['course_modules_filters:filter_status'] = 'Estado do filtro';
$string['course_modules_filters:test_header'] = 'Testador em tempo real';
$string['course_modules_filters:test_desc'] = 'Teste a sua Expressão Regular e o seu Modelo antes de guardar.';
$string['course_modules_filters:test_input'] = 'Texto / URL de teste';
$string['course_modules_filters:test_initial'] = 'O resultado do modelo aparecerá aqui...';
$string['course_modules_filters:test_waiting'] = 'A aguardar dados de teste... Introduza o Padrão Regex e um URL/Texto de teste.';
$string['course_modules_filters:test_success'] = 'Correspondência bem-sucedida! Resultado HTML:';
$string['course_modules_filters:test_nomatch'] = 'O texto de teste não corresponde ao seu Padrão Regex.';
$string['course_modules_filters:test_error'] = 'Erro de sintaxe na Expressão Regular:';
$string['course_modules_filters:test_warn'] = 'Filtro VLE: Não foram encontrados todos os elementos do testador.';
$string['course_modules_filters:editfilter'] = 'Editar filtro';
$string['course_modules_filters:invalidregex'] = 'A expressão regular não é válida. Por favor, verifique os parênteses e a sintaxe Regex.';
$string['course_modules_filters:filtersaved'] = 'O filtro foi guardado com sucesso.';
$string['course_modules_filters:filteradded'] = 'Novo filtro adicionado com sucesso.';
$string['course_modules_filters:filterdeleted'] = 'O filtro foi eliminado com sucesso.';
$string['course_modules_filters:nofilters'] = 'Ainda não existem filtros configurados. Clique em "Adicionar novo filtro" para começar.';
$string['course_modules_filters:no_file_uploaded'] = 'Nenhum arquivo foi enviado.';
$string['course_modules_filters:invalid_yaml_file'] = 'O arquivo enviado não contém dados YAML ou JSON válidos.';
$string['course_modules_filters:item_missing_required_fields'] = 'O item #{$a} não contém campos obrigatórios (nome, match_pattern ou modelo).';

$string['subplugins_overview'] = 'Visão geral dos subplugins';
$string['subplugins_overview_desc'] = 'Gerencie o status de ativação de cada subplugin do formato VLE. Desmarcar a caixa desativará completamente os recursos do subplugin.';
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
$string['changes_saved_success'] = 'Alterações atualizadas';

if (!class_exists('\format_vle\feature_lang_manager')) {
    require_once(__DIR__ . '/../../classes/feature_lang_manager.php');
}

\format_vle\feature_lang_manager::load_feature_strings(basename(__DIR__), $string);
