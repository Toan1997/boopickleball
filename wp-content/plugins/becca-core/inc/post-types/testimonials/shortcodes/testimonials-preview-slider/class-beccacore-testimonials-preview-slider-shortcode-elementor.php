<?php

class BeccaCore_Testimonials_Preview_Slider_Shortcode_Elementor extends BeccaCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'becca_core_testimonials_preview_slider' );

		parent::__construct( $data, $args );
	}
}

becca_core_register_new_elementor_widget( new BeccaCore_Testimonials_Preview_Slider_Shortcode_Elementor() );
