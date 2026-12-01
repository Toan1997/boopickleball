<?php

if ( ! function_exists( 'becca_register_justified_gallery_scripts' ) ) {
	/**
	 * Function that register module 3rd party scripts
	 */
	function becca_register_justified_gallery_scripts() {
		wp_register_script( 'jquery-justified-gallery', BECCA_INC_ROOT . '/justified-gallery/assets/js/plugins/jquery.justifiedGallery.min.js', array( 'jquery' ), true );
	}

	add_action( 'becca_action_before_main_js', 'becca_register_justified_gallery_scripts' );
}

if ( ! function_exists( 'becca_include_justified_gallery_scripts' ) ) {
	/**
	 * Function that enqueue modules 3rd party scripts
	 *
	 * @param array $atts
	 */
	function becca_include_justified_gallery_scripts( $atts ) {

		if ( isset( $atts['behavior'] ) && 'justified-gallery' === $atts['behavior'] ) {
			wp_enqueue_script( 'jquery-justified-gallery' );
		}
	}

	add_action( 'becca_core_action_list_shortcodes_load_assets', 'becca_include_justified_gallery_scripts' );
}

if ( ! function_exists( 'becca_register_justified_gallery_scripts_for_list_shortcodes' ) ) {
	/**
	 * Function that set module 3rd party scripts for list shortcodes
	 *
	 * @param array $scripts
	 *
	 * @return array
	 */
	function becca_register_justified_gallery_scripts_for_list_shortcodes( $scripts ) {

		$scripts['jquery-justified-gallery'] = array(
			'registered' => true,
		);

		return $scripts;
	}

	add_filter( 'becca_core_filter_register_list_shortcode_scripts', 'becca_register_justified_gallery_scripts_for_list_shortcodes' );
}
