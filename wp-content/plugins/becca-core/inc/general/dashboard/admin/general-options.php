<?php

if ( ! function_exists( 'becca_core_add_general_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_core_add_general_options( $page ) {

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_main_color',
					'title'       => esc_html__( 'Main Color', 'becca-core' ),
					'description' => esc_html__( 'Choose the most dominant theme color', 'becca-core' ),
				)
			);

            $page->add_field_element(
                array(
                    'field_type'  => 'color',
                    'name'        => 'qodef_gradient_color_one',
                    'title'       => esc_html__( 'Gradient Color One', 'becca-core' ),
                    'description' => esc_html__( 'Choose first color for gradient', 'becca-core' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'  => 'color',
                    'name'        => 'qodef_gradient_color_middle',
                    'title'       => esc_html__( 'Gradient Color Middle', 'becca-core' ),
                    'description' => esc_html__( 'Choose middle color for gradient', 'becca-core' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'  => 'color',
                    'name'        => 'qodef_gradient_color_two',
                    'title'       => esc_html__( 'Gradient Color Two', 'becca-core' ),
                    'description' => esc_html__( 'Choose second color for gradient', 'becca-core' ),
                )
            );

			$page->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_page_background_color',
					'title'       => esc_html__( 'Page Background Color', 'becca-core' ),
					'description' => esc_html__( 'Set background color', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'image',
					'name'        => 'qodef_page_background_image',
					'title'       => esc_html__( 'Page Background Image', 'becca-core' ),
					'description' => esc_html__( 'Set background image', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_page_background_repeat',
					'title'       => esc_html__( 'Page Background Image Repeat', 'becca-core' ),
					'description' => esc_html__( 'Set background image repeat', 'becca-core' ),
					'options'     => array(
						''          => esc_html__( 'Default', 'becca-core' ),
						'no-repeat' => esc_html__( 'No Repeat', 'becca-core' ),
						'repeat'    => esc_html__( 'Repeat', 'becca-core' ),
						'repeat-x'  => esc_html__( 'Repeat-x', 'becca-core' ),
						'repeat-y'  => esc_html__( 'Repeat-y', 'becca-core' ),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_page_background_size',
					'title'       => esc_html__( 'Page Background Image Size', 'becca-core' ),
					'description' => esc_html__( 'Set background image size', 'becca-core' ),
					'options'     => array(
						''        => esc_html__( 'Default', 'becca-core' ),
						'contain' => esc_html__( 'Contain', 'becca-core' ),
						'cover'   => esc_html__( 'Cover', 'becca-core' ),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_page_background_attachment',
					'title'       => esc_html__( 'Page Background Image Attachment', 'becca-core' ),
					'description' => esc_html__( 'Set background image attachment', 'becca-core' ),
					'options'     => array(
						''       => esc_html__( 'Default', 'becca-core' ),
						'fixed'  => esc_html__( 'Fixed', 'becca-core' ),
						'scroll' => esc_html__( 'Scroll', 'becca-core' ),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_page_content_padding',
					'title'       => esc_html__( 'Page Content Padding', 'becca-core' ),
					'description' => esc_html__( 'Set padding that will be applied for page content in format: top right bottom left (e.g. 10px 5px 10px 5px)', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_page_content_padding_mobile',
					'title'       => esc_html__( 'Page Content Padding Mobile', 'becca-core' ),
					'description' => esc_html__( 'Set padding that will be applied for page content on mobile screens (1024px and below) in format: top right bottom left (e.g. 10px 5px 10px 5px)', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_boxed',
					'title'         => esc_html__( 'Boxed Layout', 'becca-core' ),
					'description'   => esc_html__( 'Set boxed layout', 'becca-core' ),
					'default_value' => 'no',
				)
			);

			$boxed_section = $page->add_section_element(
				array(
					'name'       => 'qodef_boxed_section',
					'title'      => esc_html__( 'Boxed Layout Section', 'becca-core' ),
					'dependency' => array(
						'hide' => array(
							'qodef_boxed' => array(
								'values'        => 'no',
								'default_value' => '',
							),
						),
					),
				)
			);

			$boxed_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_boxed_background_color',
					'title'       => esc_html__( 'Boxed Background Color', 'becca-core' ),
					'description' => esc_html__( 'Set boxed background color', 'becca-core' ),
				)
			);

			$boxed_section->add_field_element(
				array(
					'field_type'  => 'image',
					'name'        => 'qodef_boxed_background_pattern',
					'title'       => esc_html__( 'Boxed Background Pattern', 'becca-core' ),
					'description' => esc_html__( 'Set boxed background pattern', 'becca-core' ),
				)
			);

			$boxed_section->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_boxed_background_pattern_behavior',
					'title'       => esc_html__( 'Boxed Background Pattern Behavior', 'becca-core' ),
					'description' => esc_html__( 'Set boxed background pattern behavior', 'becca-core' ),
					'options'     => array(
						'fixed'  => esc_html__( 'Fixed', 'becca-core' ),
						'scroll' => esc_html__( 'Scroll', 'becca-core' ),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_passepartout',
					'title'         => esc_html__( 'Passepartout', 'becca-core' ),
					'description'   => esc_html__( 'Enabling this option will display a passepartout around website content', 'becca-core' ),
					'default_value' => 'no',
				)
			);

			$passepartout_section = $page->add_section_element(
				array(
					'name'       => 'qodef_passepartout_section',
					'title'      => esc_html__( 'Passepartout Section', 'becca-core' ),
					'dependency' => array(
						'hide' => array(
							'qodef_passepartout' => array(
								'values'        => 'no',
								'default_value' => '',
							),
						),
					),
				)
			);

			$passepartout_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_passepartout_color',
					'title'       => esc_html__( 'Passepartout Color', 'becca-core' ),
					'description' => esc_html__( 'Choose background color for passepartout', 'becca-core' ),
				)
			);

			$passepartout_section->add_field_element(
				array(
					'field_type'  => 'image',
					'name'        => 'qodef_passepartout_image',
					'title'       => esc_html__( 'Passepartout Background Image', 'becca-core' ),
					'description' => esc_html__( 'Set background image for passepartout', 'becca-core' ),
				)
			);

			$passepartout_section->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_passepartout_size',
					'title'       => esc_html__( 'Passepartout Size', 'becca-core' ),
					'description' => esc_html__( 'Enter size amount for passepartout', 'becca-core' ),
					'args'        => array(
						'suffix' => esc_html__( 'px or %', 'becca-core' ),
					),
				)
			);

			$passepartout_section->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_passepartout_size_responsive',
					'title'       => esc_html__( 'Passepartout Responsive Size', 'becca-core' ),
					'description' => esc_html__( 'Enter size amount for passepartout for smaller screens (1024px and below)', 'becca-core' ),
					'args'        => array(
						'suffix' => esc_html__( 'px or %', 'becca-core' ),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_content_width',
					'title'         => esc_html__( 'Initial Width of Content', 'becca-core' ),
					'description'   => esc_html__( 'Choose the initial width of content which is in grid (applies to pages set to "Default Template" and rows set to "In Grid")', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'content_width', false ),
					'default_value' => '1100',
				)
			);

			// Hook to include additional options after module options
			do_action( 'becca_core_action_after_general_options_map', $page );

			$page->add_field_element(
				array(
					'field_type'  => 'textarea',
					'name'        => 'qodef_custom_js',
					'title'       => esc_html__( 'Custom JS', 'becca-core' ),
					'description' => esc_html__( 'Enter your custom JavaScript here', 'becca-core' ),
				)
			);
		}
	}

	add_action( 'becca_core_action_default_options_init', 'becca_core_add_general_options', becca_core_get_admin_options_map_position( 'general' ) );
}
