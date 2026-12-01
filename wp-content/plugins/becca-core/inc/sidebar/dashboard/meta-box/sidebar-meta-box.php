<?php

if ( ! function_exists( 'becca_core_add_page_sidebar_meta_box' ) ) {
	/**
	 * Function that add general meta box options for this module
	 *
	 * @param object $page
	 */
	function becca_core_add_page_sidebar_meta_box( $page ) {

		if ( $page ) {

			$sidebar_tab = $page->add_tab_element(
				array(
					'name'        => 'tab-sidebar',
					'icon'        => 'fa fa-cog',
					'title'       => esc_html__( 'Sidebar Settings', 'becca-core' ),
					'description' => esc_html__( 'Sidebar layout settings', 'becca-core' ),
				)
			);

			$sidebar_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_page_sidebar_layout',
					'title'       => esc_html__( 'Sidebar Layout', 'becca-core' ),
					'description' => esc_html__( 'Choose a sidebar layout', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'sidebar_layouts', false ),
				)
			);

            $sidebar_tab->add_field_element(
                array(
                    'field_type'  => 'select',
                    'name'        => 'qodef_page_sidebar_border',
                    'title'       => esc_html__( 'Sidebar Style', 'becca-core' ),
                    'description' => esc_html__( 'Enable Sidebar Style', 'becca-core' ),
                    'options'     => array(
                        ''       => esc_html__( 'Default', 'becca-core' ),
                        'left' => esc_html__( 'Left Border', 'becca-core' ),
                        'right' => esc_html__( 'Right Border', 'becca-core' ),
                        'box-style' => esc_html__( 'Box Style', 'becca-core' ),
                    ),
                )
            );

			$custom_sidebars = becca_core_get_custom_sidebars();
			if ( ! empty( $custom_sidebars ) && count( $custom_sidebars ) > 1 ) {
				$sidebar_tab->add_field_element(
					array(
						'field_type'  => 'select',
						'name'        => 'qodef_page_custom_sidebar',
						'title'       => esc_html__( 'Custom Sidebar', 'becca-core' ),
						'description' => esc_html__( 'Choose a custom sidebar', 'becca-core' ),
						'options'     => $custom_sidebars,
					)
				);
			}

			$sidebar_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_page_sidebar_grid_gutter',
					'title'       => esc_html__( 'Set Grid Gutter', 'becca-core' ),
					'description' => esc_html__( 'Choose grid gutter size to set space between content and sidebar', 'becca-core' ),
					'options'     => becca_core_get_select_type_options_pool( 'items_space' ),
				)
			);

			// Hook to include additional options after module options
			do_action( 'becca_core_action_after_page_sidebar_meta_box_map', $sidebar_tab );
		}
	}

	add_action( 'becca_core_action_after_general_meta_box_map', 'becca_core_add_page_sidebar_meta_box' );
}

if ( ! function_exists( 'becca_core_add_general_page_sidebar_meta_box_callback' ) ) {
	/**
	 * Function that set current meta box callback as general callback functions
	 *
	 * @param array $callbacks
	 *
	 * @return array
	 */
	function becca_core_add_general_page_sidebar_meta_box_callback( $callbacks ) {
		$callbacks['page-sidebar'] = 'becca_core_add_page_sidebar_meta_box';

		return $callbacks;
	}

	add_filter( 'becca_core_filter_general_meta_box_callbacks', 'becca_core_add_general_page_sidebar_meta_box_callback' );
}
