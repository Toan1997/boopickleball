<?php

if ( ! function_exists( 'becca_core_include_membership_shortcodes' ) ) {
    /**
     * Function that includes shortcodes
     */
    function becca_core_include_membership_shortcodes() {
        foreach ( glob( BECCA_MEMBERSHIP_INC_PATH . '/shortcodes/*/include.php' ) as $shortcode ) {
            include_once $shortcode;
        }
    }

    add_action( 'qode_framework_action_before_shortcodes_register', 'becca_core_include_membership_shortcodes' );
}