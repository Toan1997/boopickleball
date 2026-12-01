<?php

if ( ! function_exists( 'becca_core_add_testimonials_meta_box' ) ) {
	/**
	 * Function that adds fields for testimonials
	 */
	function becca_core_add_testimonials_meta_box() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope' => array( 'testimonials' ),
				'type'  => 'meta',
				'slug'  => 'testimonials',
				'title' => esc_html__( 'Testimonials Parameters', 'becca-core' ),
			)
		);

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_testimonials_title',
					'title'      => esc_html__( 'Title', 'becca-core' ),
				)
			);

            $page->add_field_element(
                array(
                    'field_type'    => 'select',
                    'name'          => 'qodef_testimonials_rating',
                    'title'         => esc_html__( 'Rating', 'becca-core' ),
                    'options'       => array(
                        '0' => esc_html__( '0', 'becca-core' ),
                        '1' => esc_html__( '1', 'becca-core' ),
                        '2' => esc_html__( '2', 'becca-core' ),
                        '3'   => esc_html__( '3', 'becca-core' ),
                        '4'   => esc_html__( '4', 'becca-core' ),
                        '5'   => esc_html__( '5', 'becca-core' ),
                    ),
                    'default_value' => '0'
                )
            );

			$page->add_field_element(
				array(
					'field_type' => 'textarea',
					'name'       => 'qodef_testimonials_text',
					'title'      => esc_html__( 'Text', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_testimonials_author',
					'title'      => esc_html__( 'Author', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_testimonials_author_job',
					'title'      => esc_html__( 'Author Job Title', 'becca-core' ),
				)
			);

            $page->add_field_element(
                array(
                    'field_type' => 'image',
                    'name'       => 'qodef_author_logo_image',
                    'title'      => esc_html__( 'Author Logo Image', 'becca-core' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'  => 'image',
                    'name'        => 'qodef_author_avatar_image',
                    'title'       => esc_html__( 'Author Avatar Image', 'becca-core' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'  => 'text',
                    'name'        => 'qodef_author_button_text',
                    'title'       => esc_html__( 'Button Text', 'becca-core' ),
                    'description' => esc_html__( 'Used in testimonials preview slider widget.', 'becca-core' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'  => 'text',
                    'name'        => 'qodef_author_button_link',
                    'title'       => esc_html__( 'Button Link', 'becca-core' ),
                    'description' => esc_html__( 'Used in testimonials preview slider widget.', 'becca-core' ),
                )
            );

			// Hook to include additional options after module options
			do_action( 'becca_core_action_after_testimonials_meta_box_map', $page );
		}
	}

	add_action( 'becca_core_action_default_meta_boxes_init', 'becca_core_add_testimonials_meta_box' );
}
