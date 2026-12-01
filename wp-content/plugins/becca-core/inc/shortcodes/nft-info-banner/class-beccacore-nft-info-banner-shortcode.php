<?php

if ( ! function_exists( 'becca_core_add_nft_info_banner_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_nft_info_banner_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Nft_Info_Banner_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_nft_info_banner_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Nft_Info_Banner_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_nft_info_banner_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_nft_info_banner_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/nft-info-banner' );
			$this->set_base( 'becca_core_nft_info_banner' );
			$this->set_name( esc_html__( 'NFT Info Banner', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds NFT info banner element', 'becca-core' ) );
            $this->set_scripts(
                array(
                    'becca-main-js' => array(
                        'registered' => true,
                    ),
                )
            );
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
					'field_type' => 'text',
					'name'       => 'counter_top_start_digit',
					'title'      => esc_html__( 'Start Digit', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Top', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_top_end_digit',
                    'title'      => esc_html__( 'End Digit', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Top', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_top_step_digit',
                    'title'      => esc_html__( 'Step Between Digits', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Top', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_top_end_label',
                    'title'      => esc_html__( 'End Label', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Top', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_amount_start_digit',
                    'title'      => esc_html__( 'Start Digit', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Amount', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_amount_end_digit',
                    'title'      => esc_html__( 'End Digit', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Amount', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_amount_step_digit',
                    'title'      => esc_html__( 'Step Between Digits', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Amount', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_amount_start_label',
                    'title'      => esc_html__( 'Start Label', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Amount', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_one_bottom_start_digit',
                    'title'      => esc_html__( 'Start Digit', 'becca-core' ),
                    'group'      => esc_html__( 'Counter One Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_one_bottom_end_digit',
                    'title'      => esc_html__( 'End Digit', 'becca-core' ),
                    'group'      => esc_html__( 'Counter One Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_one_bottom_step_digit',
                    'title'      => esc_html__( 'Step Between Digits', 'becca-core' ),
                    'group'      => esc_html__( 'Counter One Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_one_bottom_start_label',
                    'title'      => esc_html__( 'Start Label', 'becca-core' ),
                    'group'      => esc_html__( 'Counter One Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_one_bottom_end_label',
                    'title'      => esc_html__( 'End Label', 'becca-core' ),
                    'group'      => esc_html__( 'Counter One Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_two_bottom_start_digit',
                    'title'      => esc_html__( 'Start Digit', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Two Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_two_bottom_end_digit',
                    'title'      => esc_html__( 'End Digit', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Two Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_two_bottom_step_digit',
                    'title'      => esc_html__( 'Step Between Digits', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Two Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_two_bottom_start_label',
                    'title'      => esc_html__( 'Start Label', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Two Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'counter_two_bottom_end_label',
                    'title'      => esc_html__( 'End Label', 'becca-core' ),
                    'group'      => esc_html__( 'Counter Two Bottom', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'background_color',
                    'title'      => esc_html__( 'Background Color', 'becca-core' ),
                    'group'      => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'repeater',
                    'name'       => 'children',
                    'title'      => esc_html__( 'Child Elements', 'becca-core' ),
                    'items'      => array(
                        array(
                            'field_type'    => 'image',
                            'name'          => 'author_image',
                            'title'         => esc_html__( 'Author Image', 'becca-core' ),
                        ),
                        array(
                            'field_type'    => 'textarea',
                            'name'          => 'svg_icon',
                            'title'         => esc_html__( 'SVG Icon', 'becca-core' ),
                        ),
                        array(
                            'field_type'  => 'text',
                            'name'        => 'svg_size',
                            'title'       => esc_html__( 'SVG Size', 'becca-core' ),
                        ),
                        array(
                            'field_type'  => 'color',
                            'name'        => 'svg_color',
                            'title'       => esc_html__( 'Icon Color', 'becca-core' ),
                            'description' => esc_html__( 'In order for color to work, you need to set inline style fill or stroke to currentColor for all svg elements on which you want to allow color change.', 'becca-core' ),
                        ),
                    ),
                )
            );

			$this->map_extra_options();
		}


        public static function call_shortcode( $params ) {
            $html = qode_framework_call_shortcode( 'becca_core_nft_info_banner', $params );
            $html = str_replace( "\n", '', $html );

            return $html;
        }

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']  = $this->get_holder_classes( $atts );
			$atts['content_styles']  = $this->get_content_styles( $atts );
            $atts['items']           = $this->parse_repeater_items( $atts['children'] );
            $atts['this_shortcode']  = $this;

			return becca_core_get_template_part( 'shortcodes/nft-info-banner', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-nft-info-banner';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';

			return implode( ' ', $holder_classes );
		}

        public function get_svg_styles( $item ) {
            $styles = array();

            if ( '' !== $item['svg_size'] ) {
                if ( qode_framework_string_ends_with_space_units( $item['svg_size'] ) ) {
                    $styles[] = 'width: ' . $item['svg_size'];
                } else {
                    $styles[] = 'width: ' . intval( $item['svg_size'] ) . 'px';
                }
            }

            if ( ! empty( $item['svg_color'] ) ) {
                $styles[] = 'color: ' . $item['svg_color'];
            }

            return $styles;
        }

		private function get_content_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['background_color'] ) ) {
				$styles[] = 'background-color: ' . $atts['background_color'];
			}

			return $styles;
		}
	}
}
