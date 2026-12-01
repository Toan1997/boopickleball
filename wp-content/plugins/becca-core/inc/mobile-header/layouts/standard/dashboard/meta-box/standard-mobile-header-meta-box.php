<?php

if ( ! function_exists( 'becca_core_add_standard_mobile_header_meta' ) ) {
	/**
	 * Function that add additional header layout meta box options
	 *
	 * @param object $page
	 */
	function becca_core_add_standard_mobile_header_meta( $page ) {

		$section = $page->add_section_element(
			array(
				'name'       => 'qodef_standard_mobile_header_section',
				'title'      => esc_html__( 'Standard Mobile Header', 'becca-core' ),
				'dependency' => array(
					'show' => array(
						'qodef_mobile_header_layout' => array(
							'values'        => array( '', 'standard' ),
							'default_value' => '',
						),
					),
				),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_standard_mobile_header_height',
				'title'       => esc_html__( 'Header Height', 'becca-core' ),
				'description' => esc_html__( 'Enter header height', 'becca-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px', 'becca-core' ),
				),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_standard_mobile_header_side_padding',
				'title'       => esc_html__( 'Header Side Padding', 'becca-core' ),
				'description' => esc_html__( 'Enter side padding for header area', 'becca-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px or %', 'becca-core' ),
				),
				'dependency'  => array(
					'show' => array(
						'qodef_mobile_header_in_grid' => array(
							'values'        => 'no',
							'default_value' => 'no',
						),
					),
				),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_standard_mobile_header_background_color',
				'title'       => esc_html__( 'Header Background Color', 'becca-core' ),
				'description' => esc_html__( 'Enter header background color', 'becca-core' ),
			)
		);
	}

	add_action( 'becca_core_action_after_page_mobile_header_meta_map', 'becca_core_add_standard_mobile_header_meta', 10, 2 );
}
