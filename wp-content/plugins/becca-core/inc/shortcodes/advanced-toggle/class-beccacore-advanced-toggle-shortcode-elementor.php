<?php

class BeccaCore_Advanced_Toggle_Shortcode_Elementor extends BeccaCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'becca_core_advanced_toggle' );

		parent::__construct( $data, $args );
	}
}

becca_core_register_new_elementor_widget( new BeccaCore_Advanced_Toggle_Shortcode_Elementor() );
