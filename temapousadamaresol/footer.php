<!-- Footer Melhorado -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Sobre a Loja -->
            <div class="footer-col">
                <h4>Sobre Nós</h4>
                <p>Venha curtir seus melhores momentos na Pousada Mar e Sol bem próximo ao mar..</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook">📘</a>
                    <a href="#" aria-label="Instagram">📷</a>
                    <a href="https://wa.me/<?php echo get_theme_mod('whatsapp_number', '5511999999999'); ?>" aria-label="WhatsApp" target="_blank">💬</a>
                    <a href="#" aria-label="YouTube">▶️</a>
                </div>
            </div>
            
            <!-- Links Úteis -->
            <div class="footer-col">
                <h4>Links Úteis</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo home_url('/'); ?>">📋 Pousada</a></li>
                    <li><a href="https://wa.me/5513974224604" target="_blank">📜 RESERVA ONLINE</a></li>
                    <li><a href="<?php echo home_url('/fotosdapousada'); ?>">🛍️ Fotos da Pousada</a></li>
                    <li><a href="<?php echo home_url('/regulamento'); ?>">📝 Regulamento</a></li>
                    <li><a href="<?php echo home_url('/localizacao'); ?>">📍 Localização</a></li>
                </ul>
            </div>
            
            <!-- Atendimento -->
            <div class="footer-col">
                <h4>Atendimento</h4>
                <ul class="footer-links">
                    <li><a href="https://wa.me/5513974224604" target="_blank">📧 Fale Conosco</a></li>
                </ul>
            </div>
            
            <!-- Contato e Pagamentos -->
            <div class="footer-col">
                <h4>Contato</h4>
                <div class="contato-info">
                    <i>📍</i>
                    <span>Rua Doze de Outubro, 9 Praia Grande - SP, 11704-670</span>
                </div>
                <div class="contato-info">
                    <i>📞</i>
                    <span>(13) 97422-4604</span>
                </div>
                <div class="contato-info">
                    <i>⏰</i>
                    <span>Em Breve</span>
                </div>
                <div class="contato-info">
                    <i>💬</i>
                    <span><a href="https://wa.me/<?php echo get_theme_mod('whatsapp_number', '5513974224604'); ?>" style="color: #25D366; text-decoration: none;">WhatsApp: (13) 97422-4604</a></span>
                </div>
                
                <h4 style="margin-top: 20px;">Formas de Pagamento</h4>
                <div class="pagamento-icones">
                    <span>💳 Visa</span>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> - Todos os direitos reservados.</p>
            <p style="margin-top: 10px;">Desenvolvido com ❤️ por <a href="#">Sua Equipe</a></p>
        </div>
    </div>
</footer>

<!-- WhatsApp Flutuante -->
<a href="https://wa.me/<?php echo get_theme_mod('whatsapp_number', '5513974224604'); ?>?text=Olá,%20gostaria%20de%20saber%20mais%20sobre%20a%20Pousada" 
   class="whatsapp-flutuante" 
   target="_blank">
    💬
</a>

<?php wp_footer(); ?>
</body>
</html>