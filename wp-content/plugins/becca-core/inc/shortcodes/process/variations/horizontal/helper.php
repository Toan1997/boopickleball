<?php

if ( ! function_exists( 'becca_core_add_process_variation_horizontal' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_process_variation_horizontal( $variations ) {
		$variations['horizontal'] = esc_html__( 'Horizontal', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_process_layouts', 'becca_core_add_process_variation_horizontal' );
}
