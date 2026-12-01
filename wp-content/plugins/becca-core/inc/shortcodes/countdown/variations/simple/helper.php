<?php

if ( ! function_exists( 'becca_core_add_countdown_variation_simple' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_countdown_variation_simple( $variations ) {
		$variations['simple'] = esc_html__( 'Simple', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_countdown_layouts', 'becca_core_add_countdown_variation_simple' );
}
