<?php

if ( ! function_exists( 'becca_core_add_call_to_action_variation_standard' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_call_to_action_variation_standard( $variations ) {
		$variations['standard'] = esc_html__( 'Standard', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_call_to_action_layouts', 'becca_core_add_call_to_action_variation_standard' );
}
