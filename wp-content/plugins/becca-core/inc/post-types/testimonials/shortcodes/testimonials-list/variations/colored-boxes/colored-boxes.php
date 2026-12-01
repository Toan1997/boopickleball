<?php

if ( ! function_exists( 'becca_core_add_testimonials_list_variation_colored_boxes' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_list_variation_colored_boxes( $variations ) {
		$variations['colored-boxes'] = esc_html__( 'Colored Boxes', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_testimonials_list_layouts', 'becca_core_add_testimonials_list_variation_colored_boxes' );
}
