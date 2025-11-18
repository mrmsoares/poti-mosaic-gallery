/**
 * Poti Mosaic Gallery - JavaScript Admin
 * Funcionalidades para o painel administrativo
 */

(function($) {
    'use strict';

    $(document).ready(function() {

        /**
         * Media Uploader para seleção de imagens
         */
        if ($('.poti-gallery-add-images').length > 0) {
            var mediaUploader;

            $('.poti-gallery-add-images').on('click', function(e) {
                e.preventDefault();

                // Se o uploader já existe, reabrir
                if (mediaUploader) {
                    mediaUploader.open();
                    return;
                }

                // Criar novo media uploader
                mediaUploader = wp.media({
                    title: 'Selecionar Imagens para Galeria',
                    button: {
                        text: 'Adicionar à Galeria'
                    },
                    multiple: true,
                    library: {
                        type: 'image'
                    }
                });

                // Quando as imagens são selecionadas
                mediaUploader.on('select', function() {
                    var attachments = mediaUploader.state().get('selection').toJSON();
                    var ids = [];

                    attachments.forEach(function(attachment) {
                        ids.push(attachment.id);
                    });

                    // Adicionar IDs ao campo
                    var currentIds = $('#poti-gallery-ids').val();
                    var newIds = currentIds ? currentIds + ',' + ids.join(',') : ids.join(',');
                    $('#poti-gallery-ids').val(newIds);

                    // Atualizar preview
                    updateGalleryPreview(attachments);
                });

                mediaUploader.open();
            });
        }

        /**
         * Atualizar preview da galeria
         */
        function updateGalleryPreview(attachments) {
            var preview = $('.poti-gallery-preview');

            if (preview.length === 0) {
                preview = $('<div class="poti-gallery-preview"></div>');
                $('.poti-gallery-add-images').after(preview);
            }

            attachments.forEach(function(attachment) {
                var img = $('<div class="poti-gallery-preview-item">')
                    .append($('<img>').attr('src', attachment.sizes.thumbnail.url))
                    .append($('<button class="poti-remove-image" data-id="' + attachment.id + '">×</button>'));

                preview.append(img);
            });
        }

        /**
         * Remover imagem da galeria
         */
        $(document).on('click', '.poti-remove-image', function(e) {
            e.preventDefault();

            var imageId = $(this).data('id');
            var idsField = $('#poti-gallery-ids');
            var currentIds = idsField.val().split(',');

            // Remover o ID
            currentIds = currentIds.filter(function(id) {
                return parseInt(id) !== parseInt(imageId);
            });

            idsField.val(currentIds.join(','));
            $(this).parent().remove();
        });

        /**
         * Validação do formulário de configurações
         */
        $('form[action="options.php"]').on('submit', function(e) {
            var columns = $('input[name="poti_gallery_settings[columns]"]').val();
            var gap = $('input[name="poti_gallery_settings[gap]"]').val();

            if (columns < 1 || columns > 6) {
                alert('O número de colunas deve estar entre 1 e 6.');
                e.preventDefault();
                return false;
            }

            if (gap < 0 || gap > 50) {
                alert('O espaçamento deve estar entre 0 e 50 pixels.');
                e.preventDefault();
                return false;
            }
        });

        /**
         * Preview em tempo real das configurações
         */
        var previewTimeout;

        $('input[name="poti_gallery_settings[columns]"], input[name="poti_gallery_settings[gap]"]').on('input', function() {
            clearTimeout(previewTimeout);

            previewTimeout = setTimeout(function() {
                updatePreview();
            }, 500);
        });

        function updatePreview() {
            var columns = $('input[name="poti_gallery_settings[columns]"]').val();
            var gap = $('input[name="poti_gallery_settings[gap]"]').val();

            // Atualizar preview se existir
            if ($('.poti-settings-preview').length > 0) {
                $('.poti-settings-preview').css({
                    'grid-template-columns': 'repeat(' + columns + ', 1fr)',
                    'gap': gap + 'px'
                });
            }
        }

        /**
         * Copiar shortcode ao clicar
         */
        $(document).on('click', '.poti-gallery-usage code', function() {
            var $temp = $('<input>');
            $('body').append($temp);
            $temp.val($(this).text()).select();
            document.execCommand('copy');
            $temp.remove();

            // Feedback visual
            var originalText = $(this).text();
            $(this).text('Copiado!');

            setTimeout(() => {
                $(this).text(originalText);
            }, 1000);
        });

        /**
         * Tabs para diferentes seções (se necessário)
         */
        $('.poti-gallery-tabs .nav-tab').on('click', function(e) {
            e.preventDefault();

            var target = $(this).data('tab');

            $('.poti-gallery-tabs .nav-tab').removeClass('nav-tab-active');
            $(this).addClass('nav-tab-active');

            $('.poti-gallery-tab-content').hide();
            $('#' + target).show();
        });

        /**
         * Sortable para reordenar imagens
         */
        if ($.fn.sortable && $('.poti-gallery-preview').length > 0) {
            $('.poti-gallery-preview').sortable({
                items: '.poti-gallery-preview-item',
                cursor: 'move',
                opacity: 0.7,
                update: function() {
                    var ids = [];
                    $(this).find('.poti-remove-image').each(function() {
                        ids.push($(this).data('id'));
                    });
                    $('#poti-gallery-ids').val(ids.join(','));
                }
            });
        }
    });

})(jQuery);
