<?php

class BeccaCore_Nft_Info_Banner_Shortcode_Elementor extends BeccaCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'becca_core_nft_info_banner' );

		parent::__construct( $data, $args );
	}
}

becca_core_register_new_elementor_widget( new BeccaCore_Nft_Info_Banner_Shortcode_Elementor() );
