<?php

if ( ! function_exists( 'becca_core_add_testimonials_list_variation_featured_image_left' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_list_variation_featured_image_left( $variations ) {
		$variations['featured-image-left'] = esc_html__( 'Featured Image Left', 'becca-core' );

		return $variations;
	}

	add_filter( 'becca_core_filter_testimonials_list_layouts', 'becca_core_add_testimonials_list_variation_featured_image_left' );
}

if ( ! function_exists( 'becca_core_add_testimonials_list_options_featured_image_left' ) ) {
	/**
	 * Function that add additional options for variation layout
	 *
	 * @param array $options
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_list_options_featured_image_left( $options ) {
		$featured_image_left_options = array();

		$pagination_button_text = array(
			'field_type' => 'text',
			'name'       => 'featured_image_left_pagination_button_text',
			'title'      => esc_html__( 'Pagination Button Text', 'becca-core' ),
			'dependency' => array(
				'show' => array(
					'layout' => array(
						'values'        => 'featured-image-left',
						'default_value' => 'default',
					),
				),
			),
			'group'      => esc_html__( 'Layout', 'becca-core' ),
		);
		$featured_image_left_options[] = $pagination_button_text;

        $pagination_button_link = array(
            'field_type' => 'text',
            'name'       => 'featured_image_left_pagination_button_link',
            'title'      => esc_html__( 'Pagination Button Link', 'becca-core' ),
            'dependency' => array(
                'show' => array(
                    'layout' => array(
                        'values'        => 'featured-image-left',
                        'default_value' => 'default',
                    ),
                ),
            ),
            'group'      => esc_html__( 'Layout', 'becca-core' ),
        );
        $featured_image_left_options[] = $pagination_button_link;

		return array_merge( $options, $featured_image_left_options );
	}

	add_filter( 'becca_core_filter_testimonials_list_extra_options', 'becca_core_add_testimonials_list_options_featured_image_left' );
}
