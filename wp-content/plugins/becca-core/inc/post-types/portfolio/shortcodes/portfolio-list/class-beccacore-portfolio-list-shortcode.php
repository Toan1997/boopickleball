<?php

if ( ! function_exists( 'becca_core_add_portfolio_list_shortcode' ) ) {
	/**
	 * Function that isadding shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes - Array of registered shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_portfolio_list_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Portfolio_List_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_portfolio_list_shortcode' );
}

if ( class_exists( 'BeccaCore_List_Shortcode' ) ) {
	class BeccaCore_Portfolio_List_Shortcode extends BeccaCore_List_Shortcode {

		public function __construct() {
			$this->set_post_type( 'portfolio-item' );
			$this->set_post_type_taxonomy( 'portfolio-category' );
			$this->set_post_type_additional_taxonomies( array( 'portfolio-tag' ) );
			$this->set_layouts( apply_filters( 'becca_core_filter_portfolio_list_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_portfolio_list_extra_options', array() ) );
			$this->set_hover_animation_options( apply_filters( 'becca_core_filter_portfolio_list_hover_animation_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_CPT_URL_PATH . '/portfolio/shortcodes/portfolio-list' );
			$this->set_base( 'becca_core_portfolio_list' );
			$this->set_name( esc_html__( 'Portfolio List', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays list of portfolios', 'becca-core' ) );
			$this->set_scripts( apply_filters( 'becca_core_filter_portfolio_list_register_assets', array() ) );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'skin',
                    'title'      => esc_html__( 'Skin', 'becca-core' ),
                    'options'    => becca_core_get_select_type_options_pool( 'shortcode_skin' ),
                )
            );
			$this->map_list_options(
                array(
                    'include_slider_option' => array('slider_drag_cursor', 'slider_hidden_slides'),
                )
            );
			$this->map_query_options( array( 'post_type' => $this->get_post_type() ) );
			$this->map_layout_options(
				array(
					'layouts'          => $this->get_layouts(),
					'hover_animations' => $this->get_hover_animation_options(),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'custom_margin',
					'title'         => esc_html__( 'Use Item Custom Margin', 'becca-core' ),
					'description'   => esc_html__( 'If you set this option to “Yes”, the margin values defined in the Portfolio Item Custom Margin field will be applied', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
					'default_value' => 'no',
					'dependency'    => array(
						'show' => array(
							'behavior' => array(
								'values'        => array( 'columns', 'masonry' ),
								'default_value' => 'columns',
							),
						),
					),
					'group'         => esc_html__( 'Layout', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'enable_top_info',
                    'title'         => esc_html__( 'Enable Top Info', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'group'         => esc_html__( 'Top Info', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'top_info_padding',
                    'title'       => esc_html__( 'Top Info Padding', 'becca-core' ),
                    'description' => esc_html__( 'Insert padding in format: top right bottom left (applicable on tablet screen sizes and above).', 'becca-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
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
                    'name'          => 'top_info_title',
                    'title'         => esc_html__( 'Top Info Title', 'becca-core' ),
                    'default_value' => esc_html__( 'Our Projects', 'becca-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'top_info_more_text',
                    'title'         => esc_html__( 'Top Info More Text', 'becca-core' ),
                    'default_value' => esc_html__( 'Read All', 'becca-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'top_info_more_link',
                    'title'         => esc_html__( 'Top Info More Link', 'becca-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'top_info_more_target',
                    'title'         => esc_html__( 'Top Info More Target', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'link_target' ),
                    'default_value' => '_self',
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'centered_auto_slider',
                    'title'         => esc_html__( 'Centered auto Slider', 'becca-core' ),
                    'description'   => esc_html__( 'When enabled, Number of Columns and Columns Responsive options won\'t take effect.', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no' ),
                    'default_value' => 'no',
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'slider',
                                'default_value' => 'columns',
                            ),
                        ),
                    ),
                )
            );
			$this->set_option(
				array(
					'name'       => 'cursor_trail_effect',
					'field_type' => 'select',
					'title'      => esc_html__( 'Cursor Trail Effect', 'jimmie-core' ),
					'options'    => becca_core_get_select_type_options_pool( 'yes_no', false ),
					'dependency' => array(
						'hide' => array(
							'behavior' => array(
								'values'        => 'slider',
								'default_value' => 'columns',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'trail_color_1',
					'title'      => esc_html__( 'Trail Color 1', 'becca-core' ),
					'dependency' => array(
						'hide' => array(
							'cursor_trail_effect' => array(
								'values'        => 'no',
								'default_value' => 'yes',
							),
						),
					),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'trail_color_2',
					'title'      => esc_html__( 'Trail Color 2', 'becca-core' ),
					'dependency' => array(
						'hide' => array(
							'cursor_trail_effect' => array(
								'values'        => 'no',
								'default_value' => 'yes',
							),
						),
					),
					'group'      => esc_html__( 'Style', 'becca-core' ),
				)
			);

			$this->map_additional_options();
			$this->map_extra_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_portfolio_list', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function load_assets() {
			parent::load_assets();

			do_action( 'becca_core_action_portfolio_list_load_assets', $this->get_atts() );
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts = $this->get_atts();

            if ( 'yes' === $atts['centered_auto_slider'] ) {
                $atts['columns']         = 'auto';
                $atts['slider_centered'] = 'yes';

                $atts['columns_responsive'] = 'custom';
                $atts['columns_1440']       = 'auto';
                $atts['columns_1366']       = 'auto';
                $atts['columns_1024']       = 'auto';
                $atts['columns_768']        = 'auto';
                $atts['columns_680']        = 'auto';
                $atts['columns_480']        = 1;
            }

			$atts['post_type']       = $this->get_post_type();
			$atts['taxonomy_filter'] = $this->get_post_type_filter_taxonomy( $atts );

			// Additional query args
			$atts['additional_query_args'] = $this->get_additional_query_args( $atts );

			$atts['query_result']   = new WP_Query( becca_core_get_query_params( $atts ) );
			$atts['holder_classes'] = $this->get_holder_classes( $atts );
            $atts['top_info_styles'] = $this->get_top_info_styles( $atts );
			$atts['slider_attr']    = $this->get_slider_data( $atts );
			$atts['data_attr']      = becca_core_get_pagination_data( BECCA_CORE_REL_PATH, 'post-types/portfolio/shortcodes', 'portfolio-list', 'portfolio', $atts );

			$atts['this_shortcode'] = $this;

			return becca_core_get_template_part( 'post-types/portfolio/shortcodes/portfolio-list', 'templates/content', $atts['behavior'], $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-portfolio-list';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-item-layout--' . $atts['layout'] : '';
            $holder_classes[] = ! empty( $atts['centered_auto_slider'] ) && 'yes' === $atts['centered_auto_slider'] ? 'qodef--centered-auto-slider' : '';
            $holder_classes[] = ! empty( $atts['slider_loop'] ) && 'no' === $atts['slider_loop'] ? 'qodef--slider-loop-no' : '';
            $holder_classes[] = ! empty( $atts['skin'] ) ? 'qodef-skin--' . $atts['skin'] : '';
			$holder_classes[] = 'yes' === $atts['cursor_trail_effect'] ? 'qodef--has-cursor-trail-effect' : '';

            if ( isset( $atts['slider_drag_cursor'] ) && 'yes' === $atts['slider_drag_cursor'] ) {
                $holder_classes[] = 'qodef--drag-cursor';
            }

			$list_classes            = $this->get_list_classes( $atts );
			$hover_animation_classes = $this->get_hover_animation_classes( $atts );
			$holder_classes          = array_merge( $holder_classes, $list_classes, $hover_animation_classes );

			return implode( ' ', $holder_classes );
		}

		public function get_item_classes( $atts ) {
			$item_classes = $this->init_item_classes();

			$list_item_classes = $this->get_list_item_classes( $atts );

			if ( isset( $atts['custom_margin'] ) && 'yes' === $atts['custom_margin'] ) {
				$list_item_classes[] = 'qodef-custom-margin';
			}

			$item_classes = array_merge( $item_classes, $list_item_classes );

			return implode( ' ', $item_classes );
		}

		public function get_title_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['text_transform'] ) ) {
				$styles[] = 'text-transform: ' . $atts['text_transform'];
			}

			return $styles;
		}

		public function get_list_item_style( $atts ) {
			$styles = array();

			if ( isset( $atts['custom_margin'] ) && 'yes' === $atts['custom_margin'] ) {
				$margin = get_post_meta( get_the_ID(), 'qodef_portfolio_item_padding', true );

				if ( isset( $margin ) && '' !== $margin ) {
					$styles[] = 'margin: ' . get_post_meta(get_the_ID(), 'qodef_portfolio_item_padding', true);
				}
			}

			return $styles;
		}

        public function get_top_info_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['top_info_padding'] ) ) {
                $styles[] = 'padding: ' . $atts['top_info_padding'];
            }

            return $styles;
        }
	}
}
