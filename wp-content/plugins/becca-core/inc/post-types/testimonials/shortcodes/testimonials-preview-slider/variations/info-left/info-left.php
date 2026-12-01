<?php

if ( ! function_exists( 'becca_core_add_testimonials_preview_slider_variation_info_left' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_preview_slider_variation_info_left( $variations ) {
		$variations['info-left'] = esc_html__( 'Info Left', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_testimonials_preview_slider_layouts', 'becca_core_add_testimonials_preview_slider_variation_info_left' );
}
