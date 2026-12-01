<?php

if ( ! function_exists( 'becca_core_add_social_share_variation_text' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_social_share_variation_text( $variations ) {
		$variations['text'] = esc_html__( 'Text', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_social_share_layouts', 'becca_core_add_social_share_variation_text' );
	add_filter( 'becca_core_filter_social_share_layout_options', 'becca_core_add_social_share_variation_text' );
}
