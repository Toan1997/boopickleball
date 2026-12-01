<?php

if ( ! function_exists( 'becca_core_add_store_buttons_variation_outlined' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_store_buttons_variation_outlined( $variations ) {
		$variations['outlined'] = esc_html__( 'Outlined', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_store_buttons_layouts', 'becca_core_add_store_buttons_variation_outlined' );
}
