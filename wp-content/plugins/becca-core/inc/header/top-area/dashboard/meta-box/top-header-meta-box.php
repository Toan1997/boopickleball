<?php
if ( ! function_exists( 'becca_core_add_top_area_meta_options' ) ) {
	/**
	 * Function that add additional header layout meta box options
	 *
	 * @param object $page
	 */
	function becca_core_add_top_area_meta_options( $page ) {
		$top_area_section = $page->add_section_element(
			array(
				'name'       => 'qodef_top_area_section',
				'title'      => esc_html__( 'Top Area', 'becca-core' ),
				'dependency' => array(
					'hide' => array(
						'qodef_header_layout' => array(
							'values'        => becca_core_dependency_for_top_area_options(),
							'default_value' => '',
						),
					),
				),
			)
		);

        $top_area_section->add_field_element(
            array(
                'field_type'  => 'select',
                'name'        => 'qodef_top_area_message_header',
                'title'       => esc_html__( 'Top Area Message', 'becca-core' ),
                'description' => esc_html__( 'Enable top area message', 'becca-core' ),
                'options'     => becca_core_get_select_type_options_pool( 'yes_no' ),
            )
        );

		$top_area_section->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_top_area_header',
				'title'       => esc_html__( 'Top Area', 'becca-core' ),
				'description' => esc_html__( 'Enable top area', 'becca-core' ),
				'options'     => becca_core_get_select_type_options_pool( 'yes_no' ),
			)
		);

		$top_area_options_section = $top_area_section->add_section_element(
			array(
				'name'        => 'qodef_top_area_options_section',
				'title'       => esc_html__( 'Top Area Options', 'becca-core' ),
				'description' => esc_html__( 'Set desired values for top area', 'becca-core' ),
				'dependency'  => array(
					'show' => array(
						'qodef_top_area_header' => array(
							'values'        => 'yes',
							'default_value' => 'no',
						),
					),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'    => 'select',
				'name'          => 'qodef_top_area_header_in_grid',
				'title'         => esc_html__( 'Content in Grid', 'becca-core' ),
				'description'   => esc_html__( 'Set content to be in grid', 'becca-core' ),
				'options'       => becca_core_get_select_type_options_pool( 'no_yes' ),
				'default_value' => '',
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_top_area_header_height',
				'title'       => esc_html__( 'Top Area Height', 'becca-core' ),
				'description' => esc_html__( 'Enter top area height (default is 30px)', 'becca-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px', 'becca-core' ),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type' => 'text',
				'name'       => 'qodef_top_area_header_side_padding',
				'title'      => esc_html__( 'Top Area Side Padding', 'becca-core' ),
				'args'       => array(
					'suffix' => esc_html__( 'px or %', 'becca-core' ),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_set_top_area_header_content_alignment',
				'title'       => esc_html__( 'Content Alignment', 'becca-core' ),
				'description' => esc_html__( 'Set widgets content alignment inside top header area', 'becca-core' ),
				'options'     => array(
					''       => esc_html__( 'Default', 'becca-core' ),
					'center' => esc_html__( 'Center', 'becca-core' ),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_top_area_header_background_color',
				'title'       => esc_html__( 'Top Area Background Color', 'becca-core' ),
				'description' => esc_html__( 'Choose top area background color', 'becca-core' ),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_top_area_header_border_color',
				'title'       => esc_html__( 'Top Area Border Color', 'becca-core' ),
				'description' => esc_html__( 'Enter top area border color', 'becca-core' ),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_top_area_header_border_width',
				'title'       => esc_html__( 'Top Area Border Width', 'becca-core' ),
				'description' => esc_html__( 'Enter top area border width size', 'becca-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px', 'becca-core' ),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_top_area_header_border_style',
				'title'       => esc_html__( 'Top Area Border Style', 'becca-core' ),
				'description' => esc_html__( 'Choose top area border style', 'becca-core' ),
				'options'     => becca_core_get_select_type_options_pool( 'border_style' ),
			)
		);

		$custom_sidebars = becca_core_get_custom_sidebars();
		if ( ! empty( $custom_sidebars ) && count( $custom_sidebars ) > 1 ) {
			$top_area_options_section->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_top_area_header_custom_widget_area_left',
					'title'       => esc_html__( 'Choose Custom Left Widget Area for Top Area Header', 'becca-core' ),
					'description' => esc_html__( 'Choose custom widget area to display in top area header inside left widget area', 'becca-core' ),
					'options'     => $custom_sidebars,
				)
			);

			$top_area_options_section->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_top_area_header_custom_widget_area_right',
					'title'       => esc_html__( 'Choose Custom Right Widget Area for Top Area Header', 'becca-core' ),
					'description' => esc_html__( 'Choose custom widget area to display in top area header inside right widget area', 'becca-core' ),
					'options'     => $custom_sidebars,
				)
			);
		}
	}

	add_action( 'becca_core_action_after_page_header_meta_map', 'becca_core_add_top_area_meta_options', 20 );
}
