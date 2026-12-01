<?php

if ( ! function_exists( 'becca_core_add_highlight_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_highlight_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Highlight_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_highlight_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Highlight_Shortcode extends BeccaCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/highlight' );
			$this->set_base( 'becca_core_highlight' );
			$this->set_name( esc_html__( 'Highlight', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays highlight with provided parameters', 'becca-core' ) );
            $this->set_scripts(
                array(
                    'gsap' => array(
                        'registered' => true,
                    ),
                    'ScrollTrigger' => array(
                        'registered' => true,
                    ),
                    'DrawSVGPlugin' => array(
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
					'field_type'    => 'select',
					'name'          => 'text_tag',
					'title'         => esc_html__( 'Text Tag', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'title_tag' ),
					'default_value' => 'p',
					'group'         => esc_html__( 'Text Style', 'becca-core' ),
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
					'field_type'  => 'text',
					'name'        => 'line_break_positions',
					'title'       => esc_html__( 'Positions of Line Break', 'becca-core' ),
					'description' => esc_html__( 'Enter the positions of the words after which you would like to create a line break. Separate the positions with commas (e.g. if you would like the first, third, and fourth word to have a line break, you would enter "1,3,4")', 'becca-core' ),
					'group'       => esc_html__( 'Text Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'disable_title_break_words',
					'title'         => esc_html__( 'Disable Text Line Break', 'becca-core' ),
					'description'   => esc_html__( 'Enabling this option will disable text line breaks for screen size 1024 and lower', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
					'default_value' => 'no',
					'group'         => esc_html__( 'Text Style', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type' => 'repeater',
                    'name'       => 'children',
                    'title'      => esc_html__( 'Image Items', 'becca-core' ),
                    'items'      => array(
                        array(
                            'field_type' => 'image',
                            'name'       => 'item_image',
                            'title'      => esc_html__( 'Item Image', 'becca-core' ),
                        ),
                        array(
                            'field_type'    => 'text',
                            'name'          => 'item_position',
                            'title'         => esc_html__( 'Positions of Image', 'becca-core' ),
                            'description'   => esc_html__( 'Enter the positions after which you wish to place image.', 'becca-core' ),
                            'default_value' => '1',
                        ),
                        array(
                            'field_type'    => 'select',
                            'name'          => 'item_line_break_after_image',
                            'title'         => esc_html__( 'Line Break After Image', 'becca-core' ),
                            'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                            'default_value' => 'no',
                        ),
                    ),
                )
            );
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'highlight_position',
					'title'       => esc_html__( 'Highlight Text Position', 'becca-core' ),
					'description' => esc_html__( 'Enter the positions of the words you would like to display as "highlight" text. Separate start and end positions with commas (e.g. if you would like to wrap from fifth to ninth words, you would enter "5,9") or if you want to highlight whole text fill -1', 'becca-core' ),
					'group'       => esc_html__( 'Text Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'highlight_color',
					'title'      => esc_html__( 'Highlight Text Color', 'becca-core' ),
					'group'      => esc_html__( 'Text Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'highlight_background_color',
					'title'      => esc_html__( 'Highlight Text Background Color', 'becca-core' ),
					'group'      => esc_html__( 'Text Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'link',
					'title'         => esc_html__( 'Link', 'becca-core' ),
					'default_value' => '',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'target',
					'title'         => esc_html__( 'Link Target', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'link_target' ),
					'default_value' => '_self',
				)
			);
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
			$atts['holder_styles']  = $this->get_holder_styles( $atts );
			$atts['text']           = $this->get_modified_title( $atts );

			return becca_core_get_template_part( 'shortcodes/highlight', 'templates/highlight', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-highlight';
			$holder_classes[] = 'yes' === $atts['disable_title_break_words'] ? 'qodef-title-break--disabled' : '';

			return implode( ' ', $holder_classes );
		}

		private function get_holder_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['text_color'] ) ) {
				$styles[] = 'color: ' . $atts['text_color'];
			}

			return $styles;
		}

        private function get_modified_title( $atts ) {
            $text               = $atts['text'];
            $text_after_prefix  = '<span class="qodef-m-text">';
            $text_before_suffix = '</span>';
            $image_line_break   = '';

            if ( ! empty( $text ) && ! empty( $atts['highlight_position'] ) ) {

                if ( ! empty( $atts['show_arrow_after_highlight_text'] ) && 'yes' === $atts['show_arrow_after_highlight_text'] ) {
                    $text_arrow = becca_core_get_svg_icon( 'highlight-arrow' );
                } else {
                    $text_arrow = '';
                }

                $highlight_styles   = $this->get_highlight_styles( $atts );
                $highlight_position = $atts['highlight_position'];
                $text_prefix        = '<span class="qodef-highlight-text" ' . qode_framework_get_inline_style( $highlight_styles ) . '>' . $text_after_prefix;
                $text_suffix        = $text_before_suffix . '<span class="qodef-svg-rounding-holder">' .  becca_core_get_svg_icon('rounding') . '</span></span>' . $text_arrow;

                $text_break         = '<br>';

                if ( '-1' === $highlight_position ) {

                    if ( ! empty( $atts['line_break_positions'] ) ) {
                        $split_title          = explode( ' ', $text );
                        $line_break_positions = explode( ',', str_replace( ' ', '', $atts['line_break_positions'] ) );

                        foreach ( $line_break_positions as $position ) {
                            $position = intval( $position );
                            if ( isset( $split_title[ $position - 1 ] ) && ! empty( $split_title[ $position - 1 ] ) ) {
                                $split_title[ $position - 1 ] = $split_title[ $position - 1 ] . $text_break;
                            }
                        }

                        $text = implode( ' ', $split_title );
                    }

                    $text = $text_prefix . $text . $text_suffix;
                } else {
                    $split_title           = explode( ' ', $text );
                    $highlight_position   = explode( ',', str_replace( ' ', '', $atts['highlight_position'] ) );
                    $line_break_positions = explode( ',', str_replace( ' ', '', $atts['line_break_positions'] ) );
                    $positions            = array_filter(
                        array(
                            'start' => isset( $highlight_position[0] ) ? $highlight_position[0] : '',
                            'end'   => isset( $highlight_position[1] ) ? $highlight_position[1] : '',
                        )
                    );
                    $positions            = array_merge( $positions, $line_break_positions );
                    asort( $positions );

                    if ( ! empty( $positions ) ) {
                        foreach ( $positions as $key => $value ) {
                            $text_prefix_html = 'start' === $key ? $text_prefix : '';
                            $text_suffix_html = 'end' === $key ? $text_suffix : '';
                            $text_break_html  = in_array( $value, $line_break_positions, true ) && 'start' !== $key && 'end' !== $key ? $text_break : '';

                            if ( isset( $split_title[ intval( $value ) - 1 ] ) && ! empty( $split_title[ intval( $value ) - 1 ] ) ) {
                                $split_title[ $value - 1 ] = $text_prefix_html . $split_title[ $value - 1 ] . $text_suffix_html . $text_break_html;
                            }
                        }

                        $text = implode( ' ', $split_title );
                    }
                }
            } else {
                $text_break = '<br>';
                if ( ! empty( $atts['line_break_positions'] ) ) {
                    $split_title          = explode( ' ', $text );
                    $line_break_positions = explode( ',', str_replace( ' ', '', $atts['line_break_positions'] ) );

                    foreach ( $line_break_positions as $position ) {
                        $position = intval( $position );
                        if ( isset( $split_title[ $position - 1 ] ) && ! empty( $split_title[ $position - 1 ] ) ) {
                            $split_title[ $position - 1 ] = $split_title[ $position - 1 ] . $text_break;
                        }
                    }

                    $text = implode( ' ', $split_title );
                }
            }

	        foreach ( $this->parse_repeater_items( $atts['children'] ) as $item ) {
		        $split_title           = explode( ' ', $text );
		        $image_original        = wp_get_attachment_image_src( $item['item_image'], 'full' );
		        $image_original['alt'] = get_post_meta( $item['item_image'], '_wp_attachment_image_alt', true );
		        if ( is_array( $image_original ) ) {
			        $item['url'] = $image_original[0];

			        if ( ! empty( $item ) ) {
				        $position = $item['item_position'];

				        if ( ! empty( $item['item_line_break_after_image'] ) && 'yes' === $item['item_line_break_after_image'] ) {
					        $image_line_break = '<br>';
				        }

				        if ( isset( $split_title[ $position - 1 ] ) && ( 0 !== $position ) ) {
					        $split_title[ $position - 1 ] = $split_title[ $position - 1 ] . ' <img src="' . esc_url( $item['url'] ) . '" alt="' . esc_attr( $image_original['alt'] ) . '"/>' . $image_line_break;
				        }
			        }

			        $text = implode( ' ', $split_title );
		        }
	        }

            return $text;
        }

            private function get_highlight_styles( $atts ) {
                $styles = array();

                if ( ! empty( $atts['highlight_color'] ) ) {
                    $styles[] = 'color: ' . $atts['highlight_color'];
                }

                return $styles;
            }
	}
}
