<?php

if ( ! function_exists( 'becca_core_add_contact_button_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function becca_core_add_contact_button_options( $page ) {
		
		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_contact_button',
					'title'         => esc_html__( 'Enable Contact Button', 'becca-core' ),
					'default_value' => 'no',
				)
			);
			$contact_section = $page->add_section_element(
				array(
					'name'       => 'qodef_contact_section',
					'title'      => esc_html__( 'Contact Layout Section', 'becca-core' ),
					'dependency' => array(
						'hide' => array(
							'qodef_contact_button' => array(
								'values'        => 'no',
								'default_value' => ''
							)
						)
					)
				)
			);

			$contact_section->add_field_element(
				array(
					'field_type'  => 'text',
					'name'        => 'qodef_contact_button_link',
					'title'       => esc_html__( 'Contact Button Link', 'becca-core' ),
					'description' => esc_html__( 'Set link for contact button', 'becca-core' )
				)
			);
		}
	}
	
	add_action( 'becca_core_action_after_general_options_map', 'becca_core_add_contact_button_options' );
}
