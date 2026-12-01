<?php

if ( ! function_exists( 'becca_core_add_custom_cursor_meta_box' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_core_add_custom_cursor_meta_box( $general_tab ) {

		if ( $general_tab ) {
			$general_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_enable_custom_cursor',
					'title'       => esc_html__( 'Enable Custom Cursor', 'becca-core' ),
					'description' => esc_html__( 'Use this option to enable custom cursor', 'becca-core' ),
					'options'     => becca_core_get_select_type_options_pool( 'yes_no' ),
				)
			);

			$general_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_enable_custom_cursor_on_whole_page',
					'title'       => esc_html__( 'Cursor enabled on whole page', 'becca-core' ),
					'description' => esc_html__( 'Set to no to enable cursor only in individual sections', 'becca-core' ),
					'options'     => becca_core_get_select_type_options_pool( 'yes_no' ),
				)
			);

			$general_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_enable_custom_cursor_animation',
					'title'       => esc_html__( 'Custom Cursor Color Animation', 'becca-core' ),
					'options'     => becca_core_get_select_type_options_pool( 'yes_no' ),
				)
			);
		}
	}

	add_action( 'becca_core_action_after_general_page_meta_box_map', 'becca_core_add_custom_cursor_meta_box' );
}
