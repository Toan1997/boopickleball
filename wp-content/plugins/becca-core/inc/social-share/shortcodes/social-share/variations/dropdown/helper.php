<?php

if ( ! function_exists( 'becca_core_add_social_share_variation_dropdown' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_social_share_variation_dropdown( $variations ) {
		$variations['dropdown'] = esc_html__( 'Dropdown', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_social_share_layouts', 'becca_core_add_social_share_variation_dropdown' );
	add_filter( 'becca_core_filter_social_share_layout_options', 'becca_core_add_social_share_variation_dropdown' );
}
