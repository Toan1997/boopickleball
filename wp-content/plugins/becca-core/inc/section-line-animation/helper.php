<?php

if ( ! function_exists( 'madelyn_core_vc_row_section_title_text' ) ) {
	/**
	 * Function that adds vertical text option to row.
	 *
	 * Hooks on madelyn_core_action_additional_vc_row_params action
	 */
	function madelyn_core_vc_row_section_title_text() {

		vc_add_param( 'vc_row',
			array(
				'type'        => 'textfield',
				'param_name'  => 'section_title_text',
				'heading'     => esc_html__( 'Section Title Text', 'madelyn-core' ),
				'group'       => esc_html__( 'Madelyn Core Settings', 'madelyn-core' ),
			)
		);


		add_action( 'madelyn_core_action_additional_vc_row_params', 'madelyn_core_vc_row_section_title_text' );
	}
}

if ( ! function_exists( 'madelyn_core_vc_row_section_title_text_add_additional_classes_on_row' ) ) {
	function madelyn_core_vc_row_section_title_text_add_additional_classes_on_row( $classes, $base, $atts ) {
		if ( $base == 'vc_row' || $base == 'vc_row_inner' ) {

			if ( $atts['section_title_text'] !== '' ) {
				$classes .= ' qodef-section-title-text--enabled';
			}
		}
		
		return $classes;
	}
	
	add_filter( 'vc_shortcodes_css_class', 'madelyn_core_vc_row_section_title_text_add_additional_classes_on_row', 10, 3 );
}
