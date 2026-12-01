<?php

if ( ! function_exists( 'becca_core_add_store_buttons_shortcode' ) ) {
	/**
	 * Function that isadding shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes - Array of registered shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_store_buttons_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Store_Buttons_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_store_buttons_shortcode', 9 );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Store_Buttons_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_store_buttons_layouts', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/store-buttons' );
			$this->set_base( 'becca_core_store_buttons' );
			$this->set_name( esc_html__( 'Store Buttons', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays store buttons with provided parameters', 'becca-core' ) );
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
					'name'          => 'button_layout',
					'title'         => esc_html__( 'Layout', 'becca-core' ),
					'options'       => $this->get_layouts(),
					'default_value' => $options_map['default_value'],
					'visibility'    => array(
						'map_for_page_builder' => $options_map['visibility'],
						'map_for_widget'       => $options_map['visibility'],
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'select',
					'name'       => 'size',
					'title'      => esc_html__( 'Size', 'becca-core' ),
					'options'    => array(
						''      => esc_html__( 'Normal', 'becca-core' ),
						'small' => esc_html__( 'Small', 'becca-core' ),
						'big'   => esc_html__( 'Big', 'becca-core' ),
					),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'app_store_small_text',
					'title'         => esc_html__( 'App Store Small Text', 'becca-core' ),
					'default_value' => esc_html__( 'Download on the', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'app_store_text',
					'title'         => esc_html__( 'App Store Text', 'becca-core' ),
					'default_value' => esc_html__( 'App Store', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'app_store_link',
					'title'      => esc_html__( 'App Store Link', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'app_store_color',
					'title'      => esc_html__( 'App Store Text Color', 'becca-core' ),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'app_store_background_color',
					'title'      => esc_html__( 'App Store Background Color', 'becca-core' ),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);


			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'play_store_small_text',
					'title'         => esc_html__( 'Play Store Small Text', 'becca-core' ),
					'default_value' => esc_html__( 'Get it on', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'play_store_text',
					'title'         => esc_html__( 'Play Store Text', 'becca-core' ),
					'default_value' => esc_html__( 'Google Play', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'play_store_link',
					'title'      => esc_html__( 'Play Store Link', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'play_store_color',
					'title'      => esc_html__( 'Play Store Text Color', 'becca-core' ),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'play_store_background_color',
					'title'      => esc_html__( 'Play Store Background Color', 'becca-core' ),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'shadow_hover_color',
					'title'      => esc_html__( 'Play Store Shadow Hover Color', 'becca-core' ),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'title'         => esc_html__( 'Hide Border', 'marity-core' ),
					'name'          => 'hide_border',
					'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
					'default_value' => 'no',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'html_type',
					'title'         => esc_html__( 'HTML Type', 'becca-core' ),
					'options'       => array(
						'default' => esc_html__( 'Default', 'becca-core' ),
						'input'   => esc_html__( 'Input', 'becca-core' ),
						'submit'  => esc_html__( 'Submit', 'becca-core' ),
					),
					'default_value' => 'default',
					'visibility'    => array(
						'map_for_page_builder' => false,
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'input_name',
					'title'      => esc_html__( 'Input Name', 'becca-core' ),
					'visibility' => array(
						'map_for_page_builder' => false,
					),
				)
			);
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_store_buttons', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']    = $this->get_holder_classes( $atts );
			$atts['app_store_styles']  = $this->get_app_store_styles( $atts );
			$atts['play_store_styles'] = $this->get_play_store_styles( $atts );

			return becca_core_get_template_part( 'shortcodes/store-buttons', 'variations/' . $atts['button_layout'] . '/templates/' . $atts['html_type'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-store-buttons';
			$holder_classes[] = ! empty( $atts['button_layout'] ) ? 'qodef-layout--' . $atts['button_layout'] : '';
			$holder_classes[] = ! empty( $atts['hide_border'] ) ? 'qodef-hide-border--' . $atts['hide_border'] : '';
			$holder_classes[] = ! empty( $atts['size'] ) ? 'qodef-size--' . $atts['size'] : '';
			$holder_classes[] = 'default' === $atts['html_type'] ? 'qodef-html--link' : '';
			$holder_classes[] = 'submit' === $atts['html_type'] ? 'qodef-submit--link' : '';

			return implode( ' ', $holder_classes );
		}

		private function get_app_store_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['shadow_hover_color'] ) ) {
				$styles[] = '--qode-shadow-color: ' . $atts['shadow_hover_color'];
			}

			if ( ! empty( $atts['app_store_color'] ) ) {
				$styles[] = '--app-store-color: ' . $atts['app_store_color'];
			}

			if ( ! empty( $atts['app_store_background_color'] ) ) {
				$styles[] = '--app-store-background-color: ' . $atts['app_store_background_color'];
			}

			return $styles;
		}

		private function get_play_store_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['play_store_color'] ) ) {
				$styles[] = '--play-store-color: ' . $atts['play_store_color'];
			}

			if ( ! empty( $atts['play_store_background_color'] ) ) {
				$styles[] = '--play-store-background-color: ' . $atts['play_store_background_color'];
			}

			return $styles;
		}
	}
}
