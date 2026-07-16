<?php
namespace Luw\WcPaymentTagFilter\Controller;

use Luw\WcPaymentTagFilter\Model\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AdminController {
    public function init() {
        add_action( 'admin_menu', [ $this, 'add_menu_page' ] );
    }

    public function add_menu_page() {
        add_submenu_page(
            'woocommerce',
            'Filtro de Pagamentos',
            'Filtro de Pagamentos',
            'manage_woocommerce',
            'wc-ptf-settings',
            [ $this, 'render_page' ]
        );
    }

    public function render_page() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            return;
        }

        if ( isset( $_POST['submit_ptf'] ) ) {
            $this->handle_save();
        }

        $mappings = Settings::get_mappings();
        $gateways = ( class_exists( '\WooCommerce' ) && WC()->payment_gateways() ) ? WC()->payment_gateways()->payment_gateways() : [];
        
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'view/admin-page.php';
    }

    private function handle_save() {
        if ( ! isset( $_POST['ptf_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ptf_nonce'] ) ), 'ptf_save_settings' ) ) {
            return;
        }

        $new_mappings  = [];
        $tags          = ( isset( $_POST['tag'] ) && is_array( $_POST['tag'] ) ) ? wp_unslash( $_POST['tag'] ) : [];
        $gateways_post = ( isset( $_POST['gateways'] ) && is_array( $_POST['gateways'] ) ) ? wp_unslash( $_POST['gateways'] ) : [];

        foreach ( $tags as $index => $tag ) {
            if ( empty( $tag ) || ! is_string( $tag ) ) {
                continue;
            }

            $sanitized_tag      = sanitize_text_field( $tag );
            $sanitized_gateways = [];

            if ( isset( $gateways_post[$index] ) && is_array( $gateways_post[$index] ) ) {
                foreach ( $gateways_post[$index] as $gw ) {
                    if ( is_string( $gw ) && ! empty( $gw ) ) {
                        $sanitized_gateways[] = sanitize_key( $gw );
                    }
                }
            }

            if ( ! empty( $sanitized_gateways ) ) {
                $new_mappings[] = [
                    'tag'      => $sanitized_tag,
                    'gateways' => $sanitized_gateways
                ];
            }
        }

        Settings::save_mappings( $new_mappings );
        echo '<div class="updated"><p>Configurações salvas.</p></div>';
    }
}