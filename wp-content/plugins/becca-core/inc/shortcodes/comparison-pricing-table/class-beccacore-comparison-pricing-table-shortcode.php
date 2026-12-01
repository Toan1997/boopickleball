<?php

if ( ! function_exists( 'becca_core_add_cpt_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_cpt_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Comparison_Pricing_Table_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_cpt_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Comparison_Pricing_Table_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_cpt_layouts', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/comparison-pricing-table' );
			$this->set_base( 'becca_core_comparison_pricing_table_holder' );
			$this->set_name( esc_html__( 'Comparison Pricing table', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds Comparison Pricing Table holder', 'becca-core' ) );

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
					'field_type'  => 'select',
					'name'        => 'columns',
					'title'       => esc_html__( 'Number of Columns', 'becca-core' ),
					'description' => esc_html__( 'Choose number of columns for features and child elements', 'becca-core' ),
					'options'     => becca_core_get_select_type_options_pool(
						'columns_number',
						'',
						array(
							'1',
							'5',
							'6',
						)
					),
				)
			);

			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'title',
					'title'      => esc_html__( 'Title', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'textarea',
					'name'        => 'features',
					'title'       => esc_html__( 'Features', 'becca-core' ),
					'description' => esc_html__( 'Enter features. Separate each features with | sign.', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'footer_text',
                    'title'       => esc_html__( 'Footer Text', 'becca-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'repeater',
					'name'       => 'children',
					'title'      => esc_html__( 'Child Elements', 'becca-core' ),
					'items'      => array(
                        array(
                            'field_type'    => 'select',
                            'name'          => 'item_featured_table',
                            'title'         => esc_html__( 'Featured Table', 'becca-core' ),
                            'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                            'default_value' => 'no',
                        ),
                        array(
                            'field_type'    => 'text',
                            'name'          => 'item_featured_text',
                            'title'         => esc_html__( 'Featured Text', 'becca-core' ),
                            'default_value' => esc_html__( 'Popular', 'becca-core' ),
                            'dependency' => array(
                                'show' => array(
                                    'item_featured_table' => array(
                                        'values'        => 'yes',
                                        'default_value' => 'no',
                                    ),
                                ),
                            ),
                        ),
						array(
							'field_type'    => 'text',
							'name'          => 'item_title',
							'title'         => esc_html__( 'Item Title', 'becca-core' ),
							'default_value' => '',
						),
                        array(
                            'field_type'    => 'text',
                            'name'          => 'item_price',
                            'title'         => esc_html__( 'Item Price', 'becca-core' ),
                            'default_value' => '',
                        ),
                        array(
                            'field_type'    => 'text',
                            'name'          => 'item_price_period',
                            'title'         => esc_html__( 'Item Price Period', 'becca-core' ),
                            'default_value' => '',
                        ),
						array(
							'field_type'    => 'select',
							'name'          => 'show_button',
							'title'         => esc_html__( 'Show Button', 'becca-core' ),
							'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
							'default_value' => 'yes',
						),
                        array(
                            'field_type'    => 'select',
                            'name'          => 'button_layout',
                            'title'         => esc_html__( 'Button Layout', 'becca-core' ),
                            'options'       => array(
                                'filled'  => esc_html__( 'Filled', 'becca-core' ),
                                'textual' => esc_html__( 'Textual', 'becca-core' ),
                            ),
                            'default_value' => 'filled',
                            'dependency'    => array(
                                'show' => array(
                                    'show_button' => array(
                                        'values'        => 'yes',
                                        'default_value' => 'yes',
                                    ),
                                ),
                            ),
                        ),
						array(
							'field_type' => 'text',
							'name'       => 'button_text',
							'title'      => esc_html__( 'Button Text', 'becca-core' ),
							'dependency' => array(
								'show' => array(
									'show_button' => array(
										'values'        => 'yes',
										'default_value' => 'yes',
									),
								),
							),
						),
						array(
							'field_type' => 'text',
							'name'       => 'button_link',
							'title'      => esc_html__( 'Button Link', 'becca-core' ),
							'dependency' => array(
								'show' => array(
									'show_button' => array(
										'values'        => 'yes',
										'default_value' => 'yes',
									),
								),
							),
						),
                        array(
                            'field_type'    => 'select',
                            'name'          => 'button_target',
                            'title'         => esc_html__( 'Button Target', 'becca-core' ),
                            'options'       => becca_core_get_select_type_options_pool( 'link_target' ),
                            'default_value' => '_self',
                            'dependency'    => array(
                                'show' => array(
                                    'show_button' => array(
                                        'values'        => 'yes',
                                        'default_value' => 'yes',
                                    ),
                                ),
                            ),
                        ),
						array(
							'field_type' => 'textarea',
							'name'       => 'content',
							'title'      => esc_html__( 'Content', 'becca-core' ),
						),
					),
				)
			);
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts                   = $this->get_atts();
			$atts['features']       = $this->get_features_array( $atts );
			$atts['holder_classes'] = $this->get_holder_classes( $atts );
			$atts['content']        = $content;
			$atts['items']          = $this->parse_repeater_items( $atts['children'] );
			$atts['this_shortcode'] = $this;

			return becca_core_get_template_part( 'shortcodes/comparison-pricing-table', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		public function get_button_params( $atts ) {

			$button_params = array(
				'shortcode_base' => 'becca_core_button',
				'exclude'        => array( 'custom_class' ),
			);

			// fixed atts
            $button_params['use_gradient_background'] = 'yes';
			$button_params['size']                    = 'small';

			if ( ! empty( $atts['button_layout'] ) ) {
				$button_params['button_layout'] = $atts['button_layout'];
			}

			if ( ! empty( $atts['button_text'] ) ) {
				$button_params['text'] = $atts['button_text'];
			}

			if ( ! empty( $atts['button_link'] ) ) {
				$button_params['link'] = $atts['button_link'];
			}

			if ( ! empty( $atts['button_target'] ) ) {
				$button_params['target'] = $atts['button_target'];
			}

			return $button_params;
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-comparision-pricing-table clear';

			if ( '' !== $atts['columns'] ) {
				$holder_classes[] = 'qodef-columns--' . $atts['columns'];
			}

			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';

			return implode( ' ', $holder_classes );
		}

		private function get_features_array( $atts ) {
			$features = array();

			if ( ! empty( $atts['features'] ) ) {
				$features = explode( '|', $atts['features'] );
			}

			return $features;
		}
	}
}
