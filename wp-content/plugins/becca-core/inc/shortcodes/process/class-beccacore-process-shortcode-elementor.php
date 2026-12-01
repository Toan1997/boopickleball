<?php

class BeccaCore_Process_Shortcode_Elementor extends BeccaCore_Elementor_Widget_Base {

	function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'becca_core_process' );

		parent::__construct( $data, $args );
	}
}

becca_core_register_new_elementor_widget( new BeccaCore_Process_Shortcode_Elementor() );
