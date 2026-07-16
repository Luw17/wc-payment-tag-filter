<?php
namespace Luw\WcPaymentTagFilter\Model;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Settings {
    const OPTION_KEY = 'wc_ptf_mappings_v2';

    public static function get_mappings() {
        $mappings = get_option( self::OPTION_KEY, [] );
        return is_array( $mappings ) ? $mappings : [];
    }

    public static function save_mappings( $mappings ) {
        if ( ! is_array( $mappings ) ) {
            return false;
        }
        return update_option( self::OPTION_KEY, $mappings );
    }
}