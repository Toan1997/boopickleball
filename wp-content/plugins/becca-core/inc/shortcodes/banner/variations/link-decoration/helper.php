<?php

if ( ! function_exists( 'becca_core_add_banner_variation_link_decoration' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_banner_variation_link_decoration( $variations ) {
		$variations['link-decoration'] = esc_html__( 'Link Decoration', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_banner_layouts', 'becca_core_add_banner_variation_link_decoration' );
}
