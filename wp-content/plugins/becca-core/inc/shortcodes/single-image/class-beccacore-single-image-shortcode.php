<?php

if ( ! function_exists( 'becca_core_add_single_image_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param $shortcodes array
	 *
	 * @return array
	 */
	function becca_core_add_single_image_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Single_Image_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_single_image_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Single_Image_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_single_image_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'becca_core_filter_single_image_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/single-image' );
			$this->set_base( 'becca_core_single_image' );
			$this->set_name( esc_html__( 'Single Image', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds image element', 'becca-core' ) );
			$this->set_scripts(
				array(
					'jquery-magnific-popup' => array(
						'registered' => true,
					),
				)
			);
			$this->set_necessary_styles(
				array(
					'magnific-popup' => array(
						'registered' => true,
					),
					'MorphSVGPlugin' => array(
						'registered' => false,
						'url'        => BECCA_CORE_URL_PATH . 'assets/plugins/gsap/MorphSVGPlugin.min.js',
						'dependency' => array( 'jquery' ),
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
					'field_type' => 'image',
					'name'       => 'image',
					'title'      => esc_html__( 'Image', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'retina_scaling',
					'title'         => esc_html__( 'Enable Retina Scaling', 'becca-core' ),
					'description'   => esc_html__( 'Image uploaded should be two times the height.', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'yes_no' ),
					'default_value' => '',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'images_proportion',
					'default_value' => 'full',
					'title'         => esc_html__( 'Image Proportions', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'list_image_dimension', false ),
					'dependency'    => array(
						'hide' => array(
							'retina_scaling' => array(
								'values'        => 'yes',
								'default_value' => '',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'custom_image_width',
					'title'       => esc_html__( 'Custom Image Width', 'becca-core' ),
					'description' => esc_html__( 'Enter image width in px', 'becca-core' ),
					'dependency'  => array(
						'show' => array(
							'images_proportion' => array(
								'values'        => 'custom',
								'default_value' => 'full',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'image_border_radius',
					'title'      => esc_html__( 'Image Border Radius', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'custom_image_height',
					'title'       => esc_html__( 'Custom Image Height', 'becca-core' ),
					'description' => esc_html__( 'Enter image height in px', 'becca-core' ),
					'dependency'  => array(
						'show' => array(
							'images_proportion' => array(
								'values'        => 'custom',
								'default_value' => 'full',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'select',
					'name'       => 'image_action',
					'title'      => esc_html__( 'Image Action', 'becca-core' ),
					'options'    => array(
						''            => esc_html__( 'No Action', 'becca-core' ),
						'open-popup'  => esc_html__( 'Open Popup', 'becca-core' ),
						'custom-link' => esc_html__( 'Custom Link', 'becca-core' ),
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'link',
					'title'      => esc_html__( 'Custom Link', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'image_action' => array(
								'values'        => array( 'custom-link' ),
								'default_value' => '',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'target',
					'title'         => esc_html__( 'Custom Link Target', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'link_target' ),
					'default_value' => '_self',
					'dependency'    => array(
						'show' => array(
							'image_action' => array(
								'values'        => 'custom-link',
								'default_value' => '',
							),
						),
					),
				)
			);

			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'parallax_item',
					'title'         => esc_html__( 'Enable Parallax Item', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'yes_no' ),
					'default_value' => '',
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
				)
			);

			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'morph_mask',
					'title'         => esc_html__( 'Enable Morph Mask', 'becca-core' ),
					'options'       => becca_core_get_select_type_options_pool( 'no_yes', 'false' ),
					'default_value' => '',
				)
			);

			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'morph_shape_scale_x',
					'title'      => esc_html__( 'Morph Shape Scale X', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'morph_mask' => array(
								'values'        => 'yes',
								'default_value' => '',
							),
						),
					),
				)
			);

			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'morph_shape_position_x',
					'title'      => esc_html__( 'Morph Shape Position X in %', 'becca-core' ),
					'dependency' => array(
						'show' => array(
							'morph_mask' => array(
								'values'        => 'yes',
								'default_value' => '',
							),
						),
					),
				)
			);

			$this->map_extra_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'becca_core_single_image', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function load_assets() {
			$atts = $this->get_atts();

			if ( isset( $atts['image_action'] ) && 'open-popup' === $atts['image_action'] ) {
				wp_enqueue_style( 'magnific-popup' );
				wp_enqueue_script( 'jquery-magnific-popup' );
			}

			if ( 'yes' === $atts['morph_mask'] ) {
				wp_enqueue_script( 'MorphSVGPlugin' );
			}
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']     = $this->get_holder_classes( $atts );
			$atts['image_styles']       = $this->get_image_styles( $atts );
			$atts['morph_classes']      = $this->get_morph_holder_classes( $atts );
			$atts['morph_shape_styles'] = $this->get_morph_holder_styles( $atts );

			return becca_core_get_template_part( 'shortcodes/single-image', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-single-image';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['parallax_item'] ) && ( 'yes' === $atts['parallax_item'] ) ? 'qodef-parallax-item' : '';
			$holder_classes[] = ( 'yes' === $atts['retina_scaling'] ) ? 'qodef--retina' : '';
			$holder_classes[] = ! empty( $atts['content_alignment'] ) ? 'qodef-alignment--' . $atts['content_alignment'] : '';
			$holder_classes[] = ( 'yes' === $atts['morph_mask'] ) ? 'qodef--morph-mask' : '';

			return implode( ' ', $holder_classes );
		}

		private function get_image_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['image_border_radius'] ) ) {
				$styles[] = 'border-radius: ' . $atts['image_border_radius'];
			}

			return $styles;
		}

		public function get_morph_holder_classes( $atts ) {
			$holder_classes = array();

			$holder_classes[] = 'qodef-svg-morph-holder';

			return implode( ' ', $holder_classes );
		}

		public function get_morph_holder_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['morph_shape_position_x'] ) {
				$styles[] = '--qodef--morph-shape-position-x: ' . floatval( $atts['morph_shape_position_x'] ) . '%';
			}

			if ( '' !== $atts['morph_shape_scale_x'] ) {
				$styles[] = '--qodef--morph-shape-scale-x: ' . floatval( $atts['morph_shape_scale_x'] );
			}

			return $styles;
		}
	}
}
