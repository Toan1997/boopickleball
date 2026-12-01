<?php

if ( ! function_exists( 'becca_core_add_process_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_process_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Process_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_process_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Process_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_process_layouts', array() ) );

			$options_map   = becca_core_get_variations_options_map( $this->get_layouts() );
			$default_value = $options_map['default_value'];
			$this->set_extra_options( apply_filters( 'becca_core_filter_process_extra_options', array(), $default_value ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/process' );
			$this->set_base( 'becca_core_process' );
			$this->set_name( esc_html__( 'Process', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds process holder', 'becca-core' ) );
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
                    'name'          => 'appearance',
                    'title'         => esc_html__( 'Appearance', 'becca-core' ),
                    'options'       => array(
                        ''       => esc_html__( 'Default', 'becca-core' ),
                        'glossy' => esc_html__( 'Glossy', 'becca-core' ),
                    ),
                    'default_value' => '',
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'columns',
					'title'         => esc_html__( 'Number of Columns', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'columns_number', false, array( '5', '6' ) ),
					'default_value' => '3',
					'dependency'    => array(
						'show' => array(
							'layout' => array(
								'values'        => 'horizontal',
								'default_value' => '',
							),
						),
					),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'space',
                    'title'         => esc_html__( 'Items Horizontal Spacing', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'items_space' ),
                    'default_value' => '',
                    'dependency'    => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => 'horizontal',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'vertical_space',
                    'title'         => esc_html__( 'Items Vertical Spacing', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'items_space' ),
                    'default_value' => '',
                    'dependency'    => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => 'horizontal',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'show_images',
					'title'         => esc_html__( 'Show Images', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
					'default_value' => 'yes',
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'small_content',
                    'title'         => esc_html__( 'Enable Bigger Space Between Content', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'enable_appear',
                    'title'         => esc_html__( 'Appear Animation', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'appear_delay',
                    'title'         => esc_html__( 'Appear Delay', 'becca-core' ),
                    'description'   => esc_html__( 'Set option if content is placed on top of the page', 'becca-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_appear' => array(
                                'values' => 'yes',
                                'default_value' => '',
                            )
                        ),
                    ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'label_color',
                    'title'      => esc_html__( 'Label Color', 'becca-core' ),
                    'group'      => esc_html__( 'Text Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'title_color',
                    'title'      => esc_html__( 'Title Color', 'becca-core' ),
                    'group'      => esc_html__( 'Text Style', 'becca-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'repeater',
					'name'       => 'children',
					'title'      => esc_html__( 'Process Items', 'becca-core' ),
					'items'      => array(
                        array(
                            'field_type'  => 'color',
                            'name'        => 'box_color',
                            'title'       => esc_html__( 'Box Color', 'becca-core' ),
                            'description' => esc_html__( 'Setting box background color will override chosen Appearance style.', 'becca-core' ),
                        ),
						array(
							'field_type' => 'image',
							'name'       => 'image_id',
							'title'      => esc_html__( 'Icon Image', 'becca-core' ),
						),
                        array(
                            'field_type' => 'text',
                            'name'       => 'label',
                            'title'      => esc_html__( 'Label', 'becca-core' ),
                        ),
						array(
							'field_type' => 'text',
							'name'       => 'title',
							'title'      => esc_html__( 'Title', 'becca-core' ),
						),
						array(
							'field_type' => 'html',
							'name'       => 'content',
							'title'      => esc_html__( 'Content', 'becca-core' ),
						),
                        array(
                            'field_type' => 'text',
                            'name'       => 'link_url',
                            'title'      => esc_html__( 'Link Item', 'becca-core' ),
                        ),
                        array(
                            'field_type'    => 'select',
                            'name'          => 'link_target',
                            'title'         => esc_html__( 'Link Target', 'becca-core' ),
                            'options'       => becca_core_get_select_type_options_pool( 'link_target' ),
                            'default_value' => '_self',
                        )
					),
				)
			);
			$this->map_extra_options();
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts                   = $this->get_atts();
			$atts['items']          = $this->parse_repeater_items( $atts['children'] );
			$atts['holder_classes'] = $this->get_holder_classes( $atts );
            $atts['holder_styles']  = $this->get_holder_styles( $atts );
			$atts['this_shortcode'] = $this;
			$atts['this_object']    = $this;

			return becca_core_get_template_part( 'shortcodes/process', '/variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-process';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['appearance'] ) ? 'qodef-appearance--' . $atts['appearance'] : '';
			$holder_classes[] = ! empty( $atts['show_images'] ) ? 'qodef-show-images--' . $atts['show_images'] : '';
            $holder_classes[] = ! empty ( $atts['enable_appear'] ) && $atts['enable_appear'] == 'yes' ? 'qodef--has-appear' : '';
            $holder_classes[] = ! empty ( $atts['appear_delay'] ) && $atts['appear_delay'] == 'yes' ? 'qodef--appear-delay' : '';
            $holder_classes[] = ! empty( $atts['small_content'] ) ? 'qodef-custom-spacing--' . $atts['small_content'] : '';

			if ( ! empty( $atts['items'] ) ) {
				$number_of_items = count( $atts['items'] );

				$holder_classes[] = 'qodef-items--' . $number_of_items;

				if ( 0 !== $number_of_items % 2 ) {
					$holder_classes[] = 'qodef-no-of-items--odd';
				}
			}

			if ( ! empty( $atts['columns'] ) ) {
				$holder_classes[] = 'qodef-grid';
				$holder_classes[] = 'qodef-layout--columns';
				$holder_classes[] = 'qodef-responsive--predefined';
				$holder_classes[] = 'qodef-col-num--' . $atts['columns'];
                $holder_classes[] = ! empty( $atts['space'] ) ? 'qodef-gutter--' . $atts['space'] : '';
                $holder_classes[] = ! empty( $atts['vertical_space'] ) ? 'qodef-vertical-gutter--' . $atts['vertical_space'] : '';
			}

			return implode( ' ', $holder_classes );
		}

        private function get_holder_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['label_color'] ) ) {
                $styles[] = '--qode-label-color: ' . $atts['label_color'];
            }

            if ( ! empty( $atts['title_color'] ) ) {
                $styles[] = '--qode-title-color: ' . $atts['title_color'];
            }

            return $styles;
        }

        public function get_box_styles( $item ) {
            $styles = array();

            if ( ! empty( $item['box_color'] ) ) {
                $styles[] = 'background-color: ' . $item['box_color'];
            }

            return $styles;
        }
	}
}
