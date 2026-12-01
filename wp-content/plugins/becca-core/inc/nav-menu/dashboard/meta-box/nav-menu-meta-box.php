<?php

if ( ! function_exists( 'becca_core_nav_menu_meta_options' ) ) {
	/**
	 * Function that add general options for this module
	 *
	 * @param object $page
	 */
	function becca_core_nav_menu_meta_options( $page ) {

		if ( $page ) {

			$section = $page->add_section_element(
				array(
					'name'  => 'qodef_nav_menu_section',
					'title' => esc_html__( 'Main Menu', 'becca-core' ),
				)
			);

			$section->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_dropdown_top_position',
					'title'       => esc_html__( 'Dropdown Position', 'becca-core' ),
					'description' => esc_html__( 'Enter value in percentage of entire header height', 'becca-core' ),
				)
			);
		}
	}

	add_action( 'becca_core_action_after_page_header_meta_map', 'becca_core_nav_menu_meta_options' );
}
