<?php

if ( ! function_exists( 'becca_core_add_testimonials_list_variation_info_below' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_list_variation_info_below( $variations ) {
		$variations['info-below'] = esc_html__( 'Info Below', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_testimonials_list_layouts', 'becca_core_add_testimonials_list_variation_info_below' );
}
