<?php

if ( ! function_exists( 'becca_core_add_testimonials_list_shortcode' ) ) {
	/**
	 * Function that is adding shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes - Array of registered shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_list_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Testimonials_List_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_testimonials_list_shortcode' );
}

if ( class_exists( 'BeccaCore_List_Shortcode' ) ) {
	class BeccaCore_Testimonials_List_Shortcode extends BeccaCore_List_Shortcode {

		public function __construct() {
			$this->set_post_type( 'testimonials' );
			$this->set_post_type_additional_taxonomies( array( 'testimonials-category' ) );
			$this->set_layouts( apply_filters( 'becca_core_filter_testimonials_list_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_testimonials_list_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_CPT_URL_PATH . '/testimonials/shortcodes/testimonials-list' );
			$this->set_base( 'becca_core_testimonials_list' );
			$this->set_name( esc_html__( 'Testimonials List', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays list of testimonials', 'becca-core' ) );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'becca-core' ),
				)
			);
			$this->map_list_options(
				array(
					'exclude_behavior' => array( 'masonry', 'justified-gallery' ),
					'exclude_option'   => array( 'images_proportion' ),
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
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'spacing',
                    'title'      => esc_html__( 'Content Spacing', 'becca-core' ),
                    'options'    => array(
                        ''       => esc_html__( 'Default', 'becca-core' ),
                        'big' => esc_html__( 'Big', 'becca-core' ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'show_rating',
                    'title'         => esc_html__( 'Show Rating', 'wade-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Layout', 'wade-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'static_title',
					'title'      => esc_html__( 'Static Title', 'becca-core' ),
					'group'      => esc_html__( 'Layout', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'static_title_tag',
					'title'         => esc_html__( 'Static Title Tag', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'title_tag', false ),
					'default_value' => 'h1',
					'group'         => esc_html__( 'Layout', 'becca-core' ),
				)
			);
			$this->map_query_options( array( 'post_type' => $this->get_post_type() ) );
			$this->map_layout_options(
			    array(
			        'layouts'                 => $this->get_layouts(),
                    'default_value_title_tag' => 'h2',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'text_tag',
                    'title'         => esc_html__( 'Text Tag', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'title_tag', false ),
                    'default_value' => 'h3',
                    'group'         => esc_html__( 'Layout', 'becca-core' ),
                )
            );
			$this->map_extra_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_testimonials_list', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts = $this->get_atts();

			$atts['post_type'] = $this->get_post_type();

			// Additional query args
			$atts['additional_query_args'] = $this->get_additional_query_args( $atts );

			$atts['unique'] = rand( 0, 1000 );

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
			$atts['item_classes']   = $this->get_item_classes( $atts );
			$atts['inner_styles']   = $this->get_inner_styles( $atts );
			$atts['slider_attr']    = $this->get_slider_data( $atts, array( 'unique' => $atts['unique'] ) );
			$atts['query_result']   = new WP_Query( becca_core_get_query_params( $atts ) );

			$atts['this_shortcode'] = $this;

			return becca_core_get_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'templates/content', $atts['behavior'], $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-testimonials-list';
			$holder_classes[] = isset( $atts['skin'] ) && ! empty( $atts['skin'] ) ? 'qodef-skin--' . $atts['skin'] : '';
            $holder_classes[] = ! empty( $atts['spacing'] ) ? 'qodef-spacing--' . $atts['spacing'] : '';

			$list_classes   = $this->get_list_classes( $atts );
			$holder_classes = array_merge( $holder_classes, $list_classes );

			return implode( ' ', $holder_classes );
		}

		private function get_item_classes( $atts ) {
			$item_classes = $this->init_item_classes();

			$list_item_classes = $this->get_list_item_classes( $atts );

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

		public function get_inner_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['info_right_gradient_one_color'] ) ) {
                $styles[] = '--qode-gradient-one: ' . $atts['info_right_gradient_one_color'];
			}

            if ( ! empty( $atts['info_right_gradient_two_color'] ) ) {
                $styles[] = '--qode-gradient-two: ' . $atts['info_right_gradient_two_color'];
            }

			return $styles;
		}
	}
}
