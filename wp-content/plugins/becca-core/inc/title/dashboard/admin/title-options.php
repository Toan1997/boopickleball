<?php

if ( ! function_exists( 'becca_core_add_page_title_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_core_add_page_title_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope'       => BECCA_CORE_OPTIONS_NAME,
				'type'        => 'admin',
				'slug'        => 'title',
				'icon'        => 'fa fa-cog',
				'title'       => esc_html__( 'Title', 'becca-core' ),
				'description' => esc_html__( 'Global Title Options', 'becca-core' ),
			)
		);

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_enable_page_title',
					'title'         => esc_html__( 'Enable Page Title', 'becca-core' ),
					'description'   => esc_html__( 'Use this option to enable/disable page title', 'becca-core' ),
					'default_value' => 'yes',
				)
			);

			$page_title_section = $page->add_section_element(
				array(
					'name'       => 'qodef_page_title_section',
					'title'      => esc_html__( 'Title Area', 'becca-core' ),
					'dependency' => array(
						'hide' => array(
							'qodef_enable_page_title' => array(
								'values'        => 'no',
								'default_value' => '',
							),
						),
					),
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_title_layout',
					'title'         => esc_html__( 'Title Layout', 'becca-core' ),
					'description'   => esc_html__( 'Choose a title layout', 'becca-core' ),
					'options'       => apply_filters( 'becca_core_filter_title_layout_options', array() ),
					'default_value' => 'standard',
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_set_page_title_area_in_grid',
					'title'         => esc_html__( 'Page Title In Grid', 'becca-core' ),
					'description'   => esc_html__( 'Enabling this option will set page title area to be in grid', 'becca-core' ),
					'default_value' => 'yes',
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_page_title_height',
					'title'       => esc_html__( 'Height', 'becca-core' ),
					'description' => esc_html__( 'Enter title height', 'becca-core' ),
					'args'        => array(
						'suffix' => esc_html__( 'px', 'becca-core' ),
					),
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_page_title_height_on_smaller_screens',
					'title'       => esc_html__( 'Height on Smaller Screens', 'becca-core' ),
					'description' => esc_html__( 'Enter title height to be displayed on smaller screens with active mobile header', 'becca-core' ),
					'args'        => array(
						'suffix' => esc_html__( 'px', 'becca-core' ),
					),
				)
			);

            $page_title_section->add_field_element(
                array(
                    'field_type'  => 'text',
                    'name'        => 'qodef_page_title_side_margin',
                    'title'       => esc_html__( 'Side Margin', 'becca-core' ),
                    'description' => esc_html__( 'Enter Side Margin', 'becca-core' ),
                    'args'        => array(
                        'suffix' => esc_html__( 'px', 'becca-core' ),
                    ),
                )
            );

            $page_title_section->add_field_element(
                array(
                    'field_type'  => 'text',
                    'name'        => 'qodef_page_title_side_margin_mobile',
                    'title'       => esc_html__( 'Side Margin on Smaller Screens', 'becca-core' ),
                    'description' => esc_html__( 'Enter Side Margin on Smaller Screens', 'becca-core' ),
                    'args'        => array(
                        'suffix' => esc_html__( '%', 'becca-core' ),
                    ),
                )
            );

			$page_title_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_page_title_background_color',
					'title'       => esc_html__( 'Background Color', 'becca-core' ),
					'description' => esc_html__( 'Enter page title area background color', 'becca-core' ),
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type'  => 'image',
					'name'        => 'qodef_page_title_background_image',
					'title'       => esc_html__( 'Background Image', 'becca-core' ),
					'description' => esc_html__( 'Enter page title area background image', 'becca-core' ),
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type' => 'select',
					'name'       => 'qodef_page_title_background_image_behavior',
					'title'      => esc_html__( 'Background Image Behavior', 'becca-core' ),
					'options'    => array(
						''           => esc_html__( 'Default', 'becca-core' ),
						'responsive' => esc_html__( 'Set Responsive Image', 'becca-core' ),
						'parallax'   => esc_html__( 'Set Parallax Image', 'becca-core' ),
					),
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type' => 'color',
					'name'       => 'qodef_page_title_color',
					'title'      => esc_html__( 'Title Color', 'becca-core' ),
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_page_title_tag',
					'title'         => esc_html__( 'Title Tag', 'becca-core' ),
					'description'   => esc_html__( 'Enabling this option will set title tag', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'title_tag', false ),
					'default_value' => 'h1',
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_page_title_text_alignment',
					'title'         => esc_html__( 'Text Alignment', 'becca-core' ),
					'options'       => array(
						'left'   => esc_html__( 'Left', 'becca-core' ),
						'center' => esc_html__( 'Center', 'becca-core' ),
						'right'  => esc_html__( 'Right', 'becca-core' ),
					),
					'default_value' => 'left',
				)
			);

			$page_title_section->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_page_title_vertical_text_alignment',
					'title'         => esc_html__( 'Vertical Text Alignment', 'becca-core' ),
					'options'       => array(
						'header-bottom' => esc_html__( 'From Bottom of Header', 'becca-core' ),
						'window-top'    => esc_html__( 'From Window Top', 'becca-core' ),
					),
					'default_value' => 'header-bottom',
				)
			);

			// Hook to include additional options after module options
			do_action( 'becca_core_action_after_page_title_options_map', $page_title_section );
		}
	}

	add_action( 'becca_core_action_default_options_init', 'becca_core_add_page_title_options', becca_core_get_admin_options_map_position( 'title' ) );
}
