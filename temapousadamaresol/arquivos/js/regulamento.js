document.addEventListener('DOMContentLoaded', function() {
    const sanfonaHeaders = document.querySelectorAll('.sanfona-header');
    const expandAllBtn = document.getElementById('expandAll');
    const collapseAllBtn = document.getElementById('collapseAll');
    
    // Função para abrir um item da sanfona
    function openSanfonaItem(header) {
        const targetId = header.getAttribute('data-target');
        const content = document.getElementById(targetId);
        
        header.classList.add('active');
        content.classList.add('open');
        
        // Ajusta a altura máxima para o conteúdo
        content.style.maxHeight = content.scrollHeight + 'px';
    }
    
    // Função para fechar um item da sanfona
    function closeSanfonaItem(header) {
        const targetId = header.getAttribute('data-target');
        const content = document.getElementById(targetId);
        
        header.classList.remove('active');
        content.classList.remove('open');
        content.style.maxHeight = '0px';
    }
    
    // Função para alternar (abrir/fechar) um item da sanfona
    function toggleSanfonaItem(header) {
        if (header.classList.contains('active')) {
            closeSanfonaItem(header);
        } else {
            openSanfonaItem(header);
        }
    }
    
    // Adiciona evento de clique para cada cabeçalho da sanfona
    sanfonaHeaders.forEach(header => {
        header.addEventListener('click', function() {
            toggleSanfonaItem(this);
        });
    });
    
    // Botão para expandir todos os itens
    expandAllBtn.addEventListener('click', function() {
        sanfonaHeaders.forEach(header => {
            openSanfonaItem(header);
        });
    });
    
    // Botão para recolher todos os itens
    collapseAllBtn.addEventListener('click', function() {
        sanfonaHeaders.forEach(header => {
            closeSanfonaItem(header);
        });
    });
    
    // Abre o primeiro item por padrão
    if (sanfonaHeaders.length > 0) {
        openSanfonaItem(sanfonaHeaders[0]);
    }
    
    // Adiciona animação suave ao rolar a página
    const sanfonaItems = document.querySelectorAll('.sanfona-item');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    sanfonaItems.forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(item);
    });
});