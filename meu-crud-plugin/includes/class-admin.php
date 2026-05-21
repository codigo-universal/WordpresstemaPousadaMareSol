<?php
class MCP_Admin {
    
    private $crud;
    
    public function __construct($crud) {
        $this->crud = $crud;
        
        // Adiciona menu no admin
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Enfileira scripts e estilos
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'CRUD Items',
            'CRUD Items',
            'manage_options',
            'mcp-items',
            array($this, 'render_list_page'),
            'dashicons-database',
            30
        );
        
        add_submenu_page(
            'mcp-items',
            'Adicionar Item',
            'Adicionar Novo',
            'manage_options',
            'mcp-add-item',
            array($this, 'render_add_page')
        );
        
        add_submenu_page(
            null, // Página oculta
            'Editar Item',
            'Editar Item',
            'manage_options',
            'mcp-edit-item',
            array($this, 'render_edit_page')
        );
    }
    
    public function enqueue_scripts($hook) {
        if (strpos($hook, 'mcp-') === false) {
            return;
        }
        
        wp_enqueue_style('mcp-admin-style', MCP_PLUGIN_URL . 'assets/css/admin-style.css', array(), MCP_VERSION);
        wp_enqueue_script('mcp-admin-script', MCP_PLUGIN_URL . 'assets/js/admin-script.js', array('jquery'), MCP_VERSION, true);
    }
    
    public function render_list_page() {
        // Processa deleção
        if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
            $id = intval($_GET['id']);
            if ($this->crud->delete($id)) {
                echo '<div class="notice notice-success"><p>Item deletado com sucesso!</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>Erro ao deletar item.</p></div>';
            }
        }
        
        $items = $this->crud->read_all();
        include MCP_PLUGIN_DIR . 'templates/list-items.php';
    }
    
    public function render_add_page() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mcp_add_item'])) {
            $descricao = $_POST['descricao'];
            $categoria = $_POST['categoria'];
            $imagem = null;
            
            // Processa upload de imagem
            if (!empty($_FILES['imagem']['name'])) {
                $upload = $this->crud->upload_image($_FILES['imagem']);
                if ($upload) {
                    $imagem = $upload;
                }
            }
            
            if ($this->crud->create($descricao, $categoria, $imagem)) {
                echo '<div class="notice notice-success"><p>Item adicionado com sucesso!</p></div>';
                echo '<script>setTimeout(function(){ window.location.href="admin.php?page=mcp-items"; }, 2000);</script>';
            } else {
                echo '<div class="notice notice-error"><p>Erro ao adicionar item.</p></div>';
            }
        }
        
        // Busca categorias existentes para o datalist
        $categorias = $this->crud->get_categorias();
        include MCP_PLUGIN_DIR . 'templates/add-item.php';
    }
    
    public function render_edit_page() {
        if (!isset($_GET['id'])) {
            wp_redirect(admin_url('admin.php?page=mcp-items'));
            exit;
        }
        
        $id = intval($_GET['id']);
        $item = $this->crud->read_one($id);
        
        if (!$item) {
            wp_redirect(admin_url('admin.php?page=mcp-items'));
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mcp_edit_item'])) {
            $descricao = $_POST['descricao'];
            $categoria = $_POST['categoria'];
            $imagem = $item->imagem; // Mantém a imagem atual
            
            // Processa upload de nova imagem
            if (!empty($_FILES['imagem']['name'])) {
                $upload = $this->crud->upload_image($_FILES['imagem']);
                if ($upload) {
                    $imagem = $upload;
                }
            }
            
            if ($this->crud->update($id, $descricao, $categoria, $imagem)) {
                echo '<div class="notice notice-success"><p>Item atualizado com sucesso!</p></div>';
                $item = $this->crud->read_one($id); // Recarrega os dados
            } else {
                echo '<div class="notice notice-error"><p>Erro ao atualizar item.</p></div>';
            }
        }
        
        // Busca categorias existentes para o datalist
        $categorias = $this->crud->get_categorias();
        include MCP_PLUGIN_DIR . 'templates/edit-item.php';
    }
}