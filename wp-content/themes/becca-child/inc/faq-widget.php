<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Boopickleball_FAQ_Widget extends \Elementor\Widget_Base {
	const GROUPS = array(
		'bookings'  => 'Bookings & Cancellation.',
		'equipment' => 'Equipments & Additional Players.',
	);

	public function get_name() {
		return 'boopickleball-faq';
	}

	public function get_title() {
		return 'Boopickleball FAQ';
	}

	public function get_icon() {
		return 'eicon-help-o';
	}

	protected function register_controls() {
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'question',
			array(
				'label'       => 'Question',
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'answer',
			array(
				'label' => 'Answer',
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
				'rows'  => 4,
			)
		);

		foreach ( self::GROUPS as $key => $title ) {
			$this->start_controls_section( $key . '_section', array( 'label' => $title ) );
			$this->add_control(
				$key,
				array(
					'label'       => 'Questions',
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $repeater->get_controls(),
					'title_field' => '{{ question }}',
				)
			);
			$this->end_controls_section();
		}
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$title_id = 'bp-home-faq-title-' . $this->get_id();
		?>
		<section class="bp-home-faq" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
			<header class="bp-home-faq-heading">
				<h2 id="<?php echo esc_attr( $title_id ); ?>">Frequently Answered Questions.</h2>
			</header>
			<?php foreach ( self::GROUPS as $key => $title ) : ?>
				<div class="bp-home-faq-group">
					<h3><?php echo esc_html( $title ); ?></h3>
					<div class="bp-home-faq-list">
						<?php foreach ( (array) ( $settings[ $key ] ?? array() ) as $item ) : ?>
							<?php
							$question = trim( (string) ( $item['question'] ?? '' ) );
							$answer   = trim( (string) ( $item['answer'] ?? '' ) );
							if ( '' === $question || '' === $answer ) {
								continue;
							}
							?>
							<details>
								<summary><?php echo esc_html( $question ); ?></summary>
								<p><?php echo nl2br( esc_html( $answer ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</section>
		<?php
	}
}
