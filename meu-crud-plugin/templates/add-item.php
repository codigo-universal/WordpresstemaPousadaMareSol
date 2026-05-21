<div class="wrap">
    <h1>Adicionar Novo Item</h1>
    
    <form method="post" enctype="multipart/form-data">
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="descricao">Descrição *</label>
                </th>
                <td>
                    <textarea name="descricao" id="descricao" rows="5" cols="50" required></textarea>
                    <p class="description">Digite a descrição do item.</p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="categoria">Categoria *</label>
                </th>
                <td>
                    <input type="text" name="categoria" id="categoria" list="categorias-list" required autocomplete="off">
                    <datalist id="categorias-list">
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo esc_attr($cat); ?>">
                        <?php endforeach; ?>
                    </datalist>
                    <p class="description">
                        Digite uma nova categoria ou selecione uma existente.
                        <?php if (!empty($categorias)): ?>
                            <br><span style="color: #666;">Categorias existentes: <?php echo implode(', ', array_map('esc_html', $categorias)); ?></span>
                        <?php endif; ?>
                    </p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="imagem">Imagem</label>
                </th>
                <td>
                    <input type="file" name="imagem" id="imagem" accept="image/*">
                    <p class="description">Upload de imagem (opcional). Formatos aceitos: jpg, png, gif.</p>
                    <div class="image-preview-container"></div>
                </td>
            </tr>
        </table>
        
        <p class="submit">
            <input type="submit" name="mcp_add_item" class="button button-primary" value="Salvar Item">
            <a href="admin.php?page=mcp-items" class="button">Cancelar</a>
        </p>
    </form>
</div>