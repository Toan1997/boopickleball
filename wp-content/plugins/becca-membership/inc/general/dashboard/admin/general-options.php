<?php

if ( ! function_exists( 'becca_membership_add_general_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_membership_add_general_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope'       => BECCA_CORE_OPTIONS_NAME,
				'type'        => 'admin',
				'slug'        => 'membership',
				'icon'        => 'fa fa-envelope',
				'title'       => esc_html__( 'Membership', 'becca-membership' ),
				'description' => esc_html__( 'Membership Settings', 'becca-membership' ),
			)
		);

		if ( $page ) {

            $page->add_field_element(
                array(
                    'field_type'    => 'select',
                    'name'          => 'qodef_membership_decoration_images',
                    'title'         => esc_html__( 'Decoration Images', 'becca-membership' ),
                    'description'   => esc_html__( 'Show login modal decoration images.', 'becca-membership' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                )
            );

            $page->add_field_element(
                array(
                    'field_type'    => 'image',
                    'name'          => 'qodef_decoration_image_one',
                    'title'         => esc_html__( 'Image One', 'becca-membership' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'    => 'image',
                    'name'          => 'qodef_decoration_image_two',
                    'title'         => esc_html__( 'Image Two', 'becca-membership' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'    => 'image',
                    'name'          => 'qodef_decoration_image_three',
                    'title'         => esc_html__( 'Image Three', 'becca-membership' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'  => 'text',
                    'name'        => 'qodef_membership_login_intro_text',
                    'title'       => esc_html__( 'Login Intro Text', 'becca-membership' ),
                    'description' => esc_html__( 'Enter login modal intro text positioned above login form.', 'becca-membership' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'  => 'text',
                    'name'        => 'qodef_membership_login_text',
                    'title'       => esc_html__( 'Login Text', 'becca-membership' ),
                    'description' => esc_html__( 'Enter login modal text which is linking to sign up form.', 'becca-membership' ),
                )
            );

			$page->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_membership_privacy_policy_text',
					'title'       => esc_html__( 'Privacy Policy Text', 'becca-membership' ),
					'description' => esc_html__( 'Enter privacy policy text for registration modal form', 'becca-membership' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_membership_privacy_policy_link',
					'title'       => esc_html__( 'Privacy Policy Link', 'becca-membership' ),
					'description' => esc_html__( 'Choose "Privacy Policy Link" page to link from registration modal form', 'becca-membership' ),
					'options'     => qode_framework_get_pages( true ),
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_membership_privacy_policy_link_text',
					'title'       => esc_html__( 'Privacy Policy Link Text', 'becca-membership' ),
					'description' => esc_html__( 'Enter privacy policy link text for registration modal form. Default value is "privacy policy"', 'becca-membership' ),
				)
			);

            $page->add_field_element(
                array(
                    'field_type'  => 'textarea',
                    'name'        => 'qodef_membership_register_form_shortcode_text',
                    'title'       => esc_html__( 'Shortcode Register Text', 'becca-membership' ),
                    'description' => esc_html__( 'Enter register form info text for widget element', 'becca-membership' ),
                )
            );

			// Hook to include additional options after module options
			do_action( 'becca_membership_action_after_membership_options_map', $page );
		}
	}

	add_action( 'becca_core_action_default_options_init', 'becca_membership_add_general_options', 70 );
}
