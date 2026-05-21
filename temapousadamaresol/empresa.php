<?php
/*
Template Name: Página Inicial
Description: Template personalizado para a página inicial da loja
*/
?>

<?php get_header(); ?>

<div class="moveis-container">
    <div class="moveis-header">
        <h2>Móveis Sob Medida</h2>
        <p>Transformamos seus sonhos em realidade com precisão milimétrica.</p>
    </div>

    <div class="moveis-grid">
        <div class="moveis-card">
            <div class="card-icon">📏</div>
            <h3>Móveis Planejados</h3>
            <p>Utilizam módulos pré-fabricados de tamanhos padronizados que são adaptados ao seu espaço.</p>
            <ul>
                <li>Produção em larga escala</li>
                <li>Prazos geralmente menores</li>
                <li>Limitação em designs exclusivos</li>
            </ul>
        </div>

        <div class="moveis-card destaque">
            <div class="card-icon">✨</div>
            <h3>Sob Medida</h3>
            <p>Cada peça é cortada e produzida do zero, seguindo as medidas exatas do seu ambiente.</p>
            <ul>
                <li>Aproveitamento de 100% do espaço</li>
                <li>Design 100% personalizado</li>
                <li>Ideal para colunas e ângulos difíceis</li>
            </ul>
        </div>
    </div>
</div>

<style>
    /* Estilos da Seção */
    .moveis-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #fff;
        border-radius: 15px;
    }

    .moveis-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .moveis-header h2 {
        font-size: 32px;
        color: #333;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .moveis-header p {
        color: #666;
        font-size: 18px;
    }

    /* Grid de Comparação */
    .moveis-grid {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .moveis-card {
        flex: 1;
        min-width: 300px;
        max-width: 450px;
        padding: 30px;
        background: #f9f9f9;
        border-radius: 12px;
        border: 1px solid #ddd;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Destaque para Sob Medida usando seu Amarelo Areia */
    .moveis-card.destaque {
        background-color: #FFDB58; /* Seu Amarelo Areia */
        border: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        transform: scale(1.05);
    }

    .moveis-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .card-icon {
        font-size: 40px;
        margin-bottom: 15px;
    }

    .moveis-card h3 {
        font-size: 24px;
        margin-bottom: 15px;
        color: #000;
    }

    .moveis-card p {
        line-height: 1.6;
        color: #444;
        margin-bottom: 20px;
    }

    .moveis-card ul {
        list-style: none;
        padding: 0;
    }

    .moveis-card ul li {
        padding: 8px 0;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        font-weight: 500;
    }

    .moveis-card ul li::before {
        content: "✓";
        margin-right: 10px;
        color: #000;
        font-weight: bold;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .moveis-card.destaque {
            transform: scale(1);
        }
        .moveis-header h2 {
            font-size: 26px;
        }
    }
</style>

<script>
    // Script simples para animação de entrada ao rolar a página
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.moveis-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = entry.target.classList.contains('destaque') 
                        ? 'scale(1.05)' 
                        : 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transition = 'all 0.6s ease-out';
            observer.observe(card);
        });
    });
</script>

<?php get_footer(); ?>