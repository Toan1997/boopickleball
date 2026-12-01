<?php

if ( ! function_exists( 'becca_core_filter_portfolio_list_info_on_hover_fade_in' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_filter_portfolio_list_info_on_hover_fade_in( $variations ) {
		$variations['fade-in'] = esc_html__( 'Fade In', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_portfolio_list_info_on_hover_animation_options', 'becca_core_filter_portfolio_list_info_on_hover_fade_in' );
}
