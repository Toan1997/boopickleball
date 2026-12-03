<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Boopickleball_FAQ_Widget extends \Elementor\Widget_Base {
	const TITLE = 'Frequently Answered Questions.';

	const GROUPS = array(
		'bookings'  => 'Bookings & Cancellation.',
		'equipment' => 'Equipments & Additional Players.',
	);

	public function __construct( $data = array(), $args = null ) {
		if ( $data && 'yes' !== ( $data['settings']['question_open_states_initialized'] ?? '' ) ) {
			$data['settings'] = self::initialize_open_states( $data['settings'] ?? array() );
		}

		parent::__construct( $data, $args );
	}

	private static function initialize_open_states( array $settings ) {
		// Preserve the first open answer on existing pages and keep later settings independent of question order.
		$settings['question_open_states_initialized'] = 'yes';
		$first_question = null;

		foreach ( array_keys( self::GROUPS ) as $group ) {
			foreach ( (array) ( $settings[ $group ] ?? array() ) as $index => $item ) {
				if ( isset( $item['open_by_default'] ) ) {
					return $settings;
				}
				if ( null === $first_question && '' !== trim( (string) ( $item['question'] ?? '' ) ) && '' !== trim( (string) ( $item['answer'] ?? '' ) ) ) {
					$first_question = array( $group, $index );
				}
			}
		}

		if ( null !== $first_question ) {
			list( $group, $index ) = $first_question;
			$settings[ $group ][ $index ]['open_by_default'] = 'yes';
		}

		return $settings;
	}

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
		$this->start_controls_section( 'heading', array( 'label' => 'Heading' ) );
		$this->add_control( 'question_open_states_initialized', array( 'type' => \Elementor\Controls_Manager::HIDDEN, 'default' => '' ) );
		$this->add_control(
			'section_title',
			array(
				'label'       => 'Section title',
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => self::TITLE,
				'label_block' => true,
			)
		);
		$this->end_controls_section();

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
		$repeater->add_control(
			'open_by_default',
			array(
				'label'        => 'Open by default',
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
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
		$title    = trim( (string) ( $settings['section_title'] ?? '' ) );
		$title_id = 'bp-home-faq-title-' . $this->get_id();
		?>
		<section class="bp-home-faq" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
			<header class="bp-home-faq-heading">
				<h2 id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( '' === $title ? self::TITLE : $title ); ?></h2>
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
							<details<?php if ( 'yes' === ( $item['open_by_default'] ?? '' ) ) : ?> open<?php endif; ?>>
								<summary>
									<span><?php echo esc_html( $question ); ?></span>
									<span class="bp-disclosure-toggle" aria-hidden="true"></span>
								</summary>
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
