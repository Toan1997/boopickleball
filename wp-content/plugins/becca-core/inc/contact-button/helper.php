<?php

if ( ! function_exists( 'becca_core_is_contact_button_enabled' ) ) {
	function becca_core_is_contact_button_enabled() {
		return becca_core_get_post_value_through_levels( 'qodef_contact_button' ) !== 'no';
	}
}

if ( ! function_exists( 'becca_core_add_contact_button_to_body_classes' ) ) {
	function becca_core_add_contact_button_to_body_classes( $classes ) {
		$classes[] = becca_core_is_contact_button_enabled() ? 'qodef-contact-button--enabled' : '';
		
		return $classes;
	}
	
	add_filter( 'body_class', 'becca_core_add_contact_button_to_body_classes' );
}

if ( ! function_exists( 'becca_core_load_contact_button' ) ) {
	/**
	 * Loads Back To Top HTML
	 */
	function becca_core_load_contact_button() {
		
		if ( becca_core_is_contact_button_enabled() ) {
			$parameters = array();
			
			becca_core_template_part( 'contact-button', 'templates/contact-button', '', $parameters );
		}
	}
	
	add_action( 'becca_action_before_wrapper_close_tag', 'becca_core_load_contact_button' );
}