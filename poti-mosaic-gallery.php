<?php
/**
 * Plugin Name: Poti Mosaic Gallery
 * Plugin URI: https://github.com/mrmsoares/poti-mosaic-gallery
 * Description: Galeria dinâmica de imagens com layout em mosaico responsivo
 * Version: 1.0.0
 * Author: MRM Soares
 * Author URI: https://github.com/mrmsoares
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: poti-mosaic-gallery
 * Domain Path: /languages
 */

// Impedir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes
define('POTI_GALLERY_VERSION', '1.0.0');
define('POTI_GALLERY_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('POTI_GALLERY_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Classe principal do plugin
 */
class Poti_Mosaic_Gallery {

    /**
     * Instância única do plugin
     */
    private static $instance = null;

    /**
     * Retorna a instância única do plugin
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Construtor privado para implementar Singleton
     */
    private function __construct() {
        $this->init_hooks();
        $this->load_dependencies();
    }

    /**
     * Inicializa os hooks do WordPress
     */
    private function init_hooks() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        add_action('init', array($this, 'register_shortcode'));
    }

    /**
     * Carrega as dependências do plugin
     */
    private function load_dependencies() {
        require_once POTI_GALLERY_PLUGIN_DIR . 'includes/class-gallery-shortcode.php';
        require_once POTI_GALLERY_PLUGIN_DIR . 'includes/class-gallery-settings.php';
    }

    /**
     * Registra os scripts e estilos do frontend
     */
    public function enqueue_scripts() {
        // CSS
        wp_enqueue_style(
            'poti-mosaic-gallery',
            POTI_GALLERY_PLUGIN_URL . 'assets/css/gallery.css',
            array(),
            POTI_GALLERY_VERSION
        );

        // JavaScript
        wp_enqueue_script(
            'poti-mosaic-gallery',
            POTI_GALLERY_PLUGIN_URL . 'assets/js/gallery.js',
            array('jquery'),
            POTI_GALLERY_VERSION,
            true
        );

        // Localizar script para AJAX
        wp_localize_script('poti-mosaic-gallery', 'potiGallery', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('poti_gallery_nonce')
        ));
    }

    /**
     * Registra os scripts do admin
     */
    public function admin_enqueue_scripts($hook) {
        wp_enqueue_media();

        wp_enqueue_style(
            'poti-mosaic-gallery-admin',
            POTI_GALLERY_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            POTI_GALLERY_VERSION
        );

        wp_enqueue_script(
            'poti-mosaic-gallery-admin',
            POTI_GALLERY_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            POTI_GALLERY_VERSION,
            true
        );
    }

    /**
     * Registra o shortcode
     */
    public function register_shortcode() {
        add_shortcode('poti_gallery', array('Poti_Gallery_Shortcode', 'render'));
    }
}

/**
 * Função de ativação do plugin
 */
function poti_gallery_activate() {
    // Criar opções padrão
    if (!get_option('poti_gallery_settings')) {
        $default_settings = array(
            'columns' => 3,
            'gap' => 15,
            'lightbox' => true,
            'lazy_load' => true,
            'animation' => 'fade'
        );
        add_option('poti_gallery_settings', $default_settings);
    }

    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'poti_gallery_activate');

/**
 * Função de desativação do plugin
 */
function poti_gallery_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'poti_gallery_deactivate');

/**
 * Inicializa o plugin
 */
function poti_mosaic_gallery_init() {
    return Poti_Mosaic_Gallery::get_instance();
}

// Iniciar o plugin
poti_mosaic_gallery_init();
