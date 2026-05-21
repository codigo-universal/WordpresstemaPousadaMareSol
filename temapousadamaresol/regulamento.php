<?php
/*
Template Name: Diferenciais e Regulamentos
Description: Template com menu sanfona para regulamentos de marcenaria
*/
?>

<?php get_header(); ?>

<div class="regulations-container">
    <div class="regulations-header">
        <h2>Regulamentos</h2>
        <p>Sejam bem vindo a nossa pousada.</p>
    </div>

    <div class="accordion">
        <div class="accordion-item">
            <button class="accordion-header">
                <span>01. Check-in e Check-out</span>
                <i class="icon-arrow"></i>
            </button>
            <div class="accordion-content">
                <p>✓ Check-in a partir das 14:00 e check-out até as 12:00.<br>
                ✓ O check-out será às 12:00 independente da hora de entrada.<br>
                ✓ A chave do quarto é de responsabilidade do hóspede, em caso de perda será cobrada a taxa referente ao serviço de chaveiro.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">
                <span>02. Política de Cancelamento e Pagamento</span>
                <i class="icon-arrow"></i>
            </button>
            <div class="accordion-content">
                <p>✓ Tire todas as dúvidas na hora da hospedagem. Não fazemos devolução de dinheiro e não cancelamos hospedagem.<br>
                ✓ Reservas antecipadas somente com pagamento parcial de pelo menos 50% (cinquenta por cento), ou pagamento total do valor da(s) diária(s) de hospedagem.<br>
                ✓ Não aceitamos CHEQUES.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">
                <span>03. Normas e Condutas</span>
                <i class="icon-arrow"></i>
            </button>
            <div class="accordion-content">
                <p>✓ Não guardamos pertences na geladeira (exceto mamadeiras e medicamentos).<br>
                ✓ É proibido jogar bola ou andar de skate/patins/bicicletas nas dependências da pousada.<br>
                ✓ O funcionamento e conservação dos aparelhos e utensílios é de inteira responsabilidade dos hóspedes (cabível de ressarcimento).<br>
                ✓ É proibido fumar neste local.</p>
            </div>
        </div>

        <div class="accordion-item">
            <button class="accordion-header">
                <span>04. Segurança e Estacionamento</span>
                <i class="icon-arrow"></i>
            </button>
            <div class="accordion-content">
                <p>✓ Para sua segurança, todas as dependências externas da pousada são monitoradas.<br>
                ✓ Demais direitos e normas em anexo, e também nas leis que regem os direitos/deveres vigentes no Estado.<br>
                ✓ Não temos estacionamento próprio.</p>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --azul-claro: #BAE6FD;
        --preto-suave: #1a1a1a;
        --cinza-claro: #f4f4f4;
    }

    .regulations-container {
        max-width: 900px;
        margin: 60px auto;
        padding: 0 20px;
        font-family: 'Segoe UI', system-ui, sans-serif;
    }

    .regulations-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .regulations-header h2 {
        font-size: 32px;
        color: var(--preto-suave);
        text-transform: uppercase;
    }

    /* Estilos do Accordion */
    .accordion {
        border-top: 1px solid #ddd;
    }

    .accordion-item {
        border-bottom: 1px solid #ddd;
    }

    .accordion-header {
        width: 100%;
        padding: 25px 15px;
        background: none;
        border: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        outline: none;
        transition: background 0.3s ease;
    }

    .accordion-header:hover {
        background-color: var(--cinza-claro);
    }

    .accordion-header span {
        font-size: 18px;
        font-weight: 600;
        color: var(--preto-suave);
    }

    .icon-arrow::before {
        content: '\25BC';
        font-size: 14px;
        transition: transform 0.3s ease;
        display: inline-block;
    }

    .accordion-item.active .icon-arrow::before {
        transform: rotate(180deg);
    }

    .accordion-item.active .accordion-header {
        background-color: var(--azul-claro);
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background-color: #fff;
    }

    .accordion-content p {
        padding: 20px 15px;
        line-height: 1.8;
        color: #444;
        margin: 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const accordionHeaders = document.querySelectorAll('.accordion-header');

        accordionHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const item = this.parentNode;
                const content = this.nextElementSibling;

                // Fecha outros itens (opcional - remova se quiser abrir vários ao mesmo tempo)
                document.querySelectorAll('.accordion-item').forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('.accordion-content').style.maxHeight = null;
                    }
                });

                // Toggle do item atual
                item.classList.toggle('active');
                
                if (item.classList.contains('active')) {
                    content.style.maxHeight = content.scrollHeight + "px";
                } else {
                    content.style.maxHeight = null;
                }
            });
        });
    });
</script>

<?php get_footer(); ?>