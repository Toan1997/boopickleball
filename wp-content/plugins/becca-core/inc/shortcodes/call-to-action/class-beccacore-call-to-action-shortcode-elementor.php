<?php

class BeccaCore_Call_To_Action_Shortcode_Elementor extends BeccaCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'becca_core_call_to_action' );

		parent::__construct( $data, $args );
	}
}

becca_core_register_new_elementor_widget( new BeccaCore_Call_To_Action_Shortcode_Elementor() );
