<?php

if ( ! function_exists( 'becca_core_add_button_variation_filled' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_button_variation_filled( $variations ) {
		$variations['filled'] = esc_html__( 'Filled', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_button_layouts', 'becca_core_add_button_variation_filled' );
}
