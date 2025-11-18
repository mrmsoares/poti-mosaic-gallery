<?php
/**
 * Classe para gerenciar as configurações do plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

class Poti_Gallery_Settings {

    /**
     * Construtor
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    /**
     * Adiciona página de configurações
     */
    public function add_settings_page() {
        add_options_page(
            __('Configurações Poti Gallery', 'poti-mosaic-gallery'),
            __('Poti Gallery', 'poti-mosaic-gallery'),
            'manage_options',
            'poti-gallery-settings',
            array($this, 'render_settings_page')
        );
    }

    /**
     * Registra as configurações
     */
    public function register_settings() {
        register_setting(
            'poti_gallery_settings_group',
            'poti_gallery_settings',
            array($this, 'sanitize_settings')
        );

        add_settings_section(
            'poti_gallery_main_section',
            __('Configurações Gerais', 'poti-mosaic-gallery'),
            array($this, 'render_section_description'),
            'poti-gallery-settings'
        );

        // Colunas
        add_settings_field(
            'columns',
            __('Colunas Padrão', 'poti-mosaic-gallery'),
            array($this, 'render_columns_field'),
            'poti-gallery-settings',
            'poti_gallery_main_section'
        );

        // Espaçamento
        add_settings_field(
            'gap',
            __('Espaçamento (px)', 'poti-mosaic-gallery'),
            array($this, 'render_gap_field'),
            'poti-gallery-settings',
            'poti_gallery_main_section'
        );

        // Lightbox
        add_settings_field(
            'lightbox',
            __('Ativar Lightbox', 'poti-mosaic-gallery'),
            array($this, 'render_lightbox_field'),
            'poti-gallery-settings',
            'poti_gallery_main_section'
        );

        // Lazy Load
        add_settings_field(
            'lazy_load',
            __('Lazy Load', 'poti-mosaic-gallery'),
            array($this, 'render_lazy_load_field'),
            'poti-gallery-settings',
            'poti_gallery_main_section'
        );

        // Animação
        add_settings_field(
            'animation',
            __('Tipo de Animação', 'poti-mosaic-gallery'),
            array($this, 'render_animation_field'),
            'poti-gallery-settings',
            'poti_gallery_main_section'
        );
    }

    /**
     * Renderiza a descrição da seção
     */
    public function render_section_description() {
        echo '<p>' . __('Configure as opções padrão para suas galerias.', 'poti-mosaic-gallery') . '</p>';
    }

    /**
     * Renderiza o campo de colunas
     */
    public function render_columns_field() {
        $options = get_option('poti_gallery_settings');
        $value = isset($options['columns']) ? $options['columns'] : 3;
        ?>
        <input type="number" name="poti_gallery_settings[columns]" value="<?php echo esc_attr($value); ?>" min="1" max="6" />
        <p class="description"><?php _e('Número de colunas padrão (1-6)', 'poti-mosaic-gallery'); ?></p>
        <?php
    }

    /**
     * Renderiza o campo de espaçamento
     */
    public function render_gap_field() {
        $options = get_option('poti_gallery_settings');
        $value = isset($options['gap']) ? $options['gap'] : 15;
        ?>
        <input type="number" name="poti_gallery_settings[gap]" value="<?php echo esc_attr($value); ?>" min="0" max="50" />
        <p class="description"><?php _e('Espaçamento entre as imagens em pixels', 'poti-mosaic-gallery'); ?></p>
        <?php
    }

    /**
     * Renderiza o campo de lightbox
     */
    public function render_lightbox_field() {
        $options = get_option('poti_gallery_settings');
        $value = isset($options['lightbox']) ? $options['lightbox'] : true;
        ?>
        <label>
            <input type="checkbox" name="poti_gallery_settings[lightbox]" value="1" <?php checked($value, true); ?> />
            <?php _e('Ativar lightbox ao clicar nas imagens', 'poti-mosaic-gallery'); ?>
        </label>
        <?php
    }

    /**
     * Renderiza o campo de lazy load
     */
    public function render_lazy_load_field() {
        $options = get_option('poti_gallery_settings');
        $value = isset($options['lazy_load']) ? $options['lazy_load'] : true;
        ?>
        <label>
            <input type="checkbox" name="poti_gallery_settings[lazy_load]" value="1" <?php checked($value, true); ?> />
            <?php _e('Carregar imagens sob demanda (melhora performance)', 'poti-mosaic-gallery'); ?>
        </label>
        <?php
    }

    /**
     * Renderiza o campo de animação
     */
    public function render_animation_field() {
        $options = get_option('poti_gallery_settings');
        $value = isset($options['animation']) ? $options['animation'] : 'fade';
        ?>
        <select name="poti_gallery_settings[animation]">
            <option value="none" <?php selected($value, 'none'); ?>><?php _e('Nenhuma', 'poti-mosaic-gallery'); ?></option>
            <option value="fade" <?php selected($value, 'fade'); ?>><?php _e('Fade', 'poti-mosaic-gallery'); ?></option>
            <option value="slide" <?php selected($value, 'slide'); ?>><?php _e('Slide', 'poti-mosaic-gallery'); ?></option>
            <option value="zoom" <?php selected($value, 'zoom'); ?>><?php _e('Zoom', 'poti-mosaic-gallery'); ?></option>
        </select>
        <p class="description"><?php _e('Efeito de animação ao carregar as imagens', 'poti-mosaic-gallery'); ?></p>
        <?php
    }

    /**
     * Sanitiza as configurações
     */
    public function sanitize_settings($input) {
        $sanitized = array();

        if (isset($input['columns'])) {
            $sanitized['columns'] = absint($input['columns']);
            $sanitized['columns'] = max(1, min(6, $sanitized['columns']));
        }

        if (isset($input['gap'])) {
            $sanitized['gap'] = absint($input['gap']);
            $sanitized['gap'] = max(0, min(50, $sanitized['gap']));
        }

        $sanitized['lightbox'] = isset($input['lightbox']) && $input['lightbox'] == '1';
        $sanitized['lazy_load'] = isset($input['lazy_load']) && $input['lazy_load'] == '1';

        if (isset($input['animation'])) {
            $allowed_animations = array('none', 'fade', 'slide', 'zoom');
            $sanitized['animation'] = in_array($input['animation'], $allowed_animations) ? $input['animation'] : 'fade';
        }

        return $sanitized;
    }

    /**
     * Renderiza a página de configurações
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('poti_gallery_settings_group');
                do_settings_sections('poti-gallery-settings');
                submit_button(__('Salvar Configurações', 'poti-mosaic-gallery'));
                ?>
            </form>

            <div class="poti-gallery-usage">
                <h2><?php _e('Como Usar', 'poti-mosaic-gallery'); ?></h2>
                <p><?php _e('Use o shortcode abaixo para adicionar uma galeria em qualquer página ou post:', 'poti-mosaic-gallery'); ?></p>
                <code>[poti_gallery ids="1,2,3,4,5"]</code>
                <p><?php _e('Parâmetros disponíveis:', 'poti-mosaic-gallery'); ?></p>
                <ul>
                    <li><strong>ids</strong>: <?php _e('IDs das imagens separados por vírgula', 'poti-mosaic-gallery'); ?></li>
                    <li><strong>columns</strong>: <?php _e('Número de colunas (padrão: 3)', 'poti-mosaic-gallery'); ?></li>
                    <li><strong>gap</strong>: <?php _e('Espaçamento em pixels (padrão: 15)', 'poti-mosaic-gallery'); ?></li>
                    <li><strong>size</strong>: <?php _e('Tamanho da imagem (thumbnail, medium, large, full)', 'poti-mosaic-gallery'); ?></li>
                    <li><strong>lightbox</strong>: <?php _e('Ativar lightbox (true/false)', 'poti-mosaic-gallery'); ?></li>
                    <li><strong>animation</strong>: <?php _e('Tipo de animação (none, fade, slide, zoom)', 'poti-mosaic-gallery'); ?></li>
                </ul>
                <p><?php _e('Exemplo completo:', 'poti-mosaic-gallery'); ?></p>
                <code>[poti_gallery ids="1,2,3,4" columns="4" gap="20" size="medium" lightbox="true" animation="fade"]</code>
            </div>
        </div>
        <?php
    }
}

// Inicializar a classe de configurações
new Poti_Gallery_Settings();
