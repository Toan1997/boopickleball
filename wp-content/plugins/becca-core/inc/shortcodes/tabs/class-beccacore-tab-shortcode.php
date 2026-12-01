<?php

if ( ! function_exists( 'becca_core_add_tabs_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_tabs_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Tabs_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_tabs_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Tabs_Shortcode extends BeccaCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'becca_core_filter_tabs_layouts', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/tabs' );
			$this->set_base( 'becca_core_tabs' );
			$this->set_name( esc_html__( 'Tabs', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds tabs holder', 'becca-core' ) );
			$this->set_is_parent_shortcode( true );
			$this->set_child_elements(
				array(
					'becca_core_tabs_child',
				)
			);
			$this->set_scripts(
				array(
					'jquery-ui-tabs' => array(
						'registered' => true,
					),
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
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'orientation',
					'title'         => esc_html__( 'Orientation', 'becca-core' ),
					'options'       => array(
						'horizontal' => esc_html__( 'Horizontal', 'becca-core' ),
						'vertical'   => esc_html__( 'Vertical', 'becca-core' ),
					),
					'default_value' => 'horizontal',
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'center_align_titles',
                    'title'         => esc_html__( 'Center Align Titles', 'becca-core' ),
                    'default_value' => 'no',
                    'options'       => becca_core_get_select_type_options_pool( 'no_yes', false ),
                    'dependency' => array(
                        'hide' => array(
                            'orientation' => array(
                                'values'        => 'vertical',
                                'default_value' => 'horizontal',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Tabs Title Style', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'active_tab_color',
                    'title'      => esc_html__( 'Active Tab Color', 'becca-core' ),
                    'group'      => esc_html__( 'Tabs Title Style', 'becca-core' ),
                )
            );
		}

		public function load_assets() {
			wp_enqueue_script( 'jquery-ui-tabs' );
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
            $atts['holder_styles']  = $this->get_holder_styles( $atts );
			$atts['tabs_titles']    = $this->get_tabs_titles( $content );
			$atts['content']        = preg_replace( '/\[becca_core_tabs_child/i', '[becca_core_tabs_child layout="' . $atts['layout'] . '"', $content );

			return becca_core_get_template_part( 'shortcodes/tabs', 'variations/' . $atts['layout'] . '/templates/holder', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-tabs';
			$holder_classes[] = 'clear';
			$holder_classes[] = ! empty( $atts['orientation'] ) ? 'qodef-orientation--' . $atts['orientation'] : '';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
            $holder_classes[] = ! empty( $atts['center_align_titles'] ) ? 'qodef-center-align-titles--' . $atts['center_align_titles'] : '';

			return implode( ' ', $holder_classes );
		}

        private function get_holder_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['active_tab_color'] ) ) {
                $styles[] = '--qode-active-tab-color: ' . $atts['active_tab_color'];
            }

            return $styles;
        }

		private function get_tabs_titles( $content ) {
			// Extract tab titles
			preg_match_all( '/tab_title="([^\"]+)"/i', $content, $titles, PREG_OFFSET_CAPTURE );
			$tab_titles = array();

			/**
			 * get tab titles array
			 */
			if ( isset( $titles[0] ) ) {
				$tab_titles = $titles[0];
			}

			$tab_title_array = array();

			foreach ( $tab_titles as $tab ) {
				preg_match( '/tab_title="([^\"]+)"/i', $tab[0], $tab_matches, PREG_OFFSET_CAPTURE );
				$tab_title_array[] = $tab_matches[1][0];
			}

			return $tab_title_array;
		}
	}
}
