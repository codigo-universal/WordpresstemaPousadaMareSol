<?php
/**
 * Plugin Name: Meu CRUD Plugin
 * Plugin URI: 
 * Description: Um sistema CRUD simples com descrição, categoria e imagem
 * Version: 1.0.0
 * Author: Seu Nome
 * License: GPL2
 */

// Previne acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Define constantes do plugin
define('MCP_VERSION', '1.0.0');
define('MCP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MCP_PLUGIN_URL', plugin_dir_url(__FILE__));

// Inclui as classes necessárias
require_once MCP_PLUGIN_DIR . 'includes/class-database.php';
require_once MCP_PLUGIN_DIR . 'includes/class-crud.php';
require_once MCP_PLUGIN_DIR . 'includes/class-admin.php';

// Classe principal do plugin
class MeuCRUDPlugin {
    
    private $database;
    private $crud;
    private $admin;
    
    public function __construct() {
        $this->database = new MCP_Database();
        $this->crud = new MCP_CRUD();
        $this->admin = new MCP_Admin($this->crud);
        
        // Hooks de ativação/desativação
        register_activation_hook(__FILE__, array($this->database, 'create_tables'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function deactivate() {
        // Limpar dados se necessário (opcional)
        // $this->database->drop_tables();
    }
}

// Inicializa o plugin
new MeuCRUDPlugin();