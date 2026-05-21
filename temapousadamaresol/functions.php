<?php
/**
 * Theme Name: Loja Index Simples
 * Theme URI: 
 * Author: Seu Nome
 * Author URI: 
 * Description: Tema de loja virtual com slider e produtos em destaque
 * Version: 1.0
 * License: GPL v2 or later
 * Text Domain: loja-index
 */

// Configurações do tema
function loja_index_setup() {
    // Suporte a título dinâmico
    add_theme_support('title-tag');
    
    // Suporte a imagens destacadas
    add_theme_support('post-thumbnails');
    
    // Registrar menus
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'loja-index'),
        'footer' => __('Menu Rodapé', 'loja-index'),
    ));
}
add_action('after_setup_theme', 'loja_index_setup');

// Carregar scripts e estilos - CORRIGIDO
function loja_index_scripts() {
    // Carregar CSS principal
    wp_enqueue_style('loja-index-style', get_template_directory_uri() . '/arquivos/css/style.css', array(), '1.0');
    
    // Carregar JavaScript com dependência do jQuery e no rodapé
    wp_enqueue_script('loja-index-main', get_template_directory_uri() . '/arquivos/js/main.js', array('jquery'), '1.0', true);
    
    // Passar variáveis para o JavaScript
    wp_localize_script('loja-index-main', 'loja_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'whatsapp_number' => get_theme_mod('whatsapp_number', '5513996830918'),
        'template_url' => get_template_directory_uri()
    ));
}
add_action('wp_enqueue_scripts', 'loja_index_scripts');

// ... resto do código continua igual ...

function usar_arquivo_empresa_direto() {
    // Verifica se a URL solicitada é /empresa/
    if (trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === 'empresa') {
        // Inclui o arquivo empresa.php
        include get_template_directory() . '/empresa.php';
        exit;
    }
}
add_action('init', 'usar_arquivo_empresa_direto');

function usar_arquivo_regulamento_direto() {
    // Verifica se a URL solicitada é /regulamento/
    if (trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === 'regulamento') {
        // Inclui o arquivo regulamento.php
        include get_template_directory() . '/regulamento.php';
        exit;
    }
}
add_action('init', 'usar_arquivo_regulamento_direto');

function usar_arquivo_diferenciais_direto() {
    // Verifica se a URL solicitada é /diferenciais/
    if (trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === 'diferenciais') {
        // Inclui o arquivo diferenciais.php
        include get_template_directory() . '/diferenciais.php';
        exit;
    }
}
add_action('init', 'usar_arquivo_diferenciais_direto');

function usar_arquivo_localizacao_direto() {
    // Verifica se a URL solicitada é /localizacao/
    if (trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === 'localizacao') {
        // Inclui o arquivo localizacao.php
        include get_template_directory() . '/localizacao.php';
        exit;
    }
}
add_action('init', 'usar_arquivo_localizacao_direto');

function usar_arquivo_fotosdapousada_direto() {
    // Verifica se a URL solicitada é /fotosdapousada/
    if (trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === 'fotosdapousada') {
        // Inclui o arquivo fotosdapousada.php
        include get_template_directory() . '/fotosdapousada.php';
        exit;
    }
}
add_action('init', 'usar_arquivo_fotosdapousada_direto');

function usar_arquivo_filmagem_direto() {
    // Verifica se a URL solicitada é /filmagem/
    if (trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === 'filmagem') {
        // Inclui o arquivo filmagem.php
        include get_template_directory() . '/filmagem.php';
        exit;
    }
}
add_action('init', 'usar_arquivo_filmagem_direto');

function usar_arquivo_sistemadefotos_direto() {
    // Verifica se a URL solicitada é /sistemadefotos/
    if (trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') === 'sistemadefotos') {
        // Inclui o arquivo sistemadefotos.php
        include get_template_directory() . '/sistemadefotos.php';
        exit;
    }
}
add_action('init', 'usar_arquivo_sistemadefotos_direto');

// Função AJAX para buscar itens por categoria
add_action('wp_ajax_mcp_get_itens_por_categoria', 'mcp_get_itens_por_categoria');
add_action('wp_ajax_nopriv_mcp_get_itens_por_categoria', 'mcp_get_itens_por_categoria');

function mcp_get_itens_por_categoria() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'crud_items';
    
    $categoria = isset($_POST['categoria']) ? sanitize_text_field($_POST['categoria']) : '';
    
    if (empty($categoria)) {
        wp_send_json_error('Categoria não informada');
        return;
    }
    
    $itens = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $table_name WHERE categoria = %s AND imagem IS NOT NULL AND imagem != '' ORDER BY id DESC",
        $categoria
    ));
    
    // Se não encontrar com imagem, busca todos os itens da categoria
    if (empty($itens)) {
        $itens = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE categoria = %s ORDER BY id DESC",
            $categoria
        ));
    }
    
    wp_send_json_success(array('itens' => $itens));
}



