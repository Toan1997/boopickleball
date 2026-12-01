<?php

if ( ! function_exists( 'becca_core_add_counter_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_counter_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Counter_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_counter_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Counter_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_counter_layouts', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/counter' );
			$this->set_base( 'becca_core_counter' );
			$this->set_name( esc_html__( 'Counter', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays counter with provided parameters', 'becca-core' ) );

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
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'digit_decoration',
                    'title'         => esc_html__( 'Digit Decoration', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'digit_decimal_separators',
                    'title'         => esc_html__( 'Digit Decimal Separators', 'becca-core' ),
                    'description'   => esc_html__( 'Enabling this option allows printing value with thousand separators', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'digit_decoration_color',
                    'title'      => esc_html__( 'Digit Decoration Color', 'becca-core' ),
                    'group'      => esc_html__( 'Digit Decoration Style', 'becca-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'start_digit',
					'title'         => esc_html__( 'Start Digit', 'becca-core' ),
					'default_value' => 1,
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'end_digit',
					'title'         => esc_html__( 'End Digit', 'becca-core' ),
					'default_value' => 15,
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'step_digit',
					'title'      => esc_html__( 'Step Between Digits', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'step_delay',
					'title'      => esc_html__( 'Step Delay', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'digit_label_before',
                    'title'      => esc_html__( 'Digit Label Before', 'becca-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'digit_label',
					'title'      => esc_html__( 'Digit Label After', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'digit_font_size',
					'title'      => esc_html__( 'Digit Font Size', 'becca-core' ),
					'group'      => esc_html__( 'Digit Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'digit_color',
					'title'      => esc_html__( 'Digit Color', 'becca-core' ),
					'group'      => esc_html__( 'Digit Style', 'becca-core' ),
                    'dependency' => array(
                        'hide' => array(
                            'digit_gradient_fill' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'digit_gradient_fill',
                    'title'         => esc_html__( 'Digit Gradient Fill', 'becca-core' ),
                    'group'         => esc_html__( 'Digit Style', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'digit_gradient_one',
                    'title'      => esc_html__( 'Digit Gradient Color One', 'becca-core' ),
                    'group'      => esc_html__( 'Digit Style', 'becca-core' ),
                    'dependency' => array(
                        'show' => array(
                            'digit_gradient_fill' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'digit_gradient_two',
                    'title'      => esc_html__( 'Digit Gradient Color Two', 'becca-core' ),
                    'group'      => esc_html__( 'Digit Style', 'becca-core' ),
                    'dependency' => array(
                        'show' => array(
                            'digit_gradient_fill' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'title',
					'title'         => esc_html__( 'Title', 'becca-core' ),
					'default_value' => esc_html__( 'Title Text', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'title_tag',
					'title'         => esc_html__( 'Title Tag', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'title_tag' ),
					'default_value' => 'h6',
					'group'         => esc_html__( 'Title Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'title_color',
					'title'      => esc_html__( 'Title Color', 'becca-core' ),
					'group'      => esc_html__( 'Title Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'title_margin_top',
					'title'      => esc_html__( 'Title Margin Top', 'becca-core' ),
					'group'      => esc_html__( 'Title Style', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'separator_color',
                    'title'      => esc_html__( 'Separator Color', 'becca-core' ),
                    'group'      => esc_html__( 'Title Style', 'becca-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'textarea',
					'name'          => 'text',
					'title'         => esc_html__( 'Text', 'becca-core' ),
					'default_value' => esc_html__( 'Contrary to popular belief, Lorem Ipsum is not simply random text.', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'text_color',
					'title'      => esc_html__( 'Text Color', 'becca-core' ),
					'group'      => esc_html__( 'Text Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'text_margin_top',
					'title'      => esc_html__( 'Text Margin Top', 'becca-core' ),
					'group'      => esc_html__( 'Text Style', 'becca-core' ),
				)
			);
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_counter', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['data_attrs']              = $this->get_data_attrs( $atts );
			$atts['holder_classes']          = $this->get_holder_classes( $atts );
			$atts['digit_decoration_styles'] = $this->get_digit_decoration_styles( $atts );
			$atts['digit_styles']            = $this->get_digit_styles( $atts );
            $atts['separator_styles']        = $this->get_separator_styles( $atts );
			$atts['title_styles']            = $this->get_title_styles( $atts );
			$atts['text_styles']             = $this->get_text_styles( $atts );

			return becca_core_get_template_part( 'shortcodes/counter', 'variations/' . $atts['layout'] . '/templates/counter', '', $atts );
		}

		private function get_data_attrs( $atts ) {
			$data = array();

			if ( ! empty( $atts['start_digit'] ) ) {
				$data['data-start-digit'] = $atts['start_digit'];
			}

			if ( ! empty( $atts['end_digit'] ) ) {
				$data['data-end-digit'] = $atts['end_digit'];
			}

			if ( ! empty( $atts['step_digit'] ) ) {
				$data['data-step-digit'] = $atts['step_digit'];
			}

			if ( ! empty( $atts['step_delay'] ) ) {
				$data['data-step-delay'] = $atts['step_delay'];
			}

			if ( ! empty( $atts['digit_label'] ) ) {
				$data['data-digit-label'] = $atts['digit_label'];
			}

			if ( ! empty( $atts['digit_label_before'] ) ) {
				$data['data-digit-label-before'] = $atts['digit_label_before'];
			}

			if ( ! empty( $atts['digit_decimal_separators'] ) ) {
				$data['data-digit-decimal-separators'] = $atts['digit_decimal_separators'];
			}

			return $data;
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-counter';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['digit_decoration'] ) ? 'qodef-digit-decoration--' . $atts['digit_decoration'] : '';
			$holder_classes[] = ! empty( $atts['digit_gradient_fill'] ) ? 'qodef-digit-gradient--' . $atts['digit_gradient_fill'] : '';

			return implode( ' ', $holder_classes );
		}

		private function get_digit_decoration_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['digit_decoration_color'] ) ) {
				$styles[] = 'color: ' . $atts['digit_decoration_color'];
			}

			return $styles;
		}

		private function get_digit_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['digit_font_size'] ) {
				if ( qode_framework_string_ends_with_typography_units( $atts['digit_font_size'] ) ) {
					$styles[] = 'font-size: ' . $atts['digit_font_size'];
				} else {
					$styles[] = 'font-size: ' . intval( $atts['digit_font_size'] ) . 'px';
				}
			}

			if ( ! empty( $atts['digit_color'] ) ) {
				$styles[] = 'color: ' . $atts['digit_color'];
			}

            if ( ! empty( $atts['digit_gradient_fill'] ) && 'yes' === $atts['digit_gradient_fill'] ) {

                if ( ! empty( $atts['digit_gradient_one'] ) ) {
                    $styles[] = '--qode-digt-gradient-one: ' . $atts['digit_gradient_one'];
                }

                if ( ! empty( $atts['digit_gradient_two'] ) ) {
                    $styles[] = '--qode-digt-gradient-two: ' . $atts['digit_gradient_two'];
                }
            }

			return $styles;
		}

        private function get_separator_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['separator_color'] ) ) {
                $styles[] = 'background-color: ' . $atts['separator_color'];
            }

            return $styles;
        }

		private function get_title_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['title_margin_top'] ) {
				if ( qode_framework_string_ends_with_space_units( $atts['title_margin_top'] ) ) {
					$styles[] = 'margin-top: ' . $atts['title_margin_top'];
				} else {
					$styles[] = 'margin-top: ' . intval( $atts['title_margin_top'] ) . 'px';
				}
			}

			if ( ! empty( $atts['title_color'] ) ) {
				$styles[] = 'color: ' . $atts['title_color'];
			}

			return $styles;
		}

		private function get_text_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['text_margin_top'] ) {
				if ( qode_framework_string_ends_with_space_units( $atts['text_margin_top'] ) ) {
					$styles[] = 'margin-top: ' . $atts['text_margin_top'];
				} else {
					$styles[] = 'margin-top: ' . intval( $atts['text_margin_top'] ) . 'px';
				}
			}

			if ( ! empty( $atts['text_color'] ) ) {
				$styles[] = 'color: ' . $atts['text_color'];
			}

			return $styles;
		}
	}
}
