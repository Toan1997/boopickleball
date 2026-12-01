<?php

if ( ! function_exists( 'becca_core_add_author_info_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function becca_core_add_author_info_widget( $widgets ) {
		$widgets[] = 'BeccaCore_Author_Info_Widget';

		return $widgets;
	}

	add_filter( 'becca_core_filter_register_widgets', 'becca_core_add_author_info_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class BeccaCore_Author_Info_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$widget_mapped = $this->import_shortcode_options(
				array(
					'shortcode_base' => 'becca_core_author_info',
				)
			);

			if ( $widget_mapped ) {
				$this->set_base( 'becca_core_author_info' );
				$this->set_name( esc_html__( 'Becca Author Info', 'becca-core' ) );
				$this->set_description( esc_html__( 'Add a author info element into widget areas', 'becca-core' ) );
			}
		}

		public function render( $atts ) {
			echo BeccaCore_Author_Info_Shortcode::call_shortcode( $atts ); // XSS OK
		}
	}
}
