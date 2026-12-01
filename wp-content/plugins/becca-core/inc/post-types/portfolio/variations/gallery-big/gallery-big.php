<?php

if ( ! function_exists( 'becca_core_add_portfolio_single_variation_gallery_big' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_portfolio_single_variation_gallery_big( $variations ) {
		$variations['gallery-big'] = esc_html__( 'Gallery - Big', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_portfolio_single_layout_options', 'becca_core_add_portfolio_single_variation_gallery_big' );
}
