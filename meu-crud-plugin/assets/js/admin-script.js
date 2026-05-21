jQuery(document).ready(function($) {
    // Confirmação para deleção
    $('.button-link-delete').on('click', function(e) {
        if (!confirm('Tem certeza que deseja deletar este item? Esta ação não pode ser desfeita.')) {
            e.preventDefault();
        }
    });
    
    // Validação de formulário
    $('form').on('submit', function(e) {
        var descricao = $('#descricao').val().trim();
        var categoria = $('#categoria').val().trim();
        
        if (descricao === '') {
            alert('Por favor, preencha a descrição.');
            e.preventDefault();
            return false;
        }
        
        if (categoria === '') {
            alert('Por favor, preencha a categoria.');
            e.preventDefault();
            return false;
        }
        
        return true;
    });
    
    // Preview de imagem
    $('#imagem').on('change', function() {
        var file = this.files[0];
        var container = $(this).closest('td').find('.image-preview-container');
        
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                container.empty();
                var preview = $('<img>').attr('src', e.target.result).css({
                    'max-width': '150px',
                    'max-height': '150px',
                    'margin-top': '10px',
                    'border': '1px solid #ddd',
                    'padding': '5px',
                    'border-radius': '4px'
                });
                
                var removeBtn = $('<button>')
                    .attr('type', 'button')
                    .text('Remover preview')
                    .css({
                        'display': 'block',
                        'margin-top': '5px',
                        'font-size': '12px'
                    })
                    .on('click', function() {
                        $('#imagem').val('');
                        container.empty();
                    });
                
                container.append(preview);
                container.append(removeBtn);
            };
            reader.readAsDataURL(file);
        } else {
            container.empty();
        }
    });
});