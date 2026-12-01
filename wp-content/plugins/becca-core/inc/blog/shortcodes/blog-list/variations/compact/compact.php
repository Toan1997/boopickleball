<?php

if ( ! function_exists( 'becca_core_add_blog_list_variation_compact' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_blog_list_variation_compact( $variations ) {
		$variations['compact'] = esc_html__( 'Compact', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_blog_list_layouts', 'becca_core_add_blog_list_variation_compact' );
	add_filter( 'becca_core_filter_simple_blog_list_widget_layouts', 'becca_core_add_blog_list_variation_compact' );
}
