<?php

if ( ! function_exists( 'becca_core_add_banner_variation_glossy_box' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_banner_variation_glossy_box( $variations ) {
		$variations['glossy-box'] = esc_html__( 'Glossy Box', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_nft_info_banner_layouts', 'becca_core_add_banner_variation_glossy_box' );
}
