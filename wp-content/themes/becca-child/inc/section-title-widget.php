<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Keep the existing HTML widget layout and give its main heading a text field. */
class Boopickleball_Section_Title_Widget extends \Elementor\Widget_Html {
	public function get_name() {
		return 'boopickleball-section-title';
	}

	public function get_title() {
		return 'Boopickleball Section';
	}

	public function get_icon() {
		return 'eicon-heading';
	}

	protected function register_controls() {
		$this->start_controls_section( 'bp_heading', array( 'label' => 'Heading' ) );
		$this->add_control(
			'bp_section_title',
			array(
				'label'       => 'Section title',
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$this->end_controls_section();
		parent::register_controls();
	}

	protected function render() {
		$title = trim( (string) $this->get_settings_for_display( 'bp_section_title' ) );
		if ( '' === $title ) {
			parent::render();
			return;
		}

		$html = (string) $this->get_settings_for_display( 'html' );
		$html = preg_replace_callback(
			'~(<h2\b[^>]*>).*?(</h2>)~is',
			static function ( $match ) use ( $title ) {
				return $match[1] . esc_html( $title ) . $match[2];
			},
			$html,
			1
		);
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Same markup as the Elementor HTML widget, with an escaped title.
	}

	protected function content_template() {
		// Use the same server-side rendering in the editor preview.
	}
}
