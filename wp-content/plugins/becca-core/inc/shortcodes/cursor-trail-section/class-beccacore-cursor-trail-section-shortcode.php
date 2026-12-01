<?php

if ( ! function_exists( 'becca_core_add_cursor_trail_setion_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param $shortcodes array
	 *
	 * @return array
	 */
	function becca_core_add_cursor_trail_setion_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Cursor_Trail_Section_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_cursor_trail_setion_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Cursor_Trail_Section_Shortcode extends BeccaCore_Shortcode {
		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_cursor_trail_section_layouts', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/cursor-trail-section' );
			$this->set_base( 'becca_core_cursor_trail_section' );
			$this->set_name( esc_html__( 'Cursor Trail Section', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds cursor trail effect', 'becca-core' ) );

			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'becca-core' ),
				)
			);

			$options_map = becca_core_get_variations_options_map( $this->get_layouts() );

			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'layout',
					'title'         => esc_html__( 'Layout', 'becca-core' ),
					'options'       => $this->get_layouts(),
					'default_value' => $options_map['default_value'],
					'visibility'    => array( 'map_for_page_builder' => $options_map['visibility'] ),
				)
			);

			$this->set_option(
				array(
					'name'       => 'trail_animation',
					'field_type' => 'select',
					'title'      => esc_html__( 'Trail Color Animation', 'jimmie-core' ),
					'options'    => becca_core_get_select_type_options_pool( 'no_yes', false ),
				)
			);

			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'trail_color_1',
					'title'      => esc_html__( 'Trail Color 1', 'becca-core' ),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);

			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'trail_color_2',
					'title'      => esc_html__( 'Trail Color 2', 'becca-core' ),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);

			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'trail_color_3',
					'title'      => esc_html__( 'Trail Color 3', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'trail_animation' => array(
								'values'        => 'yes',
								'default_value' => 'no',
							),
						),
					),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);

			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'trail_color_4',
					'title'      => esc_html__( 'Trail Color 4', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'trail_animation' => array(
								'values'        => 'yes',
								'default_value' => 'no',
							),
						),
					),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_cursor_trail_section', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}


		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
			$atts['styles']         = $this->get_styles( $atts );

			return becca_core_get_template_part( 'shortcodes/cursor-trail-section', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-cursor-trail-section';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = 'yes' === $atts['trail_animation'] ? 'qodef--color-animation' : '';

			return implode( ' ', $holder_classes );
		}

		private function get_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['trail_color_1'] ) ) {
				$styles[] = '--qode-gradient-color-1: ' . $atts['trail_color_1'];
			}

			if ( ! empty( $atts['trail_color_2'] ) ) {
				$styles[] = '--qode-gradient-color-2: ' . $atts['trail_color_2'];
			}

			if ( ! empty( $atts['trail_color_3'] ) ) {
				$styles[] = '--qode-gradient-color-3: ' . $atts['trail_color_3'];
			}

			if ( ! empty( $atts['trail_color_4'] ) ) {
				$styles[] = '--qode-gradient-color-4: ' . $atts['trail_color_4'];
			}

			return $styles;
		}
	}
}
