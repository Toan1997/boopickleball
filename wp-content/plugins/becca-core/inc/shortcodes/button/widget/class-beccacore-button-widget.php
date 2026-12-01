<?php

if ( ! function_exists( 'becca_core_add_button_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function becca_core_add_button_widget( $widgets ) {
		$widgets[] = 'BeccaCore_Button_Widget';

		return $widgets;
	}

	add_filter( 'becca_core_filter_register_widgets', 'becca_core_add_button_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class BeccaCore_Button_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$widget_mapped = $this->import_shortcode_options(
				array(
					'shortcode_base' => 'becca_core_button',
				)
			);
			if ( $widget_mapped ) {
				$this->set_base( 'becca_core_button' );
				$this->set_name( esc_html__( 'Becca Button', 'becca-core' ) );
				$this->set_description( esc_html__( 'Add a button element into widget areas', 'becca-core' ) );
			}
		}

		public function render( $atts ) {
			echo BeccaCore_Button_Shortcode::call_shortcode( $atts ); // XSS OK
		}
	}
}
