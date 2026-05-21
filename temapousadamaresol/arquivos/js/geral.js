// Mobile Menu Toggle
const menuToggle = document.getElementById('menuToggle');
const mainMenu = document.getElementById('mainMenu');
menuToggle.addEventListener('click', () => {
    mainMenu.classList.toggle('active');
});

// Update Footer Year
document.getElementById('currentYear').textContent = new Date().getFullYear();

// Simple form submission simulation (for demo)
document.querySelectorAll('.btn[href="#"]').forEach(button => {
    button.addEventListener('click', function(e) {
        if(this.getAttribute('href') === '#') {
            e.preventDefault();
            alert('Funcionalidade de reserva ou "Saiba Mais" ativada. Em um site real, isso levaria a um formulário ou página de detalhes.');
        }
    });
});

// WhatsApp link enhancement to prompt for name
document.querySelectorAll('a[href*="wa.me"]').forEach(link => {
    link.addEventListener('click', function(e) {
        // Check if the link already has a name in the message
        if (this.href.includes('Meu%20nome%20é%20') && this.href.endsWith('Meu%20nome%20é%20')) {
            e.preventDefault();
            const userName = prompt('Por favor, digite seu nome:');
            if (userName && userName.trim() !== '') {
                // Encode the name and update the link
                const encodedName = encodeURIComponent(userName.trim());
                const newHref = this.href + encodedName;
                window.open(newHref, '_blank');
            }
        }
    });
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.desktop-menu a').forEach(link => {
    link.addEventListener('click', () => {
        mainMenu.classList.remove('active');
    });
});

// Add smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        if(this.getAttribute('href') === '#') return;
        
        e.preventDefault();
        const targetId = this.getAttribute('href');
        if(targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if(targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        }
    });
});