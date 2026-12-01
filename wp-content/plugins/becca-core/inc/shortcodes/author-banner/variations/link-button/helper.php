<?php

if ( ! function_exists( 'becca_core_add_author_banner_variation_link_button' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_author_banner_variation_link_button( $variations ) {
		$variations['link-button'] = esc_html__( 'Link Button', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_author_banner_layouts', 'becca_core_add_author_banner_variation_link_button' );
}
