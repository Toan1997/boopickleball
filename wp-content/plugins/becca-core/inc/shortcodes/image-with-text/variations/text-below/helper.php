<?php

if ( ! function_exists( 'becca_core_add_image_with_text_variation_text_below' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_image_with_text_variation_text_below( $variations ) {
		$variations['text-below'] = esc_html__( 'Text Below', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_image_with_text_layouts', 'becca_core_add_image_with_text_variation_text_below' );
}
