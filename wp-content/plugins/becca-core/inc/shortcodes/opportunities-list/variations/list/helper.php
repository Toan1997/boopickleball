<?php

if ( ! function_exists( 'becca_core_add_opportunities_list_variation_list' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_opportunities_list_variation_list( $variations ) {
		$variations['list'] = esc_html__( 'List', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_opportunities_list_layouts', 'becca_core_add_opportunities_list_variation_list' );
}
