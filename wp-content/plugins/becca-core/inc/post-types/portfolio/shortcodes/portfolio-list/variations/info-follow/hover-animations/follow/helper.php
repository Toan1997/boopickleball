<?php

if ( ! function_exists( 'becca_core_filter_portfolio_list_info_follow' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_filter_portfolio_list_info_follow( $variations ) {
		$variations['follow'] = esc_html__( 'Follow', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_portfolio_list_info_follow_animation_options', 'becca_core_filter_portfolio_list_info_follow' );
}
