<?php
/**
 * Template Name: CRUD Sistema
 */

get_header();

global $wpdb;

// Nome da tabela
$table_name = $wpdb->prefix . 'crud_items';

// Processar formulário de adicionar/editar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $descricao = sanitize_textarea_field($_POST['descricao']);
        $categoria = sanitize_text_field($_POST['categoria']);
        
        // Processar upload de imagem
        $imagem_url = '';
        if (!empty($_POST['imagem_atual'])) {
            $imagem_url = esc_url_raw($_POST['imagem_atual']);
        }
        
        if (isset($_FILES['imagem_arquivo']) && $_FILES['imagem_arquivo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = wp_upload_dir();
            $file_ext = pathinfo($_FILES['imagem_arquivo']['name'], PATHINFO_EXTENSION);
            $file_name = time() . '_' . uniqid() . '.' . $file_ext;
            $file_path = $upload_dir['path'] . '/' . $file_name;
            
            if (move_uploaded_file($_FILES['imagem_arquivo']['tmp_name'], $file_path)) {
                $imagem_url = $upload_dir['url'] . '/' . $file_name;
            }
        }
        
        if ($_POST['action'] === 'add') {
            // Inserir
            $wpdb->insert(
                $table_name,
                array(
                    'descricao' => $descricao,
                    'categoria' => $categoria,
                    'imagem' => $imagem_url
                )
            );
            echo '<div class="notice-success">Item adicionado!</div>';
        } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
            // Atualizar
            $wpdb->update(
                $table_name,
                array(
                    'descricao' => $descricao,
                    'categoria' => $categoria,
                    'imagem' => $imagem_url
                ),
                array('id' => intval($_POST['id']))
            );
            echo '<div class="notice-success">Item atualizado!</div>';
        }
    }
    
    // Deletar
    if (isset($_POST['delete_id'])) {
        $wpdb->delete($table_name, array('id' => intval($_POST['delete_id'])));
        echo '<div class="notice-success">Item excluído!</div>';
    }
}

// Buscar categorias únicas para o combo
$categorias = $wpdb->get_results("SELECT DISTINCT categoria FROM $table_name WHERE categoria != '' ORDER BY categoria ASC");

// Buscar todos os itens
$itens = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC");

// Buscar item para editar
$edit_item = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_item = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $edit_id));
}

wp_enqueue_script('jquery');
?>

<style>
.notice-success {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    margin: 20px 0;
    border-radius: 4px;
}
.crud-container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    border-radius: 8px;
}
.form-crud {
    background: #f9f9f9;
    padding: 20px;
    margin-bottom: 30px;
    border-radius: 8px;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
}
.form-group textarea {
    height: 100px;
}
.btn-submit {
    background: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
.btn-cancel {
    background: #999;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
th {
    background: #f2f2f2;
}
table img {
    max-width: 50px;
    max-height: 50px;
}
.btn-edit {
    background: #2196F3;
    color: white;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 3px;
    display: inline-block;
}
.btn-delete {
    background: #f44336;
    color: white;
    padding: 5px 10px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}
.image-preview {
    margin-top: 10px;
}
.image-preview img {
    max-width: 200px;
    max-height: 200px;
}
.btn-upload {
    background: #0073aa;
    color: white;
    padding: 5px 10px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    margin-top: 5px;
}
.btn-remove-img {
    background: #dc3545;
    color: white;
    padding: 5px 10px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    margin-left: 10px;
}
.categoria-info {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
}
.categoria-input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
}
</style>

<div class="crud-container">
    <h1>Sistema de Gerenciamento</h1>
    
    <!-- Formulário de Adicionar/Editar -->
    <div class="form-crud">
        <h2><?php echo $edit_item ? 'Editar Item' : 'Adicionar Novo Item'; ?></h2>
        
        <form method="POST" id="crud-form" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $edit_item ? 'edit' : 'add'; ?>">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?php echo $edit_item->id; ?>">
            <?php endif; ?>
            <input type="hidden" name="imagem_atual" id="imagem_atual" value="<?php echo $edit_item ? esc_attr($edit_item->imagem) : ''; ?>">
            
            <div class="form-group">
                <label>Descrição:</label>
                <textarea name="descricao" required><?php echo $edit_item ? esc_textarea($edit_item->descricao) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Categoria:</label>
                <input type="text" 
                       name="categoria" 
                       id="categoria_input" 
                       class="categoria-input" 
                       list="categorias_list" 
                       value="<?php echo $edit_item ? esc_attr($edit_item->categoria) : ''; ?>"
                       placeholder="Digite ou selecione uma categoria"
                       required>
                <datalist id="categorias_list">
                    <option value="">Selecione uma categoria</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?php echo esc_attr($categoria->categoria); ?>">
                            <?php echo esc_html($categoria->categoria); ?>
                        </option>
                    <?php endforeach; ?>
                </datalist>
                <div class="categoria-info">
                    💡 Você pode digitar uma nova categoria ou selecionar uma existente
                </div>
            </div>
            
            <div class="form-group">
                <label>Imagem:</label>
                <input type="file" name="imagem_arquivo" id="imagem_arquivo" accept="image/*" class="categoria-input">                
                <div id="preview" class="image-preview">
                    <?php if ($edit_item && $edit_item->imagem): ?>
                        <img src="<?php echo esc_url($edit_item->imagem); ?>">
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn-submit">Salvar</button>
                <?php if ($edit_item): ?>
                    <a href="<?php echo get_permalink(); ?>" class="btn-cancel">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <!-- Lista de Itens -->
    <h2>Itens Cadastrados</h2>
    
    <?php if (empty($itens)): ?>
        <p>Nenhum item cadastrado.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagem</th>
                    <th>Descrição</th>
                    <th>Categoria</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itens as $item): ?>
                    <tr>
                        <td><?php echo $item->id; ?></td>
                        <td>
                            <?php if ($item->imagem): ?>
                                <img src="<?php echo esc_url($item->imagem); ?>">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?php echo esc_html($item->descricao); ?></td>
                        <td><?php echo esc_html($item->categoria); ?></td>
                        <td><?php echo $item->data_criacao; ?></td>
                        <td>
                            <a href="?edit=<?php echo $item->id; ?>" class="btn-edit">Editar</a>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="delete_id" value="<?php echo $item->id; ?>">
                                <button type="submit" class="btn-delete" onclick="return confirm('Tem certeza?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script>
jQuery(document).ready(function($) {
    // Preview da imagem antes de enviar
    $('#imagem_arquivo').on('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview').html('<img src="' + e.target.result + '">');
                $('#remove_image_button').show();
                $('#imagem_atual').val(''); // Limpa URL antiga
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Remover imagem
    $('#remove_image_button').on('click', function() {
        $('#imagem_arquivo').val('');
        $('#imagem_atual').val('');
        $('#preview').html('');
        $(this).hide();
    });
    
    // Mostrar botão remover se já tiver imagem
    <?php if ($edit_item && $edit_item->imagem): ?>
    $('#remove_image_button').show();
    <?php endif; ?>
});
</script>

<?php get_footer();
?>