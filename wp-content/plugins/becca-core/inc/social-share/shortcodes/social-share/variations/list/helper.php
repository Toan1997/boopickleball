<?php

if ( ! function_exists( 'becca_core_add_social_share_variation_list' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_social_share_variation_list( $variations ) {
		$variations['list'] = esc_html__( 'List', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_social_share_layouts', 'becca_core_add_social_share_variation_list' );
	add_filter( 'becca_core_filter_social_share_layout_options', 'becca_core_add_social_share_variation_list' );
}

if ( ! function_exists( 'becca_core_set_default_social_share_variation_list' ) ) {
	/**
	 * Function that set default variation layout for this module
	 *
	 * @return string
	 */
	function becca_core_set_default_social_share_variation_list() {
		return 'list';
	}

	add_filter( 'becca_core_filter_social_share_layout_default_value', 'becca_core_set_default_social_share_variation_list' );
}
