<?php

if ( ! function_exists( 'becca_load_page_mobile_header' ) ) {
	/**
	 * Function which loads page template module
	 */
	function becca_load_page_mobile_header() {
		// Include mobile header template
		echo apply_filters( 'becca_filter_mobile_header_template', becca_get_template_part( 'mobile-header', 'templates/mobile-header' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	add_action( 'becca_action_page_header_template', 'becca_load_page_mobile_header' );
}

if ( ! function_exists( 'becca_register_mobile_navigation_menus' ) ) {
	/**
	 * Function which registers navigation menus
	 */
	function becca_register_mobile_navigation_menus() {
		$navigation_menus = apply_filters( 'becca_filter_register_mobile_navigation_menus', array( 'mobile-navigation' => esc_html__( 'Mobile Navigation', 'becca' ) ) );

		if ( ! empty( $navigation_menus ) ) {
			register_nav_menus( $navigation_menus );
		}
	}

	add_action( 'becca_action_after_include_modules', 'becca_register_mobile_navigation_menus' );
}
