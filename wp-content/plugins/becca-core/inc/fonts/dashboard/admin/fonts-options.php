<?php

if ( ! function_exists( 'becca_core_add_fonts_options' ) ) {
	/**
	 * Function that add options for this module
	 */
	function becca_core_add_fonts_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope'       => BECCA_CORE_OPTIONS_NAME,
				'type'        => 'admin',
				'slug'        => 'fonts',
				'title'       => esc_html__( 'Fonts', 'becca-core' ),
				'description' => esc_html__( 'Global Fonts Options', 'becca-core' ),
				'icon'        => 'fa fa-cog',
			)
		);

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_enable_google_fonts',
					'title'         => esc_html__( 'Enable Google Fonts', 'becca-core' ),
					'default_value' => 'yes',
					'args'          => array(
						'custom_class' => 'qodef-enable-google-fonts',
					),
				)
			);

			$google_fonts_section = $page->add_section_element(
				array(
					'name'       => 'qodef_google_fonts_section',
					'title'      => esc_html__( 'Google Fonts Options', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'qodef_enable_google_fonts' => array(
								'values'        => 'yes',
								'default_value' => '',
							),
						),
					),
				)
			);

			$page_repeater = $google_fonts_section->add_repeater_element(
				array(
					'name'        => 'qodef_choose_google_fonts',
					'title'       => esc_html__( 'Google Fonts to Include', 'becca-core' ),
					'description' => esc_html__( 'Choose Google Fonts which you want to use on your website', 'becca-core' ),
					'button_text' => esc_html__( 'Add New Google Font', 'becca-core' ),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type'  => 'googlefont',
					'name'        => 'qodef_choose_google_font',
					'title'       => esc_html__( 'Google Font', 'becca-core' ),
					'description' => esc_html__( 'Choose Google Font', 'becca-core' ),
					'args'        => array(
						'include' => 'google-fonts',
					),
				)
			);

			$google_fonts_section->add_field_element(
				array(
					'field_type'  => 'checkbox',
					'name'        => 'qodef_google_fonts_weight',
					'title'       => esc_html__( 'Google Fonts Weight', 'becca-core' ),
					'description' => esc_html__( 'Choose a default Google Fonts weights for your website. Impact on page load time', 'becca-core' ),
					'options'     => array(
						'100'  => esc_html__( '100 Thin', 'becca-core' ),
						'100i' => esc_html__( '100 Thin Italic', 'becca-core' ),
						'200'  => esc_html__( '200 Extra-Light', 'becca-core' ),
						'200i' => esc_html__( '200 Extra-Light Italic', 'becca-core' ),
						'300'  => esc_html__( '300 Light', 'becca-core' ),
						'300i' => esc_html__( '300 Light Italic', 'becca-core' ),
						'400'  => esc_html__( '400 Regular', 'becca-core' ),
						'400i' => esc_html__( '400 Regular Italic', 'becca-core' ),
						'500'  => esc_html__( '500 Medium', 'becca-core' ),
						'500i' => esc_html__( '500 Medium Italic', 'becca-core' ),
						'600'  => esc_html__( '600 Semi-Bold', 'becca-core' ),
						'600i' => esc_html__( '600 Semi-Bold Italic', 'becca-core' ),
						'700'  => esc_html__( '700 Bold', 'becca-core' ),
						'700i' => esc_html__( '700 Bold Italic', 'becca-core' ),
						'800'  => esc_html__( '800 Extra-Bold', 'becca-core' ),
						'800i' => esc_html__( '800 Extra-Bold Italic', 'becca-core' ),
						'900'  => esc_html__( '900 Ultra-Bold', 'becca-core' ),
						'900i' => esc_html__( '900 Ultra-Bold Italic', 'becca-core' ),
					),
				)
			);

			$google_fonts_section->add_field_element(
				array(
					'field_type'  => 'checkbox',
					'name'        => 'qodef_google_fonts_subset',
					'title'       => esc_html__( 'Google Fonts Style', 'becca-core' ),
					'description' => esc_html__( 'Choose a default Google Fonts style for your website. Impact on page load time', 'becca-core' ),
					'options'     => array(
						'latin'        => esc_html__( 'Latin', 'becca-core' ),
						'latin-ext'    => esc_html__( 'Latin Extended', 'becca-core' ),
						'cyrillic'     => esc_html__( 'Cyrillic', 'becca-core' ),
						'cyrillic-ext' => esc_html__( 'Cyrillic Extended', 'becca-core' ),
						'greek'        => esc_html__( 'Greek', 'becca-core' ),
						'greek-ext'    => esc_html__( 'Greek Extended', 'becca-core' ),
						'vietnamese'   => esc_html__( 'Vietnamese', 'becca-core' ),
					),
				)
			);

			$page_repeater = $page->add_repeater_element(
				array(
					'name'        => 'qodef_custom_fonts',
					'title'       => esc_html__( 'Custom Fonts', 'becca-core' ),
					'description' => esc_html__( 'Add custom fonts', 'becca-core' ),
					'button_text' => esc_html__( 'Add New Custom Font', 'becca-core' ),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'file',
					'name'       => 'qodef_custom_font_ttf',
					'title'      => esc_html__( 'Custom Font TTF', 'becca-core' ),
					'args'       => array(
						'allowed_type' => 'application/octet-stream',
					),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'file',
					'name'       => 'qodef_custom_font_otf',
					'title'      => esc_html__( 'Custom Font OTF', 'becca-core' ),
					'args'       => array(
						'allowed_type' => 'application/octet-stream',
					),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'file',
					'name'       => 'qodef_custom_font_woff',
					'title'      => esc_html__( 'Custom Font WOFF', 'becca-core' ),
					'args'       => array(
						'allowed_type' => 'application/octet-stream',
					),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'file',
					'name'       => 'qodef_custom_font_woff2',
					'title'      => esc_html__( 'Custom Font WOFF2', 'becca-core' ),
					'args'       => array(
						'allowed_type' => 'application/octet-stream',
					),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_custom_font_name',
					'title'      => esc_html__( 'Custom Font Name', 'becca-core' ),
				)
			);

			// Hook to include additional options after module options
			do_action( 'becca_core_action_after_page_fonts_options_map', $page );
		}
	}

	add_action( 'becca_core_action_default_options_init', 'becca_core_add_fonts_options', becca_core_get_admin_options_map_position( 'fonts' ) );
}
