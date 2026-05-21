<div class="wrap">
    <h1 class="wp-heading-inline">CRUD Items</h1>
    <a href="admin.php?page=mcp-add-item" class="page-title-action">Adicionar Novo</a>
    
    <hr class="wp-header-end">
    
    <?php if (empty($items)): ?>
        <div class="notice notice-info">
            <p>Nenhum item encontrado. <a href="admin.php?page=mcp-add-item">Clique aqui</a> para adicionar o primeiro item.</p>
        </div>
    <?php else: ?>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th width="50">ID</th>
                    <th>Descrição</th>
                    <th width="150">Categoria</th>
                    <th width="150">Imagem</th>
                    <th width="100">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?php echo $item->id; ?></td>
                        <td><?php echo esc_html($item->descricao); ?></td>
                        <td>
                            <span class="category-badge"><?php echo esc_html($item->categoria); ?></span>
                        </td>
                        <td>
                            <?php if ($item->imagem): ?>
                                <img src="<?php echo esc_url($item->imagem); ?>" style="max-width: 50px; max-height: 50px;" alt="Imagem">
                            <?php else: ?>
                                <span class="no-image">Sem imagem</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="admin.php?page=mcp-edit-item&id=<?php echo $item->id; ?>" class="button button-small">Editar</a>
                            <a href="admin.php?page=mcp-items&action=delete&id=<?php echo $item->id; ?>" 
                               class="button button-small button-link-delete" 
                               onclick="return confirm('Tem certeza que deseja deletar este item?');">Deletar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<style>
.category-badge {
    background: #f0f0f1;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
}
.no-image {
    color: #999;
    font-style: italic;
}
</style>