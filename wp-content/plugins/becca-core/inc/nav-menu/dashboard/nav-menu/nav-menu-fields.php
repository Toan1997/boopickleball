<?php

if ( ! function_exists( 'becca_core_add_nav_menu_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_core_add_nav_menu_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope' => array( 'nav_menu_item' ),
				'type'  => 'nav-menu',
			)
		);

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type' => 'checkbox',
					'name'       => 'qodef-enable-mega-menu',
					'title'      => esc_html__( 'Enable Mega Menu', 'becca-core' ),
					'options'    => array(
						'enable' => esc_html__( 'Enable', 'becca-core' ),
					),
					'args'       => array(
						'depth' => 0,
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'checkbox',
					'name'       => 'qodef-enable-anchor-link',
					'title'      => esc_html__( 'Enable Anchor Link', 'becca-core' ),
					'options'    => array(
						'enable' => esc_html__( 'Enable', 'becca-core' ),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'select',
					'name'       => 'qodef-menu-item-appearance',
					'title'      => esc_html__( 'Menu Item Appearance', 'becca-core' ),
					'options'    => array(
						'none'       => esc_html__( 'None', 'becca-core' ),
						'hide-item'  => esc_html__( 'Hide Item', 'becca-core' ),
						'hide-link'  => esc_html__( 'Hide Link', 'becca-core' ),
						'hide-label' => esc_html__( 'Hide Label', 'becca-core' ),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'iconpack',
					'name'       => 'qodef-menu-item-icon-pack',
					'title'      => esc_html__( 'Icon Pack', 'becca-core' ),
					'args'       => array(
						'width' => 'thin',
					),
				)
			);

			$custom_sidebars = becca_core_get_custom_sidebars();
			if ( ! empty( $custom_sidebars ) && count( $custom_sidebars ) > 1 ) {
				$page->add_field_element(
					array(
						'field_type'  => 'select',
						'name'        => 'qodef-enable-mega-menu-widget',
						'title'       => esc_html__( 'Custom Sidebar', 'becca-core' ),
						'description' => esc_html__( 'Choose a custom sidebar to display on wide menu', 'becca-core' ),
						'options'     => $custom_sidebars,
						'args'        => array(
							'depth' => 1,
						),
					)
				);
			}
		}
	}

	add_action( 'qode_framework_action_custom_nav_menu_fields', 'becca_core_add_nav_menu_options' );
}
