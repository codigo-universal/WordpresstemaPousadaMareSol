<?php
/*
Template Name: Pousada Costa do Sol
Description: Template para a página inicial da Pousada Costa do Sol
*/
?>
<?php get_header(); ?>

<style>
    /* Reset & Base Styles */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    
    h1, h2, h3, h4 { 
        font-weight: 700; 
        color: #1e3a8a; 
    }
    img { max-width: 100%; height: auto; display: block; }
    .container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; }

    /* Hero Section */
    .hero {
        height: 65vh;
        background: linear-gradient(rgba(30, 58, 138, 0.2), rgba(59, 130, 246, 0.3)),
                    url('https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/slidedotopo.png') center/cover no-repeat;
        display: flex;
        align-items: center;
        text-align: center;
        color: white;
        padding-top: 80px;
    }
    .hero-content h1 { 
        font-size: 4rem; 
        color: white; 
        margin-bottom: 1rem; 
        text-shadow: 2px 2px 6px rgba(0,0,0,0.5);
    }
    .hero-content p { 
        font-size: 1.8rem; 
        max-width: 1200px; 
        margin: 0 auto 2rem;
    }
    .btn {
        display: inline-block;
        background-color: #2563eb;
        color: white;
        padding: 14px 32px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 2px solid #2563eb;
    }
    .btn:hover {
        background-color: #ffffff;
        color: #2563eb;
    }

    /* Sections */
    section { padding: 80px 0; }
    .section-title { text-align: center; margin-bottom: 50px; }
    .section-title h2 { 
        font-size: 3rem; 
        margin-bottom: 15px;
    }
    .section-title p { 
        font-size: 1.5rem; 
        color: #34495e; 
        width: 100%; 
        margin: 0 auto; 
        text-align: justify;
    }
    .section-title h1 {     
        color: #2563eb; 
        width: 100%; 
        margin: 0 auto; 
        text-align: center;
        font-size: 2rem;
        line-height: 1.3;
        padding: 0 20px;
    }

    /* Rooms Grid */
    .rooms-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }
    .room-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .room-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }
    .room-card img { width: 100%; height: 220px; object-fit: cover; }
    .room-info { padding: 25px; }
    .room-info h3 { 
        margin-bottom: 10px; 
        font-size: 1.8rem;
    }
    .room-price { 
        color: #2563eb; 
        font-weight: 600; 
        font-size: 1.4rem; 
        margin: 15px 0;
    }

    /* Amenities */
    .amenities-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
        list-style: none;
        margin-top: 40px;
    }
    .amenities-list li {
        text-align: center;
        flex: 0 1 150px;
    }
    .amenities-list i {
        font-size: 2.0rem;
        color: #2563eb;
        margin-bottom: 15px;
    }

    /* Gallery */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        grid-auto-rows: 200px;
        gap: 15px;
        grid-auto-flow: dense;
    }
    .gallery-item {
        border-radius: 8px;
        overflow: hidden;
    }
    .gallery-item:nth-child(4n+1) { grid-column: span 2; }
    .gallery-item:nth-child(4n+2) { grid-row: span 2; }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .gallery-item:hover img { transform: scale(1.05); }

    /* Contact */
    .contact-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-top: 40px;
    }
    .info-box { text-align: center; }
    .info-box i { font-size: 2rem; color: #2563eb; margin-bottom: 20px; }
    .whatsapp-link {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }
    .whatsapp-link:hover {
        color: #25D366;
    }    
    
    /* Onda Minimalista */
    .triple-wave {
        position: relative;
        width: 100%;
        height: 150px;
        margin: 60px 0;
        overflow: hidden;
        background: transparent;
        margin-top: 3px;
        margin-bottom: -45px;
    }
    .triple-wave svg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    .triple-wave .wave-layer-1 {
        animation: waveFloat-1 20s infinite linear;
        opacity: 0.6;
    }
    .triple-wave .wave-layer-2 {
        animation: waveFloat-2 15s infinite linear;
        opacity: 0.4;
    }
    .triple-wave .wave-layer-3 {
        animation: waveFloat-3 25s infinite linear;
        opacity: 0.8;
    }
    @keyframes waveFloat-1 {
        0% { transform: translateX(0) translateY(0); }
        25% { transform: translateX(-5%) translateY(2px); }
        50% { transform: translateX(-10%) translateY(0); }
        75% { transform: translateX(-5%) translateY(-2px); }
        100% { transform: translateX(0) translateY(0); }
    }
    @keyframes waveFloat-2 {
        0% { transform: translateX(0) translateY(0); }
        33% { transform: translateX(8%) translateY(1px); }
        66% { transform: translateX(4%) translateY(-1px); }
        100% { transform: translateX(0) translateY(0); }
    }
    @keyframes waveFloat-3 {
        0% { transform: translateX(0) translateY(0); }
        50% { transform: translateX(-3%) translateY(3px); }
        100% { transform: translateX(0) translateY(0); }
    }
    .triple-wave-blue .wave-layer-1 path { fill: #60a5fa; }
    .triple-wave-blue .wave-layer-2 path { fill: #3b82f6; }
    .triple-wave-blue .wave-layer-3 path { fill: #2563eb; }
    .triple-wave-md { height: 150px; }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-content h1 { font-size: 2.5rem; }
        .hero-content p { font-size: 1.5rem; }
        .rooms-grid { grid-template-columns: 1fr; }
        .amenities-list { gap: 20px; }
        .amenities-list li { flex: 0 1 120px; }
        .gallery-grid { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); }
        .section-title h1 { font-size: 2.5rem; padding: 0 15px; }
        .section-title h2 { font-size: 2.5rem; }
    }
</style>

<div style="height: 10px;"></div>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="container hero-content">
        <h1>Pousada Mar e Sol</h1>
        <p>Venha curtir seus melhores momentos na Pousada Mar e Sol bem próximo ao mar.</p>
        <a href="#acomodacoes" class="btn">Conheça Nossos Quartos</a>
    </div>
</section>

<!-- Onda Minimalista -->
<div class="triple-wave triple-wave-blue triple-wave-md">
    <svg class="wave-layer-1" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"/>
    </svg>
    <svg class="wave-layer-2" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"/>
    </svg>
    <svg class="wave-layer-3" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"/>
    </svg>
</div>

<!-- About Section -->
<section id="sobre">
    <div class="container">
        <div class="section-title">
            <h2>Sobre a Pousada</h2>
            <p>Venha curtir seus melhores momentos na Pousada Mar e Sol bem próximo ao mar, estamos abertos 24 horas por dia e aceitamos todos os cartões, possuímos estacionamento próprio e monitoramento 24 horas.</p>
            <p>Nossas hospedagens contam com café da manha das 8h as 10h e não servimos refeições.</p>
            <br>    
            <p>Possuímos 3 tipos de Suítes:</p>
            <br>
            <strong><p>Suíte 1 – Ventilador de teto, televisão e cama de casal;</p></strong>
            <strong><p>Suíte 2 – Ventilador de teto, televisão e cama de casal e beliche;</p></strong>
            <strong><p>Suíte 3 – Ventilador de teto, televisão e cama de casal com 2 beliche.</p></strong>
            <br>
            <h1>Consulte nossos preços.</h1>
            <br>
            <h1>Telefone: (13) 3494-5326 – ID-105*150184 – WhatsApp: (13)97422-4604</h1>
        </div>
        <div class="contact-info">
            <div class="info-box">
                <i class="fas fa-umbrella-beach"></i>
                <h3>Localização Privilegiada</h3>
                <p>A apenas 50 metros da praia de areia branca e águas calmas, perfeita para famílias.</p>
            </div>
            <div class="info-box">
                <i class="fas fa-mug-hot"></i>
                <h3>Café da Manhã Regional</h3>
                <p>Servido todos os dias com produtos frescos e receitas caseiras, incluindo opções sem glúten e veganas.</p>
            </div>
            <div class="info-box">
                <i class="fas fa-heart"></i>
                <h3>Atendimento Personalizado</h3>
                <p>Nossa equipe está sempre pronta para ajudar e garantir que sua estadia seja inesquecível.</p>
            </div>
        </div>
    </div>
</section>

<!-- Rooms Section -->
<section id="acomodacoes" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <h2>Nossas Acomodações</h2>
            <h1>Cada quarto foi decorado com um toque rústico e elegante, oferecendo privacidade, conforto e uma vista encantadora.</h1>
        </div>
        <div class="rooms-grid">
            <div class="room-card">
                <img src="https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas12.jpg" alt="Quarto Standard">
                <div class="room-info">
                    <h3>Quarto Standard</h3>
                    <p>Ideal para casais, com cama queen size, TV, frigobar e varanda privativa com rede.</p>
                    <div class="room-price">A partir de R$ 280/noite</div>
                    <a href="#" class="btn" style="padding: 10px 20px;">Saiba Mais</a>
                </div>
            </div>
            <div class="room-card">
                <img src="https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas14.jpg" alt="Suíte Familiar">
                <div class="room-info">
                    <h3>Suíte Familiar</h3>
                    <p>Espaçosa, com cama de casal e beliche, acomodando confortavelmente até 4 pessoas.</p>
                    <div class="room-price">A partir de R$ 420/noite</div>
                    <a href="#" class="btn" style="padding: 10px 20px;">Saiba Mais</a>
                </div>
            </div>
            <div class="room-card">
                <img src="https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas15.jpg" alt="Chalé com Vista para o Mar">
                <div class="room-info">
                    <h3>Chalé Premium</h3>
                    <p>Vista panorâmica para o mar, hidromassagem, cozinha compacta e área de estar exclusiva.</p>
                    <div class="room-price">A partir de R$ 550/noite</div>
                    <a href="#" class="btn" style="padding: 10px 20px;">Saiba Mais</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Amenities Section -->
<section>
    <div class="container">
        <div class="section-title">
            <h2>Comodidades</h2>
            <h1>Tudo para você aproveitar ao máximo sua estadia sem precisar sair da pousada.</h1>
        </div>
        <ul class="amenities-list">
            <li><i class="fas fa-wifi"></i><p>Wi-Fi Grátis</p></li>
            <li><i class="fas fa-swimming-pool"></i><p>Piscina</p></li>
            <li><i class="fas fa-parking"></i><p>Estacionamento</p></li>
            <li><i class="fas fa-utensils"></i><p>Restaurante</p></li>
            <li><i class="fas fa-spa"></i><p>Massagem</p></li>
            <li><i class="fas fa-bicycle"></i><p>Bicicletas</p></li>
        </ul>
    </div>
</section>

<!-- Gallery Section -->
<section id="galeria" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <h2>Galeria</h2>
            <h1>Um pouco da atmosfera especial que você vai encontrar aqui.</h1>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item"><img src="https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas1.jpg" alt="Pousada"></div>
            <div class="gallery-item"><img src="https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas4.jpg" alt="Pousada"></div>
            <div class="gallery-item"><img src="https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas5.jpg" alt="Pousada"></div>
            <div class="gallery-item"><img src="https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas28.jpg" alt="Paisagem"></div>
            <div class="gallery-item"><img src="https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas30.jpg" alt="Paisagem"></div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contato">
    <div class="container">
        <div class="section-title">
            <h2>Entre em Contato</h2>
            <h1>Tire suas dúvidas, consulte disponibilidade ou faça sua reserva diretamente conosco.</h1>
        </div>
        <div class="contact-info">
            <div class="info-box">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Endereço</h3>
                <p>Doze de Outubro, número 9<br>Praia Grande - SP, 11704-670</p>
            </div>
            <div class="info-box">
                <i class="fas fa-phone-alt"></i>
                <h3>Telefone</h3>
                <p>(13) 97422-4604</p>
            </div>
            <div class="info-box">
                <i class="fab fa-whatsapp"></i>
                <h3>WhatsApp</h3>
                <p>
                    <a href="https://wa.me/5513974224604?text=Olá!%20Gostaria%20de%20mais%20informações%20sobre%20a%20Pousada%20Marés.%20Meu%20nome%20é%20" 
                       class="whatsapp-link" 
                       target="_blank">
                        Clique para enviar mensagem
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>   

<script>
    // Set current year in footer
    document.getElementById('currentYear').textContent = new Date().getFullYear();
</script>

<script src="arquivos/js/geral.js"></script>

<?php get_footer(); ?>