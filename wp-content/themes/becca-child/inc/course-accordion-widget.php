<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Boopickleball_Course_Accordion_Widget extends \Elementor\Widget_Base {
	public function get_name() {
		return 'boopickleball-course-accordion';
	}

	public function get_title() {
		return 'Boopickleball Course Accordion';
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function register_controls() {
		$this->start_controls_section( 'accordion', array( 'label' => 'Accordion' ) );
		$this->add_control(
			'layout',
			array(
				'label'   => 'Layout',
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'lesson',
				'options' => array( 'lesson' => 'Lesson FAQ', 'camp' => 'Camp information' ),
			)
		);

		$item = new \Elementor\Repeater();
		$item->add_control( 'item_title', array( 'label' => 'Title', 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );
		$item->add_control( 'item_content', array( 'label' => 'Content', 'type' => \Elementor\Controls_Manager::WYSIWYG ) );
		$item->add_control( 'open_by_default', array( 'label' => 'Open by default', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );

		$this->add_control(
			'items',
			array(
				'label'         => 'Items',
				'type'          => \Elementor\Controls_Manager::REPEATER,
				'fields'        => $item->get_controls(),
				'title_field'   => '{{ item_title }}',
				'prevent_empty' => false,
				'save_default'  => true,
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( empty( $settings['items'] ) ) {
			return;
		}

		$is_camp = 'camp' === $settings['layout'];
		$class   = $is_camp ? 'bp-camp-accordion' : 'bp-library bp-detail-faq';
		?>
		<div class="<?php echo esc_attr( $class ); ?>">
			<?php foreach ( $settings['items'] as $item ) : ?>
				<?php
				$title = trim( (string) ( $item['item_title'] ?? '' ) );
				$body  = wp_kses_post( wpautop( $item['item_content'] ?? '' ) );
				if ( '' === $title || '' === trim( $body ) ) {
					continue;
				}
				?>
				<details<?php if ( ! $is_camp ) : ?> class="bp-library-item"<?php endif; ?><?php if ( 'yes' === ( $item['open_by_default'] ?? '' ) ) : ?> open<?php endif; ?>>
					<summary><?php echo esc_html( $title ); ?></summary>
					<div><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</details>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
