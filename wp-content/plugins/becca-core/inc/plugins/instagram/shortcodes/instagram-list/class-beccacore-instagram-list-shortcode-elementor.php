<?php

class BeccaCore_Instagram_List_Shortcode_Elementor extends BeccaCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'becca_core_instagram_list' );

		parent::__construct( $data, $args );
	}
}

if ( qode_framework_is_installed( 'instagram' ) ) {
	becca_core_register_new_elementor_widget( new BeccaCore_Instagram_List_Shortcode_Elementor() );
}
