<?php

if ( ! function_exists( 'becca_core_add_portfolio_list_variation_info_on_image' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_portfolio_list_variation_info_on_image( $variations ) {
		$variations['info-on-image'] = esc_html__( 'Info On Image', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_portfolio_list_layouts', 'becca_core_add_portfolio_list_variation_info_on_image' );
}
