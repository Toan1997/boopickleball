<?php

if ( ! function_exists( 'becca_core_add_single_image_variation_default' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_single_image_variation_default( $variations ) {
		$variations['default'] = esc_html__( 'Default', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_single_image_layouts', 'becca_core_add_single_image_variation_default' );
}
