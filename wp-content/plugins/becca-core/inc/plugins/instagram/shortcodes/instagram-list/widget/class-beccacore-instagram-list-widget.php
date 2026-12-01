<?php

if ( ! function_exists( 'becca_core_add_instagram_list_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function becca_core_add_instagram_list_widget( $widgets ) {
		if ( qode_framework_is_installed( 'instagram' ) ) {
			$widgets[] = 'BeccaCore_Instagram_List_Widget';
		}

		return $widgets;
	}

	add_filter( 'becca_core_filter_register_widgets', 'becca_core_add_instagram_list_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class BeccaCore_Instagram_List_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$this->set_widget_option(
				array(
					'field_type' => 'text',
					'name'       => 'widget_title',
					'title'      => esc_html__( 'Title', 'becca-core' ),
				)
			);
			$widget_mapped = $this->import_shortcode_options(
				array(
					'shortcode_base' => 'becca_core_instagram_list',
				)
			);

			if ( $widget_mapped ) {
				$this->set_base( 'becca_core_instagram_list' );
				$this->set_name( esc_html__( 'Becca Instagram List', 'becca-core' ) );
				$this->set_description( esc_html__( 'Add a instagram list element into widget areas', 'becca-core' ) );
			}
		}

		public function render( $atts ) {
			echo BeccaCore_Instagram_List_Shortcode::call_shortcode( $atts ); // XSS OK
		}
	}
}
