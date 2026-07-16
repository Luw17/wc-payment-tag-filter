<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class PTF_Settings {
    const OPTION_KEY = 'wc_ptf_mappings';

    public static function get_mappings() {
        $mappings = get_option( self::OPTION_KEY, [] );
        return is_array( $mappings ) ? $mappings : [];
    }

    public static function save_mappings( $mappings ) {
        if ( ! is_array( $mappings ) ) return false;
        return update_option( self::OPTION_KEY, $mappings );
    }
}