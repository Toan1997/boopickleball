<?php

if ( ! function_exists( 'becca_core_add_404_page_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_core_add_404_page_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope'       => BECCA_CORE_OPTIONS_NAME,
				'type'        => 'admin',
				'slug'        => '404',
				'icon'        => 'fa fa-book',
				'title'       => esc_html__( '404', 'becca-core' ),
				'description' => esc_html__( 'Global 404 Page Options', 'becca-core' ),
			)
		);

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_enable_404_page_title',
					'title'         => esc_html__( 'Enable Page Title', 'becca-core' ),
					'description'   => esc_html__( 'Use this option to enable/disable page title on 404 page', 'becca-core' ),
					'default_value' => 'no',
				)
			);

			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_enable_404_page_footer',
					'title'         => esc_html__( 'Enable Page Footer', 'becca-core' ),
					'description'   => esc_html__( 'Use this option to enable/disable page footer on 404 page', 'becca-core' ),
					'default_value' => 'yes',
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_404_page_background_color',
					'title'       => esc_html__( 'Background Color', 'becca-core' ),
					'description' => esc_html__( 'Enter 404 page area background color', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'image',
					'name'        => 'qodef_404_page_background_image',
					'title'       => esc_html__( 'Background Image', 'becca-core' ),
					'description' => esc_html__( 'Enter 404 page area background image', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_404_page_title',
					'title'      => esc_html__( 'Title Label', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'color',
					'name'       => 'qodef_404_page_title_color',
					'title'      => esc_html__( 'Title Color', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_404_page_text',
					'title'      => esc_html__( 'Text Label', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'color',
					'name'       => 'qodef_404_page_text_color',
					'title'      => esc_html__( 'Text Color', 'becca-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_404_page_button_text',
					'title'      => esc_html__( 'Button Text', 'becca-core' ),
				)
			);

            $page->add_field_element(
                array(
                    'field_type'  => 'image',
                    'name'        => 'qodef_404_page_image',
                    'title'       => esc_html__( 'Image', 'becca-core' ),
                    'description' => esc_html__( 'Enter 404 page area image', 'becca-core' ),
                    'default_value' => defined( 'BECCA_ASSETS_ROOT' ) ? BECCA_ASSETS_ROOT . '/img/404.png' : '',
                )
            );

            $section_info = $page->add_section_element(
                array(
                    'name'        => 'qodef_404_info_section',
                    'title'       => esc_html__( 'Info Settings', 'becca-core' ),
                    'description' => esc_html__( 'Info that will be displayed on 404 page', 'becca-core' ),
                )
            );

            $info_items_repeater = $section_info->add_repeater_element(
                array(
                    'name'        => 'qodef_404_info_items',
                    'title'       => esc_html__( 'Info Items', 'becca-core' ),
                    'description' => esc_html__( 'Enter additional info for portoflio item', 'becca-core' ),
                    'button_text' => esc_html__( 'Add Item', 'becca-core' ),
                )
            );

            $info_items_repeater->add_field_element(
                array(
                    'field_type' => 'text',
                    'name'       => 'qodef_info_error_value',
                    'title'      => esc_html__( 'Item Text', 'becca-core' ),
                )
            );

            $info_items_repeater->add_field_element(
                array(
                    'field_type' => 'text',
                    'name'       => 'qodef_info_error_link',
                    'title'      => esc_html__( 'Item Link', 'becca-core' ),
                )
            );

			// Hook to include additional options after module options
			do_action( 'becca_core_action_after_404_page_options_map', $page );
		}
	}

	add_action( 'becca_core_action_default_options_init', 'becca_core_add_404_page_options', becca_core_get_admin_options_map_position( '404' ) );
}
