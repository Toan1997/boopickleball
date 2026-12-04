<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Boopickleball_Sponsor_Widget extends \Elementor\Widget_Base {
	public function get_name() {
		return 'boopickleball-sponsor';
	}

	public function get_title() {
		return 'Boopickleball Sponsor & Experience';
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	protected function register_controls() {
		$this->start_controls_section( 'sponsor', array( 'label' => 'Sponsor' ) );
		foreach ( array( 'sponsor_label' => 'Intro label', 'sponsor_name' => 'Sponsor name', 'sponsor_tagline' => 'Tagline' ) as $key => $label ) {
			$this->add_control( $key, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );
		}
		$this->add_control( 'sponsor_logo', array( 'label' => 'Logo', 'type' => \Elementor\Controls_Manager::MEDIA, 'media_types' => array( 'image' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'experience', array( 'label' => 'Experience' ) );
		foreach ( array( 'experience_label' => 'Intro label', 'experience_title' => 'Heading', 'quote_credit' => 'Quote credit' ) as $key => $label ) {
			$this->add_control( $key, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );
		}
		$this->add_control( 'player_quote', array( 'label' => 'Player quote', 'type' => \Elementor\Controls_Manager::TEXTAREA ) );

		$metric = new \Elementor\Repeater();
		$metric->add_control( 'value', array( 'label' => 'Value', 'type' => \Elementor\Controls_Manager::TEXT ) );
		$metric->add_control( 'label', array( 'label' => 'Label', 'type' => \Elementor\Controls_Manager::TEXT ) );
		$this->add_control(
			'metrics',
			array(
				'label'         => 'Metrics',
				'type'          => \Elementor\Controls_Manager::REPEATER,
				'fields'        => $metric->get_controls(),
				'title_field'   => '{{ label }}',
				'button_text'   => 'Add Metric',
				'prevent_empty' => false,
				'save_default'  => true,
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$logo_id  = (int) ( $settings['sponsor_logo']['id'] ?? 0 );
		$title_id = 'bp-sponsor-title-' . $this->get_id();
		$metrics  = array_filter(
			$settings['metrics'] ?? array(),
			static function ( $item ) {
				return '' !== trim( $item['value'] ?? '' ) && '' !== trim( $item['label'] ?? '' );
			}
		);
		?>
		<section class="bp-sponsor" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
			<header class="bp-sponsor-brand">
				<p class="bp-kicker"><?php echo esc_html( $settings['sponsor_label'] ?? '' ); ?></p>
				<h2 id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( $settings['sponsor_name'] ?? '' ); ?></h2>
				<?php if ( $logo_id ) : ?>
					<?php echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'bp-sponsor-logo', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
				<p class="bp-sponsor-tagline"><?php echo esc_html( $settings['sponsor_tagline'] ?? '' ); ?></p>
			</header>

			<div class="bp-sponsor-proof">
				<div>
					<p class="bp-kicker"><?php echo esc_html( $settings['experience_label'] ?? '' ); ?></p>
					<h3><?php echo esc_html( $settings['experience_title'] ?? '' ); ?></h3>
				</div>
				<?php if ( ! empty( $settings['player_quote'] ) ) : ?>
					<figure class="bp-sponsor-quote">
						<blockquote><p>“<?php echo esc_html( $settings['player_quote'] ); ?>”</p></blockquote>
						<?php if ( ! empty( $settings['quote_credit'] ) ) : ?>
							<figcaption><?php echo esc_html( $settings['quote_credit'] ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>
			</div>

			<?php if ( $metrics ) : ?>
				<dl class="bp-sponsor-stats">
					<?php foreach ( $metrics as $item ) : ?>
						<div>
							<dt><?php echo esc_html( $item['label'] ); ?></dt>
							<dd><?php echo esc_html( $item['value'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		</section>
		<?php
	}
}
