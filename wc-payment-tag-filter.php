<?php
/**
 * Plugin Name: WooCommerce Payment Tag Filter
 * Version: 1.0.0
 * Text Domain: wc-payment-tag-filter
 * Author:      Luw
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'plugins_loaded', 'init_wc_payment_tag_filter' );

function init_wc_payment_tag_filter() {
    if ( ! class_exists( 'WooCommerce' ) ) return;

    require_once plugin_dir_path( __FILE__ ) . 'model/class-ptf-settings.php';
    require_once plugin_dir_path( __FILE__ ) . 'controller/class-ptf-admin-controller.php';

    $admin_controller = new PTF_Admin_Controller();
    $admin_controller->init();
}