// ===== FUNÇÕES GLOBAIS =====
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM carregado - Inicializando...');
    
    // ===== MENU MOBILE =====
    iniciarMenuMobile();
    
    // ===== NEWSLETTER =====
    iniciarNewsletter();
});

// Função simplificada do menu mobile
function iniciarMenuMobile() {
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu = document.getElementById('nav-menu');
    
    // Verificar se os elementos existem
    if (!menuToggle) {
        console.log('❌ Botão menu-toggle não encontrado');
        return;
    }
    
    if (!navMenu) {
        console.log('❌ Menu nav-menu não encontrado');
        return;
    }
    
    console.log('✅ Menu mobile encontrado, adicionando evento...');
    
    // Adicionar evento de clique
    menuToggle.onclick = function() {
        console.log('Menu clicado!');
        
        // Alternar classe active
        if (navMenu.classList.contains('active')) {
            navMenu.classList.remove('active');
            document.body.style.overflow = 'auto';
            console.log('Menu fechado');
        } else {
            navMenu.classList.add('active');
            document.body.style.overflow = 'hidden';
            console.log('Menu aberto');
        }
    };
    
    // Fechar menu ao clicar em links
    const links = navMenu.querySelectorAll('a');
    for (let i = 0; i < links.length; i++) {
        links[i].onclick = function() {
            if (window.innerWidth <= 768) {
                navMenu.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        };
    }
    
    // Fechar menu ao redimensionar para desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            navMenu.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });
}

// Função da newsletter
function iniciarNewsletter() {
    const form = document.getElementById('newsletter-form');
    
    if (!form) {
        console.log('❌ Formulário newsletter não encontrado');
        return;
    }
    
    console.log('✅ Newsletter encontrada');
    
    form.onsubmit = function(e) {
        e.preventDefault();
        
        const email = this.querySelector('input[type="email"]').value;
        
        if (email && email.includes('@') && email.includes('.')) {
            alert('✓ Inscrição realizada com sucesso!');
            this.reset();
        } else {
            alert('✗ Por favor, digite um e-mail válido.');
        }
    };
}

console.log('✅ Script carregado');