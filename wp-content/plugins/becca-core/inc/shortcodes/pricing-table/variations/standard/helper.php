<?php

if ( ! function_exists( 'becca_core_add_pricing_table_variation_standard' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_pricing_table_variation_standard( $variations ) {

		$variations['standard'] = esc_html__( 'Standard', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_pricing_table_layouts', 'becca_core_add_pricing_table_variation_standard' );
}
