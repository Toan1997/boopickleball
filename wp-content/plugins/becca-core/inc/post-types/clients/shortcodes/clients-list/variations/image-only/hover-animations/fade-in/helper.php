<?php

if ( ! function_exists( 'becca_core_filter_clients_list_image_only_fade_in' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_filter_clients_list_image_only_fade_in( $variations ) {
		$variations['fade-in'] = esc_html__( 'Fade In', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_clients_list_image_only_animation_options', 'becca_core_filter_clients_list_image_only_fade_in' );
}
