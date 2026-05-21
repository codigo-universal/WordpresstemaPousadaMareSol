<?php
/*
Template Name: Diferenciais
Description: Template para exibir os diferenciais e portfólio da empresa
*/
?>

<?php get_header(); ?>

<div class="diferenciais-container">
    <div class="diferenciais-header">
        <h2>Nossos Diferenciais</h2>
        <p>Experiência comprovada em projetos de alta complexidade e parcerias de sucesso.</p>
    </div>

    <div class="diferenciais-grid">
        <div class="diferencial-card">
            <div class="card-icon">🏥</div>
            <h3>Projetos Sorridentes</h3>
            <p>Orgulhamo-nos de ter executado projetos para a rede <strong>Sorridentes</strong>, entregando soluções que aliam higiene, funcionalidade e o padrão visual exigido por uma das maiores franquias odontológicas do país.</p>
        </div>

        <div class="diferencial-card destaque">
            <div class="card-icon">🏨</div>
            <h3>Experiência em Resorts</h3>
            <p>Atuamos no setor de hotelaria de luxo, desenvolvendo mobiliário para <strong>Resorts</strong>. Nossa entrega foca em durabilidade extrema e design sofisticado para ambientes de alto fluxo e exigência estética.</p>
        </div>

        <div class="diferencial-card">
            <div class="card-icon">📐</div>
            <h3>Móveis 100% Sob Medida</h3>
            <p>Diferente do planejado comum, nosso trabalho é <strong>Sob Medida</strong>. Cada milímetro é pensado para o seu espaço real, garantindo aproveitamento total e exclusividade absoluta em cada peça produzida.</p>
        </div>
    </div>

    <div class="cta-contato">
        <a href="<?php echo home_url('/contato'); ?>" class="btn-contato">Solicite um Orçamento</a>
    </div>
</div>

<style>
    /* Estilos da Seção de Diferenciais */
    .diferenciais-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .diferenciais-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .diferenciais-header h2 {
        font-size: 36px;
        color: #000;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .diferenciais-header p {
        color: #555;
        font-size: 18px;
        max-width: 700px;
        margin: 10px auto;
    }

    /* Grid de Cards */
    .diferenciais-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }

    .diferencial-card {
        padding: 40px 30px;
        background: #fdfdfd;
        border-radius: 15px;
        border: 1px solid #eee;
        text-align: center;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* Card de Destaque com o seu Amarelo Areia */
    .diferencial-card.destaque {
        background-color: #FFDB58; /* Amarelo Areia */
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        transform: translateY(-10px);
    }

    .diferencial-card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        border-color: #FFDB58;
    }

    .card-icon {
        font-size: 50px;
        margin-bottom: 20px;
    }

    .diferencial-card h3 {
        font-size: 22px;
        margin-bottom: 20px;
        color: #000;
        text-transform: uppercase;
    }

    .diferencial-card p {
        line-height: 1.7;
        color: #333;
        font-size: 16px;
    }

    /* Botão de Chamada */
    .cta-contato {
        text-align: center;
        margin-top: 40px;
    }

    .btn-contato {
        display: inline-block;
        padding: 15px 40px;
        background-color: #000;
        color: #FFDB58;
        text-decoration: none;
        font-weight: bold;
        text-transform: uppercase;
        border-radius: 50px;
        transition: transform 0.2s, background-color 0.2s;
    }

    .btn-contato:hover {
        background-color: #333;
        transform: scale(1.05);
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .diferencial-card.destaque {
            transform: translateY(0);
        }
        .diferenciais-header h2 {
            font-size: 28px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.diferencial-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = entry.target.classList.contains('destaque') 
                        ? 'translateY(-10px)' 
                        : 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.7s ease-out';
            observer.observe(card);
        });
    });
</script>

<?php get_footer(); ?>