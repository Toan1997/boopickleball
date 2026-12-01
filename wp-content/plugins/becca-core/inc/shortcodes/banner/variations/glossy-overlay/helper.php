<?php

if ( ! function_exists( 'becca_core_add_banner_variation_glossy_overlay' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_banner_variation_glossy_overlay( $variations ) {
		$variations['glossy-overlay'] = esc_html__( 'Glossy Overlay', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_banner_layouts', 'becca_core_add_banner_variation_glossy_overlay' );
}
