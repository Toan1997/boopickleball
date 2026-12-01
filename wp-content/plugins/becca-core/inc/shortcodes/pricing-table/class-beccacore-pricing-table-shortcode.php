<?php

if ( ! function_exists( 'becca_core_add_pricing_table_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_pricing_table_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Pricing_Table_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_pricing_table_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Pricing_Table_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_pricing_table_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_pricing_table_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/pricing-table' );
			$this->set_base( 'becca_core_pricing_table' );
			$this->set_name( esc_html__( 'Pricing Table', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds pricing table element', 'becca-core' ) );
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
					'field_type'    => 'select',
					'name'          => 'featured_table',
					'title'         => esc_html__( 'Featured Table', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
					'default_value' => 'no',
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'featured_text',
                    'title'         => esc_html__( 'Featured Text', 'becca-core' ),
                    'default_value' => esc_html__( 'Best Offer', 'becca-core' ),
                    'dependency' => array(
                        'show' => array(
                            'featured_table' => array(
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
					'name'       => 'table_background_color',
					'title'      => esc_html__( 'Background Color', 'becca-core' ),
					'group'      => esc_html__( 'Content Style', 'becca-core' ),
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
                    'default_value' => 'h4',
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
                    'field_type'    => 'image',
                    'name'          => 'title_image',
                    'title'         => esc_html__( 'Title Image', 'becca-core' ),
                    'description'   => esc_html__( 'Image will be displayed in 30x30px dimensions.', 'becca-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'price',
					'title'         => esc_html__( 'Price', 'becca-core' ),
					'default_value' => esc_html__( '99', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'price_color',
					'title'      => esc_html__( 'Price Color', 'becca-core' ),
					'group'      => esc_html__( 'Price Style', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'currency',
					'title'         => esc_html__( 'Currency', 'becca-core' ),
					'default_value' => esc_html__( '$', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'currency_color',
					'title'      => esc_html__( 'Currency Color', 'becca-core' ),
					'group'      => esc_html__( 'Currency Style', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'price_period',
                    'title'         => esc_html__( 'Price Period', 'becca-core' ),
                    'description'   => esc_html__( 'e.g. Monthly', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'repeater',
                    'name'       => 'children',
                    'title'      => esc_html__( 'Feature Elements', 'becca-core' ),
                    'items'      => array(
                        array(
                            'field_type'    => 'text',
                            'name'          => 'feature_title',
                            'title'         => esc_html__( 'Title', 'becca-core' ),
                            'default_value' => '',
                        ),
                        array(
                            'field_type'    => 'select',
                            'name'          => 'feature_check_mark',
                            'title'         => esc_html__( 'Check Mark', 'becca-core' ),
                            'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                            'default_value' => 'yes',
                        ),
                        array(
                            'field_type'    => 'select',
                            'name'          => 'feature_disabled',
                            'title'         => esc_html__( 'Disabled', 'becca-core' ),
                            'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                            'default_value' => 'no',
                        ),
                    ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'textarea',
					'name'          => 'content',
					'title'         => esc_html__( 'Legend Content', 'becca-core' ),
					'default_value' => esc_html__( '*Contrary to popular belief, Lorem Ipsum is not simply random text.', 'becca-core' ),
				)
			);
			$this->import_shortcode_options(
				array(
					'shortcode_base'    => 'becca_core_button',
					'exclude'           => array( 'custom_class' ),
					'additional_params' => array(
						'nested_group' => esc_html__( 'Button', 'becca-core' ),
					),
				)
			);
			$this->map_extra_options();
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']  = $this->get_holder_classes( $atts );
			$atts['holder_styles']   = $this->get_holder_styles( $atts );
			$atts['title_styles']    = $this->get_title_styles( $atts );
			$atts['price_styles']    = $this->get_price_styles( $atts );
			$atts['currency_styles'] = $this->get_currency_styles( $atts );
			$atts['button_params']   = $this->generate_button_params( $atts );
			$atts['content']         = $this->get_editor_content( $content, $options );
            $atts['items']           = $this->parse_repeater_items( $atts['children'] );
            $atts['this_shortcode']  = $this;

			return becca_core_get_template_part( 'shortcodes/pricing-table', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-pricing-table';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['featured_table'] ) && 'yes' === $atts['featured_table'] ? 'qodef-status--featured' : 'qodef-status--regular';

			return implode( ' ', $holder_classes );
		}

		private function get_holder_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['table_background_color'] ) ) {
				$styles[] = 'background-color: ' . $atts['table_background_color'];
			}

			return $styles;
		}

		private function get_title_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['title_color'] ) ) {
				$styles[] = 'color: ' . $atts['title_color'];
			}

			return $styles;
		}

		private function get_price_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['price_color'] ) ) {
				$styles[] = 'color: ' . $atts['price_color'];
			}

			return $styles;
		}

		private function get_currency_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['currency_color'] ) ) {
				$styles[] = 'color: ' . $atts['currency_color'];
			}

			return $styles;
		}

		private function generate_button_params( $atts ) {
			$params = $this->populate_imported_shortcode_atts(
				array(
					'shortcode_base' => 'becca_core_button',
					'exclude'        => array( 'custom_class' ),
					'atts'           => $atts,
				)
			);

			return $params;
		}
	}
}
