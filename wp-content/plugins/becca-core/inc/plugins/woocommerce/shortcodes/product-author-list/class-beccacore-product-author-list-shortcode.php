<?php

if ( ! function_exists( 'becca_core_add_product_author_list_shortcode' ) ) {
	/**
	 * Function that is adding shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes - Array of registered shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_product_author_list_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Product_Author_List_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_product_author_list_shortcode' );
}

if ( class_exists( 'BeccaCore_List_Shortcode' ) ) {
	class BeccaCore_Product_Author_List_Shortcode extends BeccaCore_List_Shortcode {

		public function __construct() {
			$this->set_post_type( 'product' );
			$this->set_post_type_taxonomy( 'product_author' );
			$this->set_layouts( apply_filters( 'becca_core_filter_product_author_list_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_product_author_list_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_PLUGINS_URL_PATH . '/woocommerce/shortcodes/product-author-list' );
			$this->set_base( 'becca_core_product_author_list' );
			$this->set_name( esc_html__( 'Product Author List', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays list of product authors', 'becca-core' ) );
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
					'exclude_behavior' => array( 'justified-gallery' ),
				)
			);
			$this->map_query_options(
				array(
					'exclude_option' => array( 'additional_params' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'select',
					'name'       => 'hide_empty',
					'title'      => esc_html__( 'Hide Empty', 'becca-core' ),
					'options'    => becca_core_get_select_type_options_pool( 'no_yes', false ),
					'group'      => esc_html__( 'Query', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'select',
					'name'       => 'additional_params',
					'title'      => esc_html__( 'Additional Params', 'becca-core' ),
					'options'    => array(
						''   => esc_html__( 'No', 'becca-core' ),
						'id' => esc_html__( 'Taxonomy IDs', 'becca-core' ),
					),
					'group'      => esc_html__( 'Query', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'taxonomy_ids',
					'title'       => esc_html__( 'Taxonomy IDs', 'becca-core' ),
					'description' => esc_html__( 'Separate taxonomy IDs with commas', 'becca-core' ),
					'group'       => esc_html__( 'Query', 'becca-core' ),
					'dependency'  => array(
						'show' => array(
							'additional_params' => array(
								'values'        => 'id',
								'default_value' => '',
							),
						),
					),
				)
			);
			$this->map_layout_options( array( 'layouts' => $this->get_layouts() ) );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'hide_title',
                    'title'         => esc_html__( 'Hide Title', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'group'         => esc_html__( 'Layout', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'nickname_tag',
                    'title'         => esc_html__( 'Nickname Tag', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'title_tag', true, array(), array( 'span' => 'SPAN' ) ),
                    'default_value' => 'span',
                    'group'         => esc_html__( 'Layout', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'hide_featured_image',
                    'title'         => esc_html__( 'Hide Featured Image', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'group'         => esc_html__( 'Layout', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'content_alignment',
                    'title'      => esc_html__( 'Content Alignment', 'becca-core' ),
                    'options'    => array(
                        ''       => esc_html__( 'Default', 'becca-core' ),
                        'left'   => esc_html__( 'Left', 'becca-core' ),
                        'center' => esc_html__( 'Center', 'becca-core' ),
                        'right'  => esc_html__( 'Right', 'becca-core' ),
                    ),
                    'group'       => esc_html__( 'Layout', 'becca-core' ),
                )
            );
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_product_author_list', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts = $this->get_atts();

			$atts['post_type']      = $this->get_post_type();
			$atts['holder_classes'] = $this->get_holder_classes( $atts );
			$atts['taxonomy_items'] = get_terms( becca_core_get_custom_post_type_taxonomy_query_args( $atts, array( 'taxonomy' => $this->get_post_type_taxonomy() ) ) );
			$atts['slider_attr']    = $this->get_slider_data( $atts );

			$atts['this_shortcode'] = $this;

			return becca_core_get_template_part( 'plugins/woocommerce/shortcodes/product-author-list', 'templates/content', $atts['behavior'], $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-woo-shortcode';
			$holder_classes[] = 'qodef-woo-product-author-list';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-item-layout--' . $atts['layout'] : '';
            $holder_classes[] = isset( $atts['skin'] ) && ! empty( $atts['skin'] ) ? 'qodef-skin--' . $atts['skin'] : '';
            $holder_classes[] = isset( $atts['hide_title'] ) && ! empty( $atts['hide_title'] ) ? 'qodef-hide-title--' . $atts['hide_title'] : '';
            $holder_classes[] = isset( $atts['hide_featured_image'] ) && ! empty( $atts['hide_featured_image'] ) ? 'qodef-hide-featured-image--' . $atts['hide_featured_image'] : '';
            $holder_classes[] = ! empty( $atts['content_alignment'] ) ? 'qodef-alignment--' . $atts['content_alignment'] : 'qodef-alignment--left';

			$list_classes   = $this->get_list_classes( $atts );
			$holder_classes = array_merge( $holder_classes, $list_classes );

			return implode( ' ', $holder_classes );
		}

		public function get_item_classes( $atts ) {
			$item_classes      = $this->init_item_classes();
            $item_classes[]    = 'qodef-product-author';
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

		public function get_image_dimension( $atts ) {
			$image_dimension = array();

			if ( ! empty( $atts['behavior'] ) && 'masonry' == $atts['behavior'] && ! empty( $atts['masonry_images_proportion'] ) && 'fixed' == $atts['masonry_images_proportion'] ) {
				$image_dimension = becca_core_get_custom_image_size_meta( 'taxonomy', 'qodef_product_author_masonry_size', $atts['author_id'] );
			}

			if ( ! empty( $atts['behavior'] ) && in_array( $atts['behavior'], array( 'columns', 'slider' ), true ) ) {
				$image_dimension = array(
					'size'  => $atts['images_proportion'],
					'class' => becca_core_get_custom_image_size_class_name( $atts['images_proportion'] )
				);
			}

			return $image_dimension;
		}
	}
}
