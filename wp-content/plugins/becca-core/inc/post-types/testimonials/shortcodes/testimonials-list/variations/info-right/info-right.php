<?php

if ( ! function_exists( 'becca_core_add_testimonials_list_variation_info_right' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_list_variation_info_right( $variations ) {
		$variations['info-right'] = esc_html__( 'Info Right', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_testimonials_list_layouts', 'becca_core_add_testimonials_list_variation_info_right' );
}

if ( ! function_exists( 'becca_core_add_testimonials_list_options_info_right' ) ) {
	/**
	 * Function that add additional options for variation layout
	 *
	 * @param array $options
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_list_options_info_right( $options ) {
		$info_right_options   = array();
		$gradient_color_one_option        = array(
			'field_type' => 'color',
			'name'       => 'info_right_gradient_one_color',
			'title'      => esc_html__( 'Gradient One Color', 'becca-core' ),
			'dependency' => array(
				'show' => array(
					'layout' => array(
						'values'        => 'info-right',
						'default_value' => 'default',
					),
				),
			),
			'group'      => esc_html__( 'Layout', 'becca-core' ),
		);
		$info_right_options[] = $gradient_color_one_option;

        $gradient_color_two_option        = array(
            'field_type' => 'color',
            'name'       => 'info_right_gradient_two_color',
            'title'      => esc_html__( 'Gradient Two Color', 'becca-core' ),
            'dependency' => array(
                'show' => array(
                    'layout' => array(
                        'values'        => 'info-right',
                        'default_value' => 'default',
                    ),
                ),
            ),
            'group'      => esc_html__( 'Layout', 'becca-core' ),
        );
        $info_right_options[] = $gradient_color_two_option;

		return array_merge( $options, $info_right_options );
	}

	add_filter( 'becca_core_filter_testimonials_list_extra_options', 'becca_core_add_testimonials_list_options_info_right' );
}
