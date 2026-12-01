<?php

if ( ! function_exists( 'becca_core_filter_portfolio_list_info_below_move' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_filter_portfolio_list_info_below_move( $variations ) {
		$variations['move'] = esc_html__( 'Image Move', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_portfolio_list_info_below_animation_options', 'becca_core_filter_portfolio_list_info_below_move' );
}
