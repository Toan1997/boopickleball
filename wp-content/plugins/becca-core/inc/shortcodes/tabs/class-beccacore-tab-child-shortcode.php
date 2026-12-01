<?php

if ( ! function_exists( 'becca_core_add_tabs_child_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function becca_core_add_tabs_child_shortcode( $shortcodes ) {
		$shortcodes[] = 'BeccaCore_Tabs_Child_Shortcode';

		return $shortcodes;
	}

	add_filter( 'becca_core_filter_register_shortcodes', 'becca_core_add_tabs_child_shortcode' );
}

if ( class_exists( 'BeccaCore_Shortcode' ) ) {
	class BeccaCore_Tabs_Child_Shortcode extends BeccaCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( BECCA_CORE_SHORTCODES_URL_PATH . '/tabs' );
			$this->set_base( 'becca_core_tabs_child' );
			$this->set_name( esc_html__( 'Tabs Child', 'becca-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds tab child to tabs holder', 'becca-core' ) );
			$this->set_is_child_shortcode( true );
			$this->set_parent_elements(
				array(
					'becca_core_tabs',
				)
			);
			$this->set_is_parent_shortcode( true );

            $elementor_sections = array();
            $elementor_templates = array();
            if ( qode_framework_is_installed( 'elementor' ) ) {
                $elementor_sections = becca_core_generate_elementor_templates_control_predefined( $this );
                $elementor_templates = becca_core_return_elementor_templates_predefined();
            }

			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'tab_title',
					'title'      => esc_html__( 'Title', 'becca-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'layout',
					'title'         => esc_html__( 'Layout', 'becca-core' ),
					'default_value' => '',
					'visibility'    => array( 'map_for_page_builder' => false ),
				)
			);

            if ( ! empty( $elementor_templates ) ) {
                $this->set_option( $elementor_sections );
            }

            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_button_text',
                    'title'      => esc_html__( 'Button Text', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_button_link',
                    'title'      => esc_html__( 'Button Link', 'becca-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'tab_button_target',
                    'title'         => esc_html__( 'Button Target', 'becca-core' ),
                    'options'       => becca_core_get_select_type_options_pool( 'link_target' ),
                    'default_value' => '_self',
                )
            );
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['tab_title'] = $atts['tab_title'] . '-' . rand( 0, 1000 );
			$atts['content']   = $content;

			return becca_core_get_template_part( 'shortcodes/tabs', 'variations/' . $atts['layout'] . '/templates/child', '', $atts );
		}
	}
}
