<?php

if ( ! function_exists( 'becca_core_add_clients_list_variation_image_only' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_clients_list_variation_image_only( $variations ) {
		$variations['image-only'] = esc_html__( 'Image Only', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_clients_list_layouts', 'becca_core_add_clients_list_variation_image_only' );
}
