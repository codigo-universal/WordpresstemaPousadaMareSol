// Dados da galeria baseados no conteúdo do site
const galeriadefotosFotos = [
	{
		id: 1,
		imagem: "https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas1.jpg"
	},
	{
		id: 2,
		imagem: "https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas2.jpg"
	},
	{
		id: 3,
		imagem: "https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas3.jpg"
	},
	{
		id: 4,
		imagem: "https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas4.jpg"
	},
	{
		id: 5,
		imagem: "https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas5.jpg"
	},
	{
		id: 6,
		imagem: "https://pousadamaresolpg.com.br/novosite/arquivosauxiliares/imagensdecorativas/fotosdecorativas6.jpg"
	}
];

// Função para inicializar a galeria
function galeriadefotosInicializar() {
	const galeriaGrid = document.getElementById('galeriaGrid');
	
	// Carregar todas as fotos
	galeriadefotosCarregarFotos();
	
	// Inicializar lightbox
	galeriadefotosInicializarLightbox();
}

// Função para carregar fotos na galeria
function galeriadefotosCarregarFotos() {
	const galeriaGrid = document.getElementById('galeriaGrid');
	galeriaGrid.innerHTML = '';
	
	galeriadefotosFotos.forEach(foto => {
		const item = document.createElement('div');
		item.className = 'galeriadefotos-item';
		item.setAttribute('data-id', foto.id);
		
		item.innerHTML = `
			<img src="${foto.imagem}" alt="Pousada Mar e Sol" class="galeriadefotos-img">
		`;
		
		// Adicionar evento de clique para abrir lightbox
		item.addEventListener('click', () => {
			galeriadefotosAbrirLightbox(foto.id);
		});
		
		galeriaGrid.appendChild(item);
	});
}

// Variáveis para controle do lightbox
let fotoAtualIndex = 0;

// Função para inicializar o lightbox
function galeriadefotosInicializarLightbox() {
	const lightbox = document.getElementById('lightbox');
	const fecharLightbox = document.getElementById('fecharLightbox');
	const anteriorBtn = document.getElementById('anteriorBtn');
	const proximoBtn = document.getElementById('proximoBtn');
	
	// Fechar lightbox ao clicar no botão X
	fecharLightbox.addEventListener('click', () => {
		lightbox.classList.remove('active');
	});
	
	// Fechar lightbox ao clicar fora da imagem
	lightbox.addEventListener('click', (e) => {
		if (e.target === lightbox) {
			lightbox.classList.remove('active');
		}
	});
	
	// Navegação entre fotos
	anteriorBtn.addEventListener('click', galeriadefotosFotoAnterior);
	proximoBtn.addEventListener('click', galeriadefotosProximaFoto);
	
	// Navegação por teclado
	document.addEventListener('keydown', (e) => {
		if (lightbox.classList.contains('active')) {
			if (e.key === 'Escape') {
				lightbox.classList.remove('active');
			} else if (e.key === 'ArrowLeft') {
				galeriadefotosFotoAnterior();
			} else if (e.key === 'ArrowRight') {
				galeriadefotosProximaFoto();
			}
		}
	});
}

// Função para abrir lightbox
function galeriadefotosAbrirLightbox(fotoId) {
	const lightbox = document.getElementById('lightbox');
	const lightboxImg = document.getElementById('lightboxImg');
	
	// Encontrar índice da foto clicada
	fotoAtualIndex = galeriadefotosFotos.findIndex(foto => foto.id === fotoId);
	
	// Atualizar lightbox com a foto clicada
	const foto = galeriadefotosFotos[fotoAtualIndex];
	lightboxImg.src = foto.imagem;
	lightboxImg.alt = "Pousada Mar e Sol";
	
	// Mostrar lightbox
	lightbox.classList.add('active');
}

// Função para ir para a foto anterior
function galeriadefotosFotoAnterior() {
	fotoAtualIndex = (fotoAtualIndex - 1 + galeriadefotosFotos.length) % galeriadefotosFotos.length;
	galeriadefotosAtualizarLightbox();
}

// Função para ir para a próxima foto
function galeriadefotosProximaFoto() {
	fotoAtualIndex = (fotoAtualIndex + 1) % galeriadefotosFotos.length;
	galeriadefotosAtualizarLightbox();
}

// Função para atualizar lightbox
function galeriadefotosAtualizarLightbox() {
	const lightboxImg = document.getElementById('lightboxImg');
	const foto = galeriadefotosFotos[fotoAtualIndex];
	lightboxImg.src = foto.imagem;
}

// Inicializar a galeria quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', galeriadefotosInicializar);