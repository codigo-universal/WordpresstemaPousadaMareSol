<?php
/*
Template Name: Localização
Description: Página de localização com Google Maps integrado
*/
?>

<?php get_header(); ?>

<div class="location-container">
    <div class="location-header">
        <h2>Onde Estamos</h2>
        <p>Estamos localizados em Praia Grande, venha connhecer nossa Pousada.</p>
    </div>

    <div class="location-content">
        <div class="info-card">
            <div class="info-item">
                <div class="info-icon">📍</div>
                <div class="info-text">
                    <h3>Endereço</h3>
                    <p>Rua Doze de Outubro, 9<br>Praia Grande - SP, 11704-670</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">⏰</div>
                <div class="info-text">
                    <h3>Horário de Funcionamento</h3>
                    <p>XXX<br>XXX</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">📞</div>
                <div class="info-text">
                    <h3>Contato</h3>
                    <p>WhatsApp: (13) 97422-4604</p>
                </div>
            </div>

            <div class="cta-maps">
                <a href="https://www.google.com/maps?q=Rua+Doze+de+Outubro,9+Praia+Grande+SP" target="_blank" class="btn-rota">Traçar Rota</a>
            </div>
        </div>

        <div class="map-wrapper">
            <iframe 
                src="https://www.google.com/maps?q=Rua+Doze+de+Outubro,9+Praia+Grande+SP&output=embed"
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>

<style>
    :root {
        --azul-claro: #BAE6FD;
        --preto-suave: #1a1a1a;
        --cinza-fundo: #f9f9f9;
        --borda: #eee;
    }

    .location-container {
        max-width: 1200px;
        margin: 60px auto;
        padding: 0 20px;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }

    .location-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .location-header h2 {
        font-size: 32px;
        text-transform: uppercase;
        color: var(--preto-suave);
    }

    .location-content {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 30px;
        align-items: start;
    }

    /* Card de Informações */
    .info-card {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid var(--borda);
    }

    .info-item {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }

    .info-icon {
        font-size: 24px;
        background: var(--azul-claro);
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    .info-text h3 {
        font-size: 18px;
        margin: 0 0 5px 0;
        color: var(--preto-suave);
    }

    .info-text p {
        margin: 0;
        color: #666;
        line-height: 1.6;
    }

    /* Mapa */
    .map-wrapper {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 5px solid #fff;
    }

    /* Botão Rota */
    .btn-rota {
        display: block;
        text-align: center;
        padding: 15px;
        background: var(--preto-suave);
        color: var(--azul-claro);
        text-decoration: none;
        font-weight: bold;
        border-radius: 8px;
        transition: transform 0.2s;
    }

    .btn-rota:hover {
        transform: scale(1.02);
        filter: brightness(1.2);
    }

    /* Responsividade */
    @media (max-width: 992px) {
        .location-content {
            grid-template-columns: 1fr;
        }
        .map-wrapper {
            order: -1; /* Mapa aparece em cima no mobile */
        }
    }
</style>

<?php get_footer(); ?>