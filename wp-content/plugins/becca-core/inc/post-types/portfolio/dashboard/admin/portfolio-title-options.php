<?php

if ( ! function_exists( 'becca_core_add_portfolio_title_options' ) ) {
	/**
	 * Function that add title options for portfolio module
	 */
	function becca_core_add_portfolio_title_options( $tab ) {

		if ( $tab ) {
			$tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_enable_portfolio_title',
					'title'       => esc_html__( 'Enable Title on Portfolio Single', 'becca-core' ),
					'description' => esc_html__( 'Use this option to enable/disable portfolio single title', 'becca-core' ),
					'options'     => becca_core_get_select_type_options_pool( 'yes_no' ),
				)
			);

			$tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_set_portfolio_title_area_in_grid',
					'title'       => esc_html__( 'Portfolio Title in Grid', 'becca-core' ),
					'description' => esc_html__( 'Enabling this option will set portfolio title area to be in grid', 'becca-core' ),
					'options'     => becca_core_get_select_type_options_pool( 'yes_no' ),
				)
			);
		}
	}

	add_action( 'becca_core_action_after_portfolio_options_single', 'becca_core_add_portfolio_title_options' );
}
