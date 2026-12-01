<?php

class BeccaCore_Comparison_Pricing_Table_Shortcode_Elementor extends BeccaCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'becca_core_comparison_pricing_table_holder' );

		parent::__construct( $data, $args );
	}
}

becca_core_register_new_elementor_widget( new BeccaCore_Comparison_Pricing_Table_Shortcode_Elementor() );
