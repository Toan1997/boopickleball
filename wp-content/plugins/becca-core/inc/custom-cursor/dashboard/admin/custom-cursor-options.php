<?php

if ( ! function_exists( 'becca_core_custom_cursor_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_core_custom_cursor_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope'       => BECCA_CORE_OPTIONS_NAME,
				'type'        => 'admin',
				'slug'        => 'custom-cursor',
				'icon'        => 'fa fa-book',
				'title'       => esc_html__( 'Custom Cursor', 'becca-core' ),
				'description' => esc_html__( 'Global Sidebar Options', 'becca-core' ),
			)
		);

		if ( $page ) {

			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_enable_custom_cursor',
					'title'         => esc_html__( 'Enable Custom Cursor', 'becca-core' ),
					'description'   => esc_html__( 'Use this option to enable custom cursor', 'becca-core' ),
					'default_value' => 'yes',
				)
			);

			$custom_cursor_section = $page->add_section_element(
				array(
					'name'       => 'qodef_custom_cursor_section',
					'title'      => esc_html__( 'Custom Cursor Area', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'qodef_enable_custom_cursor' => array(
								'values'        => 'yes',
								'default_value' => 'no',
							),
						),
					),
				)
			);

			$custom_cursor_section->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_custom_cursor_layout',
					'title'       => esc_html__( 'Layout', 'becca-core' ),
					'description' => esc_html__( 'Choose a predefined stylization for custom cursor', 'becca-core' ),
					'options'     => array(
						'trail' => esc_html__( 'Trail', 'becca-core' ),
					),
				)
			);

			$custom_cursor_section->add_field_element(
				array(
					'name'       => 'qodef_enable_custom_cursor_on_whole_page',
					'title'      => esc_html__( 'Cursor enabled on whole page', 'becca-core' ),
					'description' => esc_html__( 'Set to no to enable cursor in individual sections', 'becca-core' ),
					'field_type'    => 'yesno',
					'default_value' => 'no',
				)
			);

			$custom_cursor_section->add_field_element(
				array(
					'name'       => 'qodef_enable_custom_cursor_animation',
					'title'      => esc_html__( 'Custom Cursor Color Animation', 'becca-core' ),
					'field_type'    => 'yesno',
					'default_value' => 'no',
				)
			);

			$custom_cursor_dot_section = $custom_cursor_section->add_section_element(
				array(
					'name'       => 'qodef_custom_cursor_dot_section',
					'title'      => esc_html__( 'Custom Cursor', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'qodef_custom_cursor_layout' => array(
								'values'        => 'trail',
								'default_value' => 'trail',
							),
						),
					),
				)
			);

			$custom_cursor_dot_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_custom_cursor_color_1',
					'title'       => esc_html__( 'Color 1', 'becca-core' ),
				)
			);

			$custom_cursor_dot_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_custom_cursor_color_2',
					'title'       => esc_html__( 'Color 2', 'becca-core' ),
				)
			);

			$custom_cursor_dot_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_custom_cursor_color_3',
					'title'       => esc_html__( 'Color 3', 'becca-core' ),
				)
			);

			$custom_cursor_dot_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_custom_cursor_color_4',
					'title'       => esc_html__( 'Color 4', 'becca-core' ),
				)
			);

			// Hook to include additional options after module options
			do_action( 'becca_core_action_after_custom_cursor_options_map', $page );
		}
	}

	add_action( 'becca_core_action_default_options_init', 'becca_core_custom_cursor_options', becca_core_get_admin_options_map_position( 'custom-cursor' ) );
}
