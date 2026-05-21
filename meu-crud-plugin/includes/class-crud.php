<?php
class MCP_CRUD {
    
    private $table_name;
    
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'crud_items';
    }
    
    // Criar item
    public function create($descricao, $categoria, $imagem = null) {
        global $wpdb;
        
        $data = array(
            'descricao' => sanitize_textarea_field($descricao),
            'categoria' => sanitize_text_field($categoria),
            'imagem' => $imagem
        );
        
        $format = array('%s', '%s', '%s');
        
        $result = $wpdb->insert($this->table_name, $data, $format);
        
        if ($result) {
            return $wpdb->insert_id;
        }
        
        return false;
    }
    
    // Ler todos os itens
    public function read_all($categoria = null, $limit = null, $offset = 0) {
        global $wpdb;
        
        $sql = "SELECT * FROM {$this->table_name}";
        $conditions = array();
        $values = array();
        
        if ($categoria) {
            $conditions[] = "categoria = %s";
            $values[] = $categoria;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY id DESC";
        
        if ($limit) {
            $sql .= " LIMIT %d OFFSET %d";
            $values[] = $limit;
            $values[] = $offset;
        }
        
        if (!empty($values)) {
            $sql = $wpdb->prepare($sql, $values);
        }
        
        return $wpdb->get_results($sql);
    }
    
    // Ler um item específico
    public function read_one($id) {
        global $wpdb;
        
        $sql = $wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE id = %d",
            $id
        );
        
        return $wpdb->get_row($sql);
    }
    
    // Atualizar item
    public function update($id, $descricao, $categoria, $imagem = null) {
        global $wpdb;
        
        $data = array(
            'descricao' => sanitize_textarea_field($descricao),
            'categoria' => sanitize_text_field($categoria)
        );
        
        $format = array('%s', '%s');
        
        if ($imagem !== null) {
            $data['imagem'] = $imagem;
            $format[] = '%s';
        }
        
        $where = array('id' => $id);
        $where_format = array('%d');
        
        return $wpdb->update($this->table_name, $data, $where, $format, $where_format);
    }
    
    // Deletar item
    public function delete($id) {
        global $wpdb;
        
        // Primeiro pega a imagem para deletar do servidor
        $item = $this->read_one($id);
        if ($item && $item->imagem) {
            $this->delete_image_file($item->imagem);
        }
        
        $where = array('id' => $id);
        $where_format = array('%d');
        
        return $wpdb->delete($this->table_name, $where, $where_format);
    }
    
    // Upload de imagem
    public function upload_image($file) {
        if (!function_exists('wp_handle_upload')) {
            require_once(ABSPATH . 'wp-admin/includes/file.php');
        }
        
        $upload_overrides = array('test_form' => false);
        $upload = wp_handle_upload($file, $upload_overrides);
        
        if (isset($upload['error'])) {
            return false;
        }
        
        return $upload['url'];
    }
    
    // Deletar arquivo de imagem
    private function delete_image_file($image_url) {
        $upload_dir = wp_upload_dir();
        $file_path = str_replace($upload_dir['baseurl'], $upload_dir['basedir'], $image_url);
        
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    // Obter categorias únicas
    public function get_categorias() {
        global $wpdb;
        
        $sql = "SELECT DISTINCT categoria FROM {$this->table_name} ORDER BY categoria ASC";
        $results = $wpdb->get_col($sql);
        
        return $results;
    }
}