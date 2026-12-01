<?php

if ( ! function_exists( 'becca_core_add_call_to_action_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_call_to_action_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Call_To_Action_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_call_to_action_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Call_To_Action_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_call_to_action_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_call_to_action_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/call-to-action' );
			$this->set_base( 'becca_core_call_to_action' );
			$this->set_name( esc_html__( 'Call to Action', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds call to action element', 'becca-core' ) );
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
					'visibility'    => array(
						'map_for_page_builder' => $options_map['visibility'],
						'map_for_widget'       => $options_map['visibility'],
					),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'style',
					'title'         => esc_html__( 'Style', 'becca-core' ),
					'options'       => array(
						'stretched' => esc_html__( 'Stretched', 'becca-core' ),
						'centered'  => esc_html__( 'Centered', 'becca-core' ),
                        'left'      => esc_html__( 'Left', 'becca-core' ),
					),
					'default_value' => 'centered',
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'hide_icon',
                    'title'         => esc_html__( 'Hide Decoration Icon', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'small_size',
                    'title'         => esc_html__( 'Enable Small Size', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'image',
                    'name'       => 'small_image',
                    'title'      => esc_html__( 'Small Image', 'becca-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'textarea',
					'name'          => 'content',
					'title'         => esc_html__( 'Content', 'becca-core' ),
					'default_value' => esc_html__( 'Contrary to popular belief, Lorem Ipsum is not simply random text.', 'becca-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'content_tag',
                    'title'         => esc_html__( 'Content Tag', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'title_tag', false, array(), array( 'span' => 'SPAN' ) ),
                    'default_value' => 'p',
                    'group'         => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'content_color',
                    'title'      => esc_html__( 'Content Color', 'becca-core' ),
                    'group'      => esc_html__( 'Content Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'color',
                    'name'          => 'holder_background',
                    'title'         => esc_html__( 'Holder Background', 'becca-core' ),
                    'group'         => esc_html__( 'Holder Styles', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'enable_box_shadow',
                    'title'         => esc_html__( 'Enable Box Shadow', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'group'         => esc_html__( 'Holder Styles', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'color',
                    'name'          => 'box_shadow_color',
                    'title'         => esc_html__( 'Box Shadow Color', 'becca-core' ),
                    'group'         => esc_html__( 'Holder Styles', 'becca-core' ),
                    'dependency' => array(
                        'show' => array(
                            'enable_box_shadow' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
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

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
            $atts['holder_styles']  = $this->get_holder_styles( $atts );
            $atts['content_styles'] = $this->get_content_styles( $atts );
			$atts['button_params']  = $this->generate_button_params( $atts );
			$atts['content']        = $this->get_editor_content( $content, $options );

			return becca_core_get_template_part( 'shortcodes/call-to-action', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-call-to-action';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['style'] ) ? 'qodef-style--' . $atts['style'] : '';
			$holder_classes[] = ! empty( $atts['enable_box_shadow'] ) ? 'qodef-box-shadow--' . $atts['enable_box_shadow'] : '';

			// Small size call to action
			if( 'yes' === $atts['small_size'] ) {
                $holder_classes[] = 'qodef-call-to-action-small';
            }

			return implode( ' ', $holder_classes );
		}

        private function get_holder_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['holder_background'] ) ) {
                $styles[] = 'background-color: ' . $atts['holder_background'];
            }

            if ( ! empty( $atts['box_shadow_color'] ) ) {
                $styles[] = '--qode-box-shadow-color: ' . $atts['box_shadow_color'];
            }

            return $styles;
        }

        private function get_content_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['content_color'] ) ) {
                $styles[] = 'color: ' . $atts['content_color'];
            }

            return $styles;
        }

		private function generate_button_params( $atts ) {
			$params = $this->populate_imported_shortcode_atts(
				array(
					'shortcode_base'    => 'becca_core_button',
					'exclude'           => array( 'custom_class' ),
					'atts'              => $atts,
				)
			);

			return $params;
		}
	}
}
