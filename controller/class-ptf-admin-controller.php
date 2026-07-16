<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class PTF_Admin_Controller {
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
        if ( ! current_user_can( 'manage_woocommerce' ) ) return;

        if ( isset( $_POST['submit_ptf'] ) ) {
            $this->handle_save();
        }

        $mappings = PTF_Settings::get_mappings();
        $gateways = ( class_exists( 'WooCommerce' ) && WC()->payment_gateways() ) ? WC()->payment_gateways()->payment_gateways() : [];
        
        require_once plugin_dir_path( dirname( __FILE__ ) ) . 'view/admin-page.php';
    }

    private function handle_save() {
        if ( ! isset( $_POST['ptf_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ptf_nonce'] ) ), 'ptf_save_settings' ) ) {
            return;
        }

        $new_mappings = [];
        $tags         = ( isset( $_POST['tag'] ) && is_array( $_POST['tag'] ) ) ? wp_unslash( $_POST['tag'] ) : [];
        $gateways     = ( isset( $_POST['gateway'] ) && is_array( $_POST['gateway'] ) ) ? wp_unslash( $_POST['gateway'] ) : [];

        foreach ( $tags as $index => $tag ) {
            if ( ! empty( $tag ) && ! empty( $gateways[$index] ) && is_string( $tag ) && is_string( $gateways[$index] ) ) {
                $new_mappings[] = [
                    'tag'     => sanitize_text_field( $tag ),
                    'gateway' => sanitize_key( $gateways[$index] )
                ];
            }
        }

        PTF_Settings::save_mappings( $new_mappings );
        echo '<div class="updated"><p>Configurações salvas.</p></div>';
    }
}