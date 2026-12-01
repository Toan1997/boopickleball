<?php

if ( ! function_exists( 'becca_core_add_rotate_circles_spinner_layout_option' ) ) {
	/**
	 * Function that set new value into page spinner layout options map
	 *
	 * @param array $layouts - module layouts
	 *
	 * @return array
	 */
	function becca_core_add_rotate_circles_spinner_layout_option( $layouts ) {
		$layouts['rotate-circles'] = esc_html__( 'Rotate Circles', 'becca-core' );

		return $layouts;
	}

	add_filter( 'becca_core_filter_page_spinner_layout_options', 'becca_core_add_rotate_circles_spinner_layout_option' );
}
