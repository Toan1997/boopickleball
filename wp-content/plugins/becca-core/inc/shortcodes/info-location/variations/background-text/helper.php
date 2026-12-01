<?php

if ( ! function_exists( 'becca_core_add_info_location_variation_background_text' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_info_location_variation_background_text( $variations ) {
		$variations['background-text'] = esc_html__( 'Background Text', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_info_location_layouts', 'becca_core_add_info_location_variation_background_text' );
}
