<?php

if ( ! function_exists( 'becca_core_add_page_spinner_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_core_add_page_spinner_options( $page ) {

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_enable_page_spinner',
					'title'         => esc_html__( 'Enable Page Spinner', 'becca-core' ),
					'description'   => esc_html__( 'Enable Page Spinner Effect', 'becca-core' ),
					'default_value' => 'no',
				)
			);

			$spinner_section = $page->add_section_element(
				array(
					'name'       => 'qodef_page_spinner_section',
					'title'      => esc_html__( 'Page Spinner Section', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'qodef_enable_page_spinner' => array(
								'values'        => 'yes',
								'default_value' => 'no',
							),
						),
					),
				)
			);

			$spinner_section->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_page_spinner_type',
					'title'         => esc_html__( 'Select Page Spinner Type', 'becca-core' ),
					'description'   => esc_html__( 'Choose a page spinner animation style', 'becca-core' ),
					'options'       => apply_filters( 'becca_core_filter_page_spinner_layout_options', array() ),
					'default_value' => apply_filters( 'becca_core_filter_page_spinner_default_layout_option', '' ),
				)
			);

			$spinner_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_page_spinner_background_color',
					'title'       => esc_html__( 'Spinner Background Color', 'becca-core' ),
					'description' => esc_html__( 'Choose the spinner background color', 'becca-core' ),
				)
			);

			$spinner_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_page_spinner_color',
					'title'       => esc_html__( 'Spinner Color', 'becca-core' ),
					'description' => esc_html__( 'Choose the spinner color', 'becca-core' ),
				)
			);

			$spinner_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_page_spinner_color_2',
					'title'       => esc_html__( 'Spinner Color 2', 'becca-core' ),
					'description' => esc_html__( 'Choose the spinner color', 'becca-core' ),
					'dependency'    => array(
						'show' => array(
							'qodef_page_spinner_type' => array(
								'values'        => 'predefined',
								'default_value' => ''
							)
						)
					)
				)
			);

			$spinner_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_page_spinner_color_3',
					'title'       => esc_html__( 'Spinner Color 3', 'becca-core' ),
					'description' => esc_html__( 'Choose the spinner color', 'becca-core' ),
					'dependency'    => array(
						'show' => array(
							'qodef_page_spinner_type' => array(
								'values'        => 'predefined',
								'default_value' => ''
							)
						)
					)
				)
			);

			$spinner_section->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_page_spinner_color_4',
					'title'       => esc_html__( 'Spinner Color 4', 'becca-core' ),
					'description' => esc_html__( 'Choose the spinner color', 'becca-core' ),
					'dependency'    => array(
						'show' => array(
							'qodef_page_spinner_type' => array(
								'values'        => 'predefined',
								'default_value' => ''
							)
						)
					)
				)
			);

            $spinner_section->add_field_element(
                array(
                    'field_type'    => 'text',
                    'name'          => 'qodef_page_spinner_text',
                    'title'         => esc_html__( 'Spinner Text', 'becca-core' ),
                    'description'   => esc_html__( 'Enter the spinner text', 'becca-core' ),
                    'default_value' => 'becca',
                    'dependency'    => array(
                        'show' => array(
                            'qodef_page_spinner_type' => array(
                                'values'        => 'textual',
                                'default_value' => ''
                            )
                        )
                    )
                )
            );

			$spinner_section->add_field_element(
				array(
					'field_type' => 'image',
					'name'       => 'qodef_spinner_background_image',
					'title'      => esc_html__( 'Upload Spinner Background Image', 'ascella-core' ),
					'dependency' => array(
						'show' => array(
							'qodef_page_spinner_type' => array(
								'values'        => array(
									'predefined',
								),
								'default_value' => 'predefined',
							),
						),
					),
				)
			);

			$spinner_section->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_page_spinner_fade_out_animation',
					'title'         => esc_html__( 'Enable Fade Out Animation', 'becca-core' ),
					'description'   => esc_html__( 'Enabling this option will turn on fade out animation when leaving page', 'becca-core' ),
					'default_value' => 'no',
				)
			);
		}
	}

	add_action( 'becca_core_action_after_general_options_map', 'becca_core_add_page_spinner_options' );
}
