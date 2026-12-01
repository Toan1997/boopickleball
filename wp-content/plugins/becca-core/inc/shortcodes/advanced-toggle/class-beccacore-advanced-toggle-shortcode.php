<?php

if ( ! function_exists( 'becca_core_advanced_toggle_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_advanced_toggle_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Advanced_Toggle_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_advanced_toggle_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Advanced_Toggle_Shortcode extends BeccaCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/advanced-toggle' );
			$this->set_base( 'becca_core_advanced_toggle' );
			$this->set_name( esc_html__( 'Advanced Toggle', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds advanced toggle', 'becca-core' ) );

			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'main_title',
                    'title'         => esc_html__( 'Main Title', 'becca-core' ),
                    'default_value' => esc_html__( 'Pricing Plans', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'main_title_tag',
                    'title'         => esc_html__( 'Main Title Tag', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'title_tag' ),
                    'default_value' => 'h2',
                    'group'         => esc_html__( 'Main Title Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'main_title_color',
                    'title'      => esc_html__( 'Main Title Color', 'becca-core' ),
                    'group'      => esc_html__( 'Main Title Style', 'becca-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'first_title',
					'title'         => esc_html__( 'First Title', 'becca-core' ),
					'default_value' => esc_html__( 'First Title', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'second_title',
					'title'         => esc_html__( 'Second Title', 'becca-core' ),
					'default_value' => esc_html__( 'Second Title', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'first_section',
					'title'         => esc_html__( 'Select First Section Template', 'becca-core' ),
					'default_value' => '0',
					'options'       => becca_core_generate_elementor_templates_control(),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'second_section',
					'title'         => esc_html__( 'Select Second Section Template', 'becca-core' ),
					'default_value' => '0',
					'options'       => becca_core_generate_elementor_templates_control(),
				)
			);
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			//fixed atts
            $atts['switcher_style'] = 'button';

			$atts['holder_classes']    = $this->get_holder_classes( $atts );
            $atts['main_title_styles'] = $this->get_main_title_styles( $atts );

			return becca_core_get_template_part( 'shortcodes/advanced-toggle', 'templates/advanced-toggle', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-advanced-toggle';
			$holder_classes[] = ! empty( $atts['switcher_style'] ) ? 'qodef-switcher--' . $atts['switcher_style'] : '';

			return implode( ' ', $holder_classes );
		}

        private function get_main_title_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['main_title_color'] ) ) {
                $styles[] = 'color: ' . $atts['main_title_color'];
            }

            return $styles;
        }
	}
}
