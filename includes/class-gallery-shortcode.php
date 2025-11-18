<?php
/**
 * Classe para gerenciar o shortcode da galeria
 */

if (!defined('ABSPATH')) {
    exit;
}

class Poti_Gallery_Shortcode {

    /**
     * Renderiza o shortcode da galeria
     */
    public static function render($atts) {
        $atts = shortcode_atts(array(
            'ids' => '',
            'columns' => 3,
            'gap' => 15,
            'orderby' => 'post__in',
            'order' => 'ASC',
            'size' => 'medium',
            'link' => 'file',
            'animation' => 'fade',
            'lightbox' => 'true'
        ), $atts, 'poti_gallery');

        // Validar IDs
        if (empty($atts['ids'])) {
            return '<p>' . __('Nenhuma imagem selecionada para a galeria.', 'poti-mosaic-gallery') . '</p>';
        }

        // Processar IDs
        $ids = array_map('intval', explode(',', $atts['ids']));

        // Query de imagens
        $query_args = array(
            'post_type' => 'attachment',
            'post_status' => 'inherit',
            'post__in' => $ids,
            'posts_per_page' => -1,
            'orderby' => $atts['orderby'],
            'order' => $atts['order']
        );

        $images = get_posts($query_args);

        if (empty($images)) {
            return '<p>' . __('Nenhuma imagem encontrada.', 'poti-mosaic-gallery') . '</p>';
        }

        // Gerar HTML
        ob_start();
        ?>
        <div class="poti-mosaic-gallery"
             data-columns="<?php echo esc_attr($atts['columns']); ?>"
             data-gap="<?php echo esc_attr($atts['gap']); ?>"
             data-animation="<?php echo esc_attr($atts['animation']); ?>"
             data-lightbox="<?php echo esc_attr($atts['lightbox']); ?>">

            <?php foreach ($images as $image) :
                $image_url = wp_get_attachment_image_url($image->ID, $atts['size']);
                $full_url = wp_get_attachment_image_url($image->ID, 'full');
                $alt = get_post_meta($image->ID, '_wp_attachment_image_alt', true);
                $caption = wp_get_attachment_caption($image->ID);
                $title = get_the_title($image->ID);
            ?>
                <div class="poti-gallery-item" data-animation="<?php echo esc_attr($atts['animation']); ?>">
                    <div class="poti-gallery-item-inner">
                        <?php if ($atts['lightbox'] === 'true') : ?>
                            <a href="<?php echo esc_url($full_url); ?>"
                               class="poti-gallery-link"
                               data-caption="<?php echo esc_attr($caption); ?>"
                               data-title="<?php echo esc_attr($title); ?>">
                        <?php endif; ?>

                        <img src="<?php echo esc_url($image_url); ?>"
                             alt="<?php echo esc_attr($alt); ?>"
                             loading="lazy"
                             class="poti-gallery-image">

                        <?php if ($atts['lightbox'] === 'true') : ?>
                            <div class="poti-gallery-overlay">
                                <span class="poti-gallery-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        <line x1="11" y1="8" x2="11" y2="14"></line>
                                        <line x1="8" y1="11" x2="14" y2="11"></line>
                                    </svg>
                                </span>
                            </div>
                            </a>
                        <?php endif; ?>

                        <?php if ($caption) : ?>
                            <div class="poti-gallery-caption">
                                <?php echo esc_html($caption); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($atts['lightbox'] === 'true') : ?>
            <div class="poti-lightbox" id="poti-lightbox">
                <div class="poti-lightbox-overlay"></div>
                <div class="poti-lightbox-content">
                    <button class="poti-lightbox-close">&times;</button>
                    <button class="poti-lightbox-prev">&#8249;</button>
                    <button class="poti-lightbox-next">&#8250;</button>
                    <img src="" alt="" class="poti-lightbox-image">
                    <div class="poti-lightbox-caption"></div>
                </div>
            </div>
        <?php endif; ?>

        <?php
        return ob_get_clean();
    }
}
