<?php
namespace Luw\WcPaymentTagFilter\Controller;

use Luw\WcPaymentTagFilter\Model\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CheckoutController {
    public function init() {
        add_filter( 'woocommerce_available_payment_gateways', [ $this, 'filter_gateways' ] );
    }

    public function filter_gateways( $available_gateways ) {
        if ( is_admin() && ! wp_doing_ajax() ) {
            return $available_gateways;
        }

        if ( ! is_array( $available_gateways ) || empty( $available_gateways ) ) {
            return $available_gateways;
        }

        $cart = WC()->cart;

        if ( ! $cart instanceof \WC_Cart || $cart->is_empty() ) {
            return $available_gateways;
        }

        $mappings = Settings::get_mappings();

        if ( empty( $mappings ) ) {
            return $available_gateways;
        }

        $tag_to_gateways = [];
        foreach ( $mappings as $mapping ) {
            if ( isset( $mapping['tag'], $mapping['gateways'] ) && is_array( $mapping['gateways'] ) ) {
                $tag_to_gateways[ $mapping['tag'] ] = $mapping['gateways'];
            }
        }

        $allowed_gateways_intersection = null;
        $has_restriction               = false;

        foreach ( $cart->get_cart() as $cart_item ) {
            if ( empty( $cart_item['product_id'] ) || ! is_numeric( $cart_item['product_id'] ) ) {
                continue;
            }

            $product_tags = wp_get_post_terms( $cart_item['product_id'], 'product_tag', [ 'fields' => 'slugs' ] );

            if ( is_wp_error( $product_tags ) || ! is_array( $product_tags ) ) {
                continue;
            }

            $item_allowed_gateways = [];
            $item_has_mapped_tag   = false;

            foreach ( $product_tags as $tag_slug ) {
                if ( isset( $tag_to_gateways[ $tag_slug ] ) ) {
                    $item_has_mapped_tag = true;
                    $item_allowed_gateways = array_merge( $item_allowed_gateways, $tag_to_gateways[ $tag_slug ] );
                }
            }

            if ( $item_has_mapped_tag ) {
                $has_restriction       = true;
                $item_allowed_gateways = array_unique( $item_allowed_gateways );

                if ( is_null( $allowed_gateways_intersection ) ) {
                    $allowed_gateways_intersection = $item_allowed_gateways;
                } else {
                    $allowed_gateways_intersection = array_intersect( $allowed_gateways_intersection, $item_allowed_gateways );
                }
            }
        }

        if ( ! $has_restriction ) {
            return $available_gateways;
        }

        if ( empty( $allowed_gateways_intersection ) ) {
            wc_add_notice( 'Existem produtos no seu carrinho que exigem métodos de pagamento incompatíveis entre si. Por favor, divida-os em pedidos separados.', 'error' );
            return [];
        }

        $filtered_gateways = [];
        foreach ( $allowed_gateways_intersection as $gateway_id ) {
            if ( isset( $available_gateways[ $gateway_id ] ) ) {
                $filtered_gateways[ $gateway_id ] = $available_gateways[ $gateway_id ];
            }
        }

        return $filtered_gateways;
    }
}