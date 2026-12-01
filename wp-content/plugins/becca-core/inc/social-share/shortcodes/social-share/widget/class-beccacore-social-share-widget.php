<?php

if ( ! function_exists( 'becca_core_add_social_share_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function becca_core_add_social_share_widget( $widgets ) {
		$widgets[] = 'BeccaCore_Social_Share_Widget';

		return $widgets;
	}

	add_filter( 'becca_core_filter_register_widgets', 'becca_core_add_social_share_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class BeccaCore_Social_Share_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$widget_mapped = $this->import_shortcode_options(
				array(
					'shortcode_base' => 'becca_core_social_share',
				)
			);

			if ( $widget_mapped ) {
				$this->set_base( 'becca_core_social_share' );
				$this->set_name( esc_html__( 'Becca Social Share', 'becca-core' ) );
				$this->set_description( esc_html__( 'Add a social share element into widget areas', 'becca-core' ) );
			}
		}

		public function render( $atts ) {
			echo BeccaCore_Social_Share_Shortcode::call_shortcode( $atts ); // XSS OK
		}
	}
}
