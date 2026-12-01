<?php

if ( ! function_exists( 'becca_core_add_shifting_product_list_shortcode' ) ) {
	/**
	 * Function that is adding shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes - Array of registered shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_shifting_product_list_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Shifting_Product_List_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_shifting_product_list_shortcode' );
}

if ( class_exists( 'BeccaCore_List_Shortcode' ) ) {
	class BeccaCore_Shifting_Product_List_Shortcode extends BeccaCore_List_Shortcode {

		public function __construct() {
			$this->set_post_type( 'product' );
			$this->set_post_type_taxonomy( 'product_cat' );
			$this->set_post_type_additional_taxonomies( array( 'product_tag' ) );
			$this->set_layouts( apply_filters( 'becca_core_filter_shifting_product_list_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_shifting_product_list_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_PLUGINS_URL_PATH . '/woocommerce/shortcodes/shifting-product-list' );
			$this->set_base( 'becca_core_shifting_product_list' );
			$this->set_name( esc_html__( 'Shifting Product List', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays shifting list of products', 'becca-core' ) );
            $this->set_scripts(
                array(
                    'jquery-appear' => array(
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
                    'name'       => 'skin',
                    'title'      => esc_html__( 'Skin', 'becca-core' ),
                    'options'    => becca_core_get_select_type_options_pool( 'shortcode_skin' ),
                )
            );
            $this->map_list_options(
                array(
                    'exclude_behavior' => array( 'masonry', 'slider', 'justified-gallery' ),
                )
            );
			$this->map_query_options(
			    array(
			        'post_type'      => $this->get_post_type(),
                )
            );
            $this->map_query_options_two(
                array(
                    'post_type'      => $this->get_post_type(),
                    'exclude_option' => array( 'posts_per_page_two' ),
                )
            );
			$this->map_layout_options(
			    array(
			        'layouts'                 => $this->get_layouts(),
                    'default_value_title_tag' => 'h5',
                )
            );
			$this->map_extra_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_shifting_product_list', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts = $this->get_atts();

			//fixed atts
            $atts['pagination_type'] = 'no-pagination';

			$atts['post_type']       = $this->get_post_type();
			$atts['taxonomy_filter'] = $this->get_post_type_filter_taxonomy( $atts );

			// Additional query args
			$atts['additional_query_args'] = $this->get_additional_query_args( $atts );

            // Additional query args two
            $atts['additional_query_args_two'] = $this->get_additional_query_args_two( $atts );

			$atts['holder_outer_classes'] = $this->get_holder_outer_classes( $atts );
			$atts['holder_classes']       = $this->get_holder_classes( $atts );
            $atts['holder_classes_two']   = $this->get_holder_classes_two( $atts );
			$atts['query_result']         = new WP_Query( becca_core_get_query_params( $atts ) );
            $atts['query_result_two']     = new WP_Query( becca_core_get_query_params_two( $atts ) );
			$atts['slider_attr']          = $this->get_slider_data( $atts );
			$atts['data_attr']            = becca_core_get_pagination_data( BECCA_CORE_REL_PATH, 'plugins/woocommerce/shortcodes', 'shifting-product-list', 'product', $atts );
            $atts['data_attr_two']        = becca_core_get_pagination_data( BECCA_CORE_REL_PATH, 'plugins/woocommerce/shortcodes', 'shifting-product-list', 'product', $atts );

			$atts['this_shortcode'] = $this;

			return becca_core_get_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/content', $atts['behavior'], $atts );
		}

		private function get_holder_outer_classes( $atts ) {
			$holder_classes = array();

			$holder_classes[] = 'qodef-woo-shifting-product-list';
            $holder_classes[] = ! empty( $atts['skin'] ) ? 'qodef-skin--' . $atts['skin'] : '';

			return implode( ' ', $holder_classes );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-woo-shortcode';
			$holder_classes[] = 'qodef-woo-product-list qodef-list-one';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-item-layout--' . $atts['layout'] : '';

			$list_classes   = $this->get_list_classes( $atts );
			$holder_classes = array_merge( $holder_classes, $list_classes );

			return implode( ' ', $holder_classes );
		}

        private function get_holder_classes_two( $atts ) {
            $holder_classes = $this->init_holder_classes();

            $holder_classes[] = 'qodef-woo-shortcode';
            $holder_classes[] = 'qodef-woo-product-list qodef-list-two';
            $holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-item-layout--' . $atts['layout'] : '';

            $list_classes   = $this->get_list_classes( $atts );
            $holder_classes = array_merge( $holder_classes, $list_classes );

            return implode( ' ', $holder_classes );
        }

		public function get_item_classes( $atts ) {
			$item_classes      = $this->init_item_classes();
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
	}
}
