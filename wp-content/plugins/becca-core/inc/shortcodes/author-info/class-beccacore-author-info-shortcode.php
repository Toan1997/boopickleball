<?php

if ( ! function_exists( 'becca_core_add_author_info_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_author_info_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Author_Info_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_author_info_shortcode', 9 );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Author_Info_Shortcode extends BeccaCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/author-info' );
			$this->set_base( 'becca_core_author_info' );
			$this->set_name( esc_html__( 'Author Info', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays author info with provided parameters', 'becca-core' ) );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'becca-core' ),
				)
			);
			$this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'author_username',
                    'title'      => esc_html__( 'Author Username', 'becca-core' ),
                )
			);
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'author_name_line_break_positions',
                    'title'       => esc_html__( 'Positions of Line Break', 'becca-core' ),
                    'description' => esc_html__( 'Enter the positions of the words after which you would like to create a line break. Separate the positions with commas (e.g. if you would like the first, third, and fourth word to have a line break, you would enter "1,3,4")', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'disable_author_link',
                    'title'         => esc_html__( 'Disable Author Link', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'author_custom_link',
                    'title'       => esc_html__( 'Author Custom Link', 'becca-core' ),
                    'description' => esc_html__( 'Default link will open author posts list.', 'becca-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'disable_author_link' => array(
                                'values'        => 'no',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'textarea',
                    'name'        => 'author_custom_description',
                    'title'       => esc_html__( 'Author Custom Description', 'becca-core' ),
                    'description' => esc_html__( 'Default description if specified is Biographical Info from user profile.', 'becca-core' ),
                )
            );
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_author_info', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes'] = $this->get_holder_classes( $atts );

			return becca_core_get_template_part( 'shortcodes/author-info', 'templates/author-info', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-author-info';

			return implode( ' ', $holder_classes );
		}
	}
}
