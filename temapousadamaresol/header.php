<?php
/**
 * Header do tema - Versão otimizada
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="site-header" class="site-header">
    <div class="header-container">
        <div class="logo-area">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-link" rel="home">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/arquivos/imagens/logotipo.jpg" 
                     alt="<?php bloginfo('name'); ?>" 
                     class="logo-img">
            </a>
        </div>

        <button class="hamburger" id="hamburger-btn" aria-label="Menu" aria-expanded="false">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>

        <nav class="main-nav" id="main-nav">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'main-menu',
                    'fallback_cb'    => false,
                    'depth'          => 2,
                    'walker'         => new Loja_Index_Walker_Nav_Menu()
                ));
            } else {
				echo '<ul class="main-menu">';
				echo '<li><a href="' . esc_url(home_url('/')) . '">Pousada</a></li>';
				echo '<li><a href="https://wa.me/5513974224604" target="_blank" rel="noopener noreferrer">RESERVA ONLINE</a></li>';
				echo '<li><a href="' . esc_url(home_url('/fotosdapousada')) . '">Fotos da Pousada</a></li>';
				echo '<li><a href="' . esc_url(home_url('/regulamento')) . '">Regulamento</a></li>';
				echo '<li><a href="' . esc_url(home_url('/localizacao')) . '">Localização</a></li>';
				echo '</ul>';	
            }
            ?>
        </nav>
    </div>
</header>

<style>
/* ========== IMPORTAR FONTE MAIS BONITA E MODERNA ========== */
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap');

/* ========== RESET ========== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* ========== HEADER - BARRA SUPER FINA ========== */
.site-header {
    background: linear-gradient(135deg, #87CEEB 0%, #4A90E2 100%);
    position: sticky;
    top: 0;
    z-index: 9999;
    padding: 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    width: 100%;
}

.header-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
}

/* ========== LOGO - TAMANHO ORIGINAL ========== */
.logo-area {
    flex-shrink: 0;
}

.logo-link {
    display: block;
    line-height: 0;
}

.logo-img {
    display: block;
    width: auto;
    height: auto;
    max-width: 100%;
}

/* ========== MENU DESKTOP - FONTE MENOR E SOMBRA MAIS RESSALTADA ========== */
.main-nav {
    flex: 1;
}

.main-menu {
    display: flex;
    list-style: none;
    justify-content: flex-end;
    gap: 8px;
    margin: 0;
    padding: 0;
}

.main-menu li {
    position: relative;
}

.main-menu a {
    display: block;
    padding: 10px 18px;
    color: #ffffff;
    text-decoration: none;
    font-family: 'Montserrat', 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 17px;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    white-space: nowrap;
    background: #5BA3D9; 
    position: relative;
    box-shadow: 0 2px 5px rgba(0,0,0,0.15);
    border-radius: 10px;
}

/* Efeito de linha embaixo */
.main-menu a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 3px;
    background: #ffffff;
    transition: all 0.3s ease;
    transform: translateX(-50%);
    border-radius: 3px;
}

.main-menu a:hover::after {
    width: calc(100% - 36px);
}

/* Remove o background hover e melhora a sombra no hover */
.main-menu a:hover {
    background: #4A90E2;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    transform: translateY(-1px);
}

/* Submenu */
.sub-menu {
    position: absolute;
    top: 100%;
    left: 0;
    background: #87CEEB;
    min-width: 220px;
    list-style: none;
    padding: 10px 0;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    z-index: 100;
    border-radius: 10px;
}

.main-menu li:hover > .sub-menu {
    opacity: 1;
    visibility: visible;
}

.sub-menu a {
    white-space: nowrap;
    padding: 10px 24px;
    font-size: 15px;
    font-weight: 600;
    font-family: 'Montserrat', 'Poppins', sans-serif;
    box-shadow: none;
    background: transparent;
    border-radius: 0;
    color: #ffffff;
}

.sub-menu a::after {
    display: none;
}

/* ========== HAMBURGUER ========== */
.hamburger {
    display: none;
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 10px;
    z-index: 10001;
}

.hamburger-line {
    display: block;
    width: 28px;
    height: 3px;
    background: #ffffff;
    margin: 5px 0;
    transition: 0.3s;
}

/* ========== RESPONSIVO ========== */
@media (max-width: 991px) {
    .site-header {
        padding: 0;
    }
    
    .hamburger {
        display: block;
    }
    
    .main-nav {
        position: fixed;
        top: 0;
        right: -100%;
        width: 100%;
        height: 100vh;
        background: #87CEEB;
        z-index: 10000;
        transition: right 0.4s ease-in-out;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    body.menu-open .main-nav {
        right: 0;
    }
    
    .main-menu {
        flex-direction: column;
        text-align: center;
        gap: 15px;
        width: 100%;
        padding: 20px;
    }
    
    .main-menu a {
        font-size: 24px;
        padding: 12px 25px;
        white-space: normal;
        font-family: 'Montserrat', 'Poppins', sans-serif;
        font-weight: 800;
        background: #5BA3D9;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        border-radius: 12px;
        color: #ffffff;
    }
    
    .main-menu a::after {
        height: 3px;
        background: #ffffff;
    }
    
    .main-menu a:hover::after {
        width: calc(100% - 50px);
    }
    
    .main-menu a:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.2);
    }
    
    .sub-menu {
        position: static;
        opacity: 1;
        visibility: visible;
        box-shadow: none;
        padding-left: 20px;
        background: transparent;
        width: 100%;
        border-radius: 0;
    }
    
    .sub-menu a {
        font-size: 20px;
        font-weight: 600;
        box-shadow: none;
        background: transparent;
        color: #ffffff;
    }
    
    /* Animação do hambúrguer */
    body.menu-open .hamburger-line:nth-child(1) {
        transform: rotate(45deg) translate(5px, 6px);
    }
    
    body.menu-open .hamburger-line:nth-child(2) {
        opacity: 0;
    }
    
    body.menu-open .hamburger-line:nth-child(3) {
        transform: rotate(-45deg) translate(5px, -6px);
    }
    
    body.menu-open {
        overflow: hidden;
    }
}

@media (max-width: 480px) {
    .main-menu a {
        font-size: 20px;
        padding: 10px 20px;
        font-weight: 800;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }
    
    .main-menu a:hover::after {
        width: calc(100% - 40px);
    }
    
    .sub-menu a {
        font-size: 18px;
    }
}

@media (min-width: 992px) {
    .hamburger {
        display: none !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger-btn');
    const body = document.body;
    
    if (hamburger) {
        hamburger.addEventListener('click', function(e) {
            e.stopPropagation();
            body.classList.toggle('menu-open');
            const isOpen = body.classList.contains('menu-open');
            hamburger.setAttribute('aria-expanded', isOpen);
        });
    }
    
    // Fechar menu ao clicar em qualquer link
    const menuLinks = document.querySelectorAll('#main-nav a');
    menuLinks.forEach(link => {
        link.addEventListener('click', function() {
            body.classList.remove('menu-open');
            if (hamburger) {
                hamburger.setAttribute('aria-expanded', 'false');
            }
        });
    });
    
    // Fechar menu ao clicar fora
    document.addEventListener('click', function(e) {
        if (body.classList.contains('menu-open')) {
            if (!e.target.closest('.main-nav') && !e.target.closest('.hamburger')) {
                body.classList.remove('menu-open');
                if (hamburger) {
                    hamburger.setAttribute('aria-expanded', 'false');
                }
            }
        }
    });
});
</script>