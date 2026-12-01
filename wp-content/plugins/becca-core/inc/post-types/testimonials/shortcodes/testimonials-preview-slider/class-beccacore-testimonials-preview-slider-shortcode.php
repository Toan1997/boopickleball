<?php

if ( ! function_exists( 'becca_core_add_testimonials_preview_slider_shortcode' ) ) {
	/**
	 * Function that is adding shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes - Array of registered shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_testimonials_preview_slider_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Testimonials_Preview_Slider_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_testimonials_preview_slider_shortcode' );
}

if ( class_exists( 'BeccaCore_List_Shortcode' ) ) {
	class BeccaCore_Testimonials_Preview_Slider_Shortcode extends BeccaCore_List_Shortcode {

		public function __construct() {
            $this->set_post_type( 'testimonials' );
            $this->set_post_type_additional_taxonomies( array( 'testimonials-category' ) );
			$this->set_layouts( apply_filters( 'becca_core_filter_testimonials_preview_slider_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_testimonials_preview_slider_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_CPT_URL_PATH . '/testimonials/shortcodes/testimonials-preview-slider' );
			$this->set_base( 'becca_core_testimonials_preview_slider' );
			$this->set_name( esc_html__( 'Testimonials Preview Slider', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays testimonials preview slider', 'becca-core' ) );
            $this->set_scripts(
                array(
                    'swiper'                 => array(
                        'registered' => true,
                    ),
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
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'slider_autoplay',
                    'title'      => esc_html__( 'Enable Slider Autoplay', 'becca-core' ),
                    'options'    => becca_core_get_select_type_options_pool( 'yes_no' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'slider_speed',
                    'title'       => esc_html__( 'Slide Duration', 'becca-core' ),
                    'description' => esc_html__( 'Default value is 5000 (ms)', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'slider_speed_animation',
                    'title'       => esc_html__( 'Slide Animation Duration', 'becca-core' ),
                    'description' => esc_html__( 'Speed of slide animation in milliseconds. Default value is 800.', 'becca-core' ),
                )
            );
			$this->map_query_options( array( 'post_type' => $this->get_post_type() ) );
			$this->map_layout_options( array( 'layouts' => $this->get_layouts() ) );
			$this->map_additional_options();
			$this->map_extra_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_testimonials_preview_slider', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts = $this->get_atts();

			// fixed $atts
            $atts['behavior']          = 'preview-slider';
            $atts['images_proportion'] = 'full';
            $atts['slider_navigation'] = 'yes';

			$atts['post_type']       = $this->get_post_type();

			// Additional query args
			$atts['additional_query_args'] = $this->get_additional_query_args( $atts );

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
            $atts['item_classes']   = $this->get_item_classes( $atts );
            $atts['query_result']   = new WP_Query( becca_core_get_query_params( $atts ) );
			$atts['slider_attr']    = $this->get_slider_data( $atts );
            //$atts['data_attr']      = becca_core_get_pagination_data( BECCA_CORE_REL_PATH, 'post-types/testimonials/shortcodes', 'testimonials-preview-slider', 'testimonials', $atts );

			$atts['this_shortcode'] = $this;

			return becca_core_get_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'templates/content', $atts['behavior'], $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-testimonials-list';
			$holder_classes[] = 'qodef-testimonials-preview-slider';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-item-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['show_image_caption'] ) ? 'qodef-show-image-caption--' . $atts['show_image_caption'] : '';

			$list_classes   = $this->get_list_classes( $atts );
			$holder_classes = array_merge( $holder_classes, $list_classes );

			return implode( ' ', $holder_classes );
		}

		public function get_item_classes( $atts ) {
			$item_classes      = $this->init_item_classes();

            $list_item_classes   = array();
            $list_item_classes[] = ! empty( $atts['behavior'] ) && 'preview-slider' === $atts['behavior'] ? 'swiper-slide' : 'qodef-grid-item';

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

        public function get_list_item_image_dimension( $atts ) {
            $image_dimension = array();

            if ( ! empty( $atts['behavior'] ) && in_array( $atts['behavior'], array( 'preview-slider' ), true ) ) {
                $image_dimension = array(
                    'size'  => $atts['images_proportion'],
                    'class' => becca_core_get_custom_image_size_class_name( $atts['images_proportion'] ),
                );
            }

            return $image_dimension;
        }

        public function get_slider_data( $atts, $include = array() ) {
            $data = array();

            $data['loop']           = isset( $atts['slider_loop'] ) ? 'no' !== $atts['slider_loop'] : true;
            $data['autoplay']       = isset( $atts['slider_autoplay'] ) ? 'no' !== $atts['slider_autoplay'] : true;
            $data['speed']          = isset( $atts['slider_speed'] ) ? $atts['slider_speed'] : '';
            $data['speedAnimation'] = isset( $atts['slider_speed_animation'] ) ? $atts['slider_speed_animation'] : '';
            $data['slideAnimation'] = isset( $atts['slider_slide_animation'] ) ? $atts['slider_slide_animation'] : '';
            $data['sliderScroll']   = isset( $atts['slider_scroll'] ) ? $atts['slider_scroll'] : '';

            return json_encode( $data );
        }
	}
}
