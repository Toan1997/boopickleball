<?php

if ( ! function_exists( 'becca_core_add_portfolio_list_variation_info_follow' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_portfolio_list_variation_info_follow( $variations ) {
		$variations['info-follow'] = esc_html__( 'Info Follow', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_portfolio_list_layouts', 'becca_core_add_portfolio_list_variation_info_follow' );
}
