<?php
/*
Template Name: Filmagem
Description: Filmagem
*/
?>

<?php get_header(); ?>

<div style="margin-top: -80px;"></div>

<div class="marcenaria-container">
    <section class="video-section">
        <div class="section-header">
            <h2>Bastidores e Resultados</h2>
            <p>Assista ao processo de criação e o resultado final dos nossos projetos.</p>
        </div>
        <div class="video-grid">
            <div class="video-card">
                <video width="100%" height="250" controls>
                    <source src="<?php echo get_stylesheet_directory_uri(); ?>/arquivos/imagens/video1.mp4" type="video/mp4">
                    Seu navegador não suporta a tag de vídeo.
                </video>
                <h3>Nossas Filmagens</h3>
            </div>
            <div class="video-card">
                <video width="100%" height="250" controls>
                    <source src="<?php echo get_stylesheet_directory_uri(); ?>/arquivos/imagens/video2.mp4" type="video/mp4">
                    Seu navegador não suporta a tag de vídeo.
                </video>
                <h3>Nossas Filmagens</h3>
            </div>
        </div>
    </section>
</div>

<style>
    :root {
        --amarelo-areia: #FFDB58;
        --dark-text: #333;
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

    /* Estilo Vídeos */
    .video-section {
        margin-top: 80px;
    }

    .video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 30px;
    }

    .video-card {
        background: #fff;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .video-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .video-card h3 {
        margin-top: 15px;
        font-size: 20px;
        text-align: center;
        color: var(--dark-text);
    }

    video {
        border-radius: 8px;
        outline: none;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .video-grid {
            grid-template-columns: 1fr;
        }
        
        .section-header h2 {
            font-size: 28px;
        }
        
        .marcenaria-container {
            padding: 40px 15px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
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