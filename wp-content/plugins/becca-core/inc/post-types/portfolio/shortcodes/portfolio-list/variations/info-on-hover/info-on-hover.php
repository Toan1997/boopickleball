<?php

if ( ! function_exists( 'becca_core_add_portfolio_list_variation_info_on_hover' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_portfolio_list_variation_info_on_hover( $variations ) {
		$variations['info-on-hover'] = esc_html__( 'Info On Hover', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_portfolio_list_layouts', 'becca_core_add_portfolio_list_variation_info_on_hover' );
}
