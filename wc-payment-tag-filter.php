<?php
/**
 * Plugin Name: WooCommerce Payment Tag Filter
 * Version: 1.0.0
 */

namespace Luw\WcPaymentTagFilter;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'plugins_loaded', __NAMESPACE__ . '\init_plugin' );

function init_plugin() {
    if ( ! class_exists( '\WooCommerce' ) ) {
        return;
    }

    require_once plugin_dir_path( __FILE__ ) . 'model/class-ptf-settings.php';
    require_once plugin_dir_path( __FILE__ ) . 'controller/class-ptf-admin-controller.php';
    require_once plugin_dir_path( __FILE__ ) . 'controller/class-ptf-checkout-controller.php';

    $admin_controller = new Controller\AdminController();
    $admin_controller->init();

    $checkout_controller = new Controller\CheckoutController();
    $checkout_controller->init();
}