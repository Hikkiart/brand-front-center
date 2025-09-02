<?php
/**
 * Plugin Name:       Brand Center Editor Kothe
 * Plugin URI:        # Insira o link para a página do plugin, se houver
 * Description:       Editor de peças visuais para a intranet Kothe, permitindo a criação de templates e personalização de textos para geração de imagens PNG.
 * Version:           1.1.0
 * Author:            Attila Martins
 * Author URI:        # Insira o link do autor, se houver
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bcek
 * Domain Path:       /languages
 */

// Medida de segurança: Se este arquivo for chamado diretamente, aborte a execução.
if ( ! defined( 'WPINC' ) ) {
    die;
}

// Define constantes globais do plugin para fácil acesso e manutenção
define( 'BCEK_VERSION', '1.7.1' );
define( 'BCEK_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BCEK_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BCEK_PLUGIN_FILE', __FILE__ );

/**
 * A classe principal do plugin.
 * Responsável por carregar dependências, definir hooks e iniciar o plugin.
 */
final class Brand_Center_Editor_Kothe {

    /**
     * Instância única da classe (Padrão Singleton).
     * @var Brand_Center_Editor_Kothe
     */
    private static $instance = null;

    /**
     * Garante que apenas uma instância da classe seja criada.
     * @return Brand_Center_Editor_Kothe - Instância da classe.
     */
    public static function get_instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Construtor da classe.
     * É privado para evitar a criação de múltiplas instâncias.
     * Define os hooks principais do plugin.
     */
    private function __construct() {
        $this->load_dependencies();
        $this->instantiate_classes();
        $this->add_hooks();
    }

    /**
     * Carrega os arquivos necessários do plugin.
     */
    private function load_dependencies() {
        // Funções de ativação e funções gerais
        require_once BCEK_PLUGIN_DIR . 'includes/bcek-debug.php';
        require_once BCEK_PLUGIN_DIR . 'includes/bcek-activation.php';
        require_once BCEK_PLUGIN_DIR . 'includes/bcek-functions.php';
        require_once BCEK_PLUGIN_DIR . 'includes/class-bcek-database.php';
        require_once BCEK_PLUGIN_DIR . 'includes/class-bcek-shortcodes.php';
        require_once BCEK_PLUGIN_DIR . 'includes/class-bcek-ajax.php';
        require_once BCEK_PLUGIN_DIR . 'includes/class-bcek-admin.php';
        require_once BCEK_PLUGIN_DIR . 'includes/class-bcek-image-generator.php';
        require_once BCEK_PLUGIN_DIR . 'includes/class-bcek-admin-ajax.php';

    }
    
    private function instantiate_classes() {
        new BCEK_Shortcodes();
        new BCEK_Ajax();
        new BCEK_Shortcodes();
        new BCEK_Ajax();
        new BCEK_Admin();
        new BCEK_Admin_Ajax();
    }

    /**
     * Adiciona os hooks do WordPress (actions e filters).
     */
    private function add_hooks() {
        // Hook de ativação
        register_activation_hook( BCEK_PLUGIN_FILE, 'bcek_activate_plugin' );

        // Hooks do painel de administração
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_enqueue_scripts_styles' ) );
    }

    /**
     * Adiciona as páginas de administração do plugin ao menu lateral do WordPress.
     * (Antiga função bcek_add_admin_menu)
     */
    public function add_admin_menu() {
        add_menu_page(
            __( 'Brand Center Kothe', 'bcek' ),
            __( 'Brand Center Kothe', 'bcek' ),
            'manage_options',
            'brand-center-kothe-dashboard',
            'bcek_render_admin_dashboard_page',
            'dashicons-art',
            25
        );

        add_submenu_page(
            'brand-center-kothe-dashboard',
            __( 'Templates', 'bcek' ),
            __( 'Templates', 'bcek' ),
            'manage_options',
            'brand-center-kothe-templates',
            'bcek_render_admin_templates_page'
        );

        add_submenu_page(
            'brand-center-kothe-dashboard',
            __( 'Adicionar Novo Template', 'bcek' ),
            __( 'Adicionar Novo', 'bcek' ),
            'manage_options',
            'brand-center-kothe-add-new',
            'bcek_render_admin_add_edit_template_page'
        );
    }

    /**
     * Enfileira (carrega) scripts e estilos CSS para o painel de administração.
     * (Antiga função bcek_admin_enqueue_scripts_styles)
     * @param string $hook_suffix O sufixo da página de admin atual.
     */
    public function admin_enqueue_scripts_styles( $hook_suffix ) {
        $is_bcek_page = false;
        if ( is_string( $hook_suffix ) && strpos( $hook_suffix, 'brand-center-kothe' ) !== false ) {
            $is_bcek_page = true;
        }
        if ( isset( $_GET['page'] ) && in_array( $_GET['page'], ['brand-center-kothe-dashboard', 'brand-center-kothe-templates', 'brand-center-kothe-add-new'] ) ) {
            $is_bcek_page = true;
        }

        if ( ! $is_bcek_page ) {
            return;
        }

        wp_enqueue_style( 'bcek-admin-style', BCEK_PLUGIN_URL . 'assets/css/bcek-admin-style.css', array(), BCEK_VERSION );
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'bcek-admin-script', BCEK_PLUGIN_URL . 'assets/js/bcek-admin-script.js', array( 'jquery', 'wp-color-picker' ), BCEK_VERSION, true );
        wp_enqueue_media();
    }
}

/**
 * Função para iniciar o plugin.
 */
function bcek_run_plugin() {
    return Brand_Center_Editor_Kothe::get_instance();
}
bcek_run_plugin();