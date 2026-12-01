<?php

if ( ! function_exists( 'becca_set_404_page_inner_classes' ) ) {
	/**
	 * Function that return classes for the page inner div from header.php
	 *
	 * @param string $classes
	 *
	 * @return string
	 */
	function becca_set_404_page_inner_classes( $classes ) {

		if ( is_404() ) {
			$classes = 'qodef-content-full-width';
		}

		return $classes;
	}

	add_filter( 'becca_filter_page_inner_classes', 'becca_set_404_page_inner_classes' );
}

if ( ! function_exists( 'becca_get_404_page_parameters' ) ) {
	/**
	 * Function that set 404-page area content parameters
	 */
	function becca_get_404_page_parameters() {

		$params = array(
			'title'       => esc_html__( '404', 'becca' ),
			'text'        => esc_html__( 'The page you are looking for doesn\'t exist.', 'becca' ),
			'button_text' => esc_html__( 'Back to home', 'becca' ),
            'image'       => BECCA_ASSETS_ROOT . '/img/404.jpg',
		);

		return apply_filters( 'becca_filter_404_page_template_params', $params );
	}
}
