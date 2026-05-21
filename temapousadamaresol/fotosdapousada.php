<?php
/*
Template Name: Portifólio
Description: Portifólio
*/
?>

<?php get_header(); ?>

<div style="margin-top: -80px;"></div>

<?php
// Buscar itens do plugin CRUD
global $wpdb;
$table_name = $wpdb->prefix . 'crud_items';

// Buscar todas as categorias distintas
$categorias = $wpdb->get_col("SELECT DISTINCT categoria FROM $table_name ORDER BY categoria ASC");

// Buscar TODOS os itens organizados por categoria
$itens_por_categoria = array();
foreach ($categorias as $categoria) {
    $itens_por_categoria[$categoria] = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $table_name WHERE categoria = %s ORDER BY id DESC",
        $categoria
    ));
}

// Buscar apenas 1 item (a primeira imagem) de cada categoria para a visão inicial
$primeiras_imagens = array();
foreach ($categorias as $categoria) {
    $item = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM $table_name WHERE categoria = %s ORDER BY id DESC LIMIT 1",
        $categoria
    ));
    if ($item) {
        $primeiras_imagens[] = $item;
    }
}

// Se não houver itens, mostra mensagem
$tem_itens = !empty($primeiras_imagens);
?>

<div class="marcenaria-container">

    <section class="galeria-section">
        <div class="section-header">
            <h2>Fotos da Pousada</h2>
            <p>Venha conhecer nossa pousada.</p>
        </div>
        
        <!-- Botões de filtro por categoria -->
        <div class="filtro-categorias">
            <button class="filtro-btn active" data-categoria="todas">Todas as Categorias</button>
            <?php foreach ($categorias as $categoria): ?>
                <button class="filtro-btn" data-categoria="<?php echo esc_attr($categoria); ?>">
                    <?php echo esc_html($categoria); ?> (<?php echo count($itens_por_categoria[$categoria]); ?>)
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Grid que mostra as primeiras imagens (visão inicial) -->
        <div id="galeria-inicial" class="foto-grid">
            <?php if (!$tem_itens): ?>
                <div class="sem-itens">
                    <p>Nenhum projeto cadastrado ainda. 
                       <a href="<?php echo admin_url('admin.php?page=mcp-add-item'); ?>">Clique aqui</a> 
                       para adicionar projetos no admin do WordPress.</p>
                </div>
            <?php else: ?>
                <?php foreach ($primeiras_imagens as $item): ?>
                    <div class="foto-item" data-categoria="<?php echo esc_attr($item->categoria); ?>">
                        <div class="ver-categoria" data-categoria="<?php echo esc_attr($item->categoria); ?>">
                            <?php if ($item->imagem): ?>
                                <img src="<?php echo esc_url($item->imagem); ?>" alt="<?php echo esc_attr($item->descricao); ?>">
                            <?php else: ?>
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/arquivos/imagens/placeholder.jpg" alt="Sem imagem">
                            <?php endif; ?>
                        </div>
                        <div class="overlay">
                            <span><?php echo esc_html($item->categoria); ?></span>
                            <small>Clique para ver mais (<?php echo count($itens_por_categoria[$item->categoria]); ?> fotos)</small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Grids para cada categoria (inicialmente ocultos) -->
        <?php foreach ($categorias as $categoria): ?>
            <div id="galeria-<?php echo sanitize_title($categoria); ?>" class="foto-grid galeria-categoria" style="display: none;" data-categoria="<?php echo esc_attr($categoria); ?>">
                <?php foreach ($itens_por_categoria[$categoria] as $item): ?>
                    <div class="foto-item zoomable-item" data-full-img="<?php echo esc_url($item->imagem); ?>">
                        <?php if ($item->imagem): ?>
                            <img src="<?php echo esc_url($item->imagem); ?>" alt="<?php echo esc_attr($item->descricao); ?>">
                        <?php else: ?>
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/arquivos/imagens/placeholder.jpg" alt="Sem imagem">
                        <?php endif; ?>
                        <div class="overlay">
                            <span><?php echo esc_html($item->categoria); ?></span>
                            <small><?php echo esc_html(substr($item->descricao, 0, 50)); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <!-- Botão voltar (inicialmente oculto) -->
        <div id="btn-voltar-container" style="text-align: center; margin-top: 30px; display: none;">
            <button id="btn-voltar" class="voltar-btn">← Voltar para todas as categorias</button>
        </div>
    </section>
</div>

<!-- Modal para Zoom das Imagens -->
<div id="zoomModal" class="zoom-modal">
    <span class="close-zoom">&times;</span>
    <img class="zoom-modal-content" id="zoomImage">
    <div id="zoomCaption"></div>
</div>

<style>
    :root {
        --azul-claro: #BAE6FD;
        --dark-text: #333;
        --light-bg: #f9f9f9;
    }

    .marcenaria-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 60px 20px;
        font-family: 'Segoe UI', Roboto, sans-serif;
    }

    .section-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-header h2 {
        font-size: 36px;
        color: var(--dark-text);
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .section-header p {
        color: #666;
        font-size: 18px;
    }

    /* Estilo dos botões de filtro */
    .filtro-categorias {
        text-align: center;
        margin-bottom: 40px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }

    .filtro-btn {
        background: transparent;
        border: 2px solid var(--azul-claro);
        padding: 10px 20px;
        border-radius: 30px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        color: var(--dark-text);
    }

    .filtro-btn:hover {
        background: var(--azul-claro);
        transform: translateY(-2px);
    }

    .filtro-btn.active {
        background: var(--azul-claro);
        color: #000;
    }

    /* Estilo Galeria de Fotos */
    .galeria-section { 
        margin-top: 80px; 
    }
    
    .foto-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .foto-item {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        height: 250px;
        cursor: pointer;
    }

    .foto-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .overlay {
        position: absolute;
        bottom: -100%;
        left: 0;
        width: 100%;
        background: rgba(255, 219, 88, 0.95);
        color: #000;
        padding: 15px;
        text-align: center;
        transition: bottom 0.3s ease;
        font-weight: bold;
    }

    .overlay small {
        display: block;
        font-size: 12px;
        margin-top: 5px;
        font-weight: normal;
    }

    .foto-item:hover img { 
        transform: scale(1.1); 
    }
    
    .foto-item:hover .overlay { 
        bottom: 0; 
    }

    /* Estilo do botão voltar */
    .voltar-btn {
        background: var(--azul-claro);
        border: none;
        padding: 12px 30px;
        border-radius: 30px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: all 0.3s ease;
        color: #000;
    }

    .voltar-btn:hover {
        background: #e6c44d;
        transform: translateY(-2px);
    }

    /* Estilo para quando não há itens */
    .sem-itens {
        text-align: center;
        padding: 60px;
        background: var(--light-bg);
        border-radius: 15px;
    }
    
    .sem-itens a {
        color: var(--azul-claro);
        text-decoration: none;
        font-weight: bold;
    }

    /* Animação de fade */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .foto-grid > * {
        animation: fadeIn 0.5s ease forwards;
    }

    /* Estilos do Modal de Zoom */
    .zoom-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.95);
        overflow: auto;
        animation: fadeInModal 0.3s ease;
    }

    @keyframes fadeInModal {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .zoom-modal-content {
        margin: auto;
        display: block;
        max-width: 90%;
        max-height: 85%;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        object-fit: contain;
        animation: zoomIn 0.3s ease;
    }

    @keyframes zoomIn {
        from { transform: translate(-50%, -50%) scale(0.8); opacity: 0; }
        to { transform: translate(-50%, -50%) scale(1); opacity: 1; }
    }

    .close-zoom {
        position: absolute;
        top: 20px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        z-index: 10000;
    }

    .close-zoom:hover {
        color: var(--azul-claro);
        transform: scale(1.1);
    }

    #zoomCaption {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        text-align: center;
        color: #ccc;
        padding: 10px 0;
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 16px;
        background: rgba(0, 0, 0, 0.7);
        border-radius: 10px;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .foto-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }
        .section-header h2 { 
            font-size: 28px; 
        }
        .filtro-btn {
            padding: 6px 15px;
            font-size: 12px;
        }
        .zoom-modal-content {
            max-width: 95%;
            max-height: 80%;
        }
        .close-zoom {
            font-size: 30px;
            top: 15px;
            right: 20px;
        }
        #zoomCaption {
            font-size: 12px;
            bottom: 15px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elementos
    const galeriaInicial = document.getElementById('galeria-inicial');
    const btnVoltarContainer = document.getElementById('btn-voltar-container');
    const filtroBtns = document.querySelectorAll('.filtro-btn');
    
    // Pegar todas as galerias de categoria
    const galeriasCategoria = document.querySelectorAll('.galeria-categoria');
    
    // Categoria atual (nenhuma no início)
    let categoriaAtual = null;
    
    // Elementos do modal
    const modal = document.getElementById('zoomModal');
    const modalImg = document.getElementById('zoomImage');
    const captionText = document.getElementById('zoomCaption');
    const closeModal = document.getElementsByClassName('close-zoom')[0];
    
    // Função para mostrar a galeria de uma categoria específica
    function mostrarCategoria(categoria) {
        // Esconder galeria inicial
        galeriaInicial.style.display = 'none';
        
        // Esconder todas as galerias de categoria
        galeriasCategoria.forEach(galeria => {
            galeria.style.display = 'none';
        });
        
        // Mostrar a galeria da categoria selecionada
        const galeriaSelecionada = document.getElementById('galeria-' + slugify(categoria));
        if (galeriaSelecionada) {
            galeriaSelecionada.style.display = 'grid';
            categoriaAtual = categoria;
            btnVoltarContainer.style.display = 'block';
            
            // Scroll suave até o topo da galeria
            document.querySelector('.galeria-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
    
    // Função para voltar à visão inicial
    function voltarParaInicial() {
        // Mostrar galeria inicial
        galeriaInicial.style.display = 'grid';
        
        // Esconder todas as galerias de categoria
        galeriasCategoria.forEach(galeria => {
            galeria.style.display = 'none';
        });
        
        // Esconder botão voltar
        btnVoltarContainer.style.display = 'none';
        categoriaAtual = null;
        
        // Atualizar botões ativos
        filtroBtns.forEach(btn => {
            btn.classList.remove('active');
            if (btn.getAttribute('data-categoria') === 'todas') {
                btn.classList.add('active');
            }
        });
        
        // Scroll suave até o topo da galeria
        document.querySelector('.galeria-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    // Função para criar slug a partir de string
    function slugify(text) {
        return text.toString().toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
    
    // Função para abrir o modal com zoom
    function abrirZoom(imgSrc, imgAlt) {
        modal.style.display = 'block';
        modalImg.src = imgSrc;
        captionText.innerHTML = imgAlt || 'Imagem do projeto';
        
        // Impedir scroll da página quando o modal estiver aberto
        document.body.style.overflow = 'hidden';
    }
    
    // Fechar modal
    function fecharZoom() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    // Evento para clicar nas imagens da visão inicial (ver categoria)
    document.querySelectorAll('.ver-categoria').forEach(element => {
        element.addEventListener('click', function(e) {
            e.preventDefault();
            const categoria = this.getAttribute('data-categoria');
            
            // Atualizar botões ativos
            filtroBtns.forEach(btn => {
                btn.classList.remove('active');
                if (btn.getAttribute('data-categoria') === categoria) {
                    btn.classList.add('active');
                }
            });
            
            mostrarCategoria(categoria);
        });
    });
    
    // Evento para zoom APENAS nas imagens das subcategorias (galeria-categoria)
    document.querySelectorAll('.galeria-categoria .zoomable-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.stopPropagation(); // Evitar propagação do evento
            const imgSrc = this.getAttribute('data-full-img');
            const imgElement = this.querySelector('img');
            const imgAlt = imgElement ? imgElement.alt : 'Imagem do projeto';
            
            if (imgSrc) {
                abrirZoom(imgSrc, imgAlt);
            }
        });
    });
    
    // Evento para os botões de filtro
    filtroBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const categoria = this.getAttribute('data-categoria');
            
            // Atualizar active dos botões
            filtroBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            if (categoria === 'todas') {
                voltarParaInicial();
            } else {
                mostrarCategoria(categoria);
            }
        });
    });
    
    // Evento do botão voltar
    const btnVoltar = document.getElementById('btn-voltar');
    if (btnVoltar) {
        btnVoltar.addEventListener('click', voltarParaInicial);
    }
    
    // Eventos do modal de zoom
    if (closeModal) {
        closeModal.addEventListener('click', fecharZoom);
    }
    
    // Fechar modal ao clicar fora da imagem
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            fecharZoom();
        }
    });
    
    // Fechar modal com tecla ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'block') {
            fecharZoom();
        }
    });
    
    // Animações das seções
    const sections = document.querySelectorAll('section');
    
    const revealSection = (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    };
    
    const sectionObserver = new IntersectionObserver(revealSection, {
        threshold: 0.15
    });
    
    sections.forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'all 0.8s ease-out';
        sectionObserver.observe(section);
    });
});
</script>

<?php get_footer(); ?>