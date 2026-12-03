<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Boopickleball_Training_Groups_Control extends \Elementor\Control_Repeater {
	const TYPE = 'bp_training_groups';

	public function get_type() {
		return self::TYPE;
	}

	protected function get_default_settings() {
		return array_merge( parent::get_default_settings(), array( 'classes' => 'elementor-control-type-repeater' ) );
	}
}
