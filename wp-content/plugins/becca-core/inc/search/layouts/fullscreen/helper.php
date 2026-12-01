<?php

if ( ! function_exists( 'becca_core_register_fullscreen_search_layout' ) ) {
	/**
	 * Function that add variation layout into global list
	 *
	 * @param array $search_layouts
	 *
	 * @return array
	 */
	function becca_core_register_fullscreen_search_layout( $search_layouts ) {
		$search_layouts['fullscreen'] = 'BeccaCore_Fullscreen_Search';

		return $search_layouts;
	}

	add_filter( 'becca_core_filter_register_search_layouts', 'becca_core_register_fullscreen_search_layout' );
}
