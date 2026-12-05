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
		if ( $data ) {
			$data['settings'] = self::migrate_groups( $data['settings'] ?? array() );
		}

		parent::__construct( $data, $args );
	}

	private static function migrate_groups( array $settings ) {
		// An explicitly empty list must stay empty after every group is removed.
		if ( array_key_exists( 'faq_groups', $settings ) ) {
			return $settings;
		}

		if ( 'yes' !== ( $settings['question_open_states_initialized'] ?? '' ) ) {
			$settings = self::initialize_open_states( $settings );
		}

		$groups = array();
		foreach ( self::GROUPS as $key => $title ) {
			$groups[] = array(
				'_id'         => 'faq' . $key,
				'group_title' => $title,
				'questions'   => array_values( (array) ( $settings[ $key ] ?? array() ) ),
			);
			unset( $settings[ $key ] );
		}
		$settings['faq_groups'] = $groups;

		return $settings;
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
		$this->add_control(
			'questions_help',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => 'Open <strong>Groups</strong> below and click <strong>Add Group</strong> to create a category. Enter its <strong>Group title</strong>, then use <strong>Add Question</strong> inside that group. Drag groups or questions to reorder them, and click Update to save. A group appears on the page once it has a title and at least one complete question and answer.',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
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

		$groups = new \Elementor\Repeater();
		$groups->add_control(
			'group_title',
			array(
				'label'       => 'Group title',
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$groups->add_control(
			'questions',
			array(
				'label'         => 'Questions',
				'type'          => \Elementor\Controls_Manager::REPEATER,
				'fields'        => $repeater->get_controls(),
				'title_field'   => '{{ question || "New question" }}',
				'button_text'   => 'Add Question',
				'description'   => 'Add as many questions as you need. Fill in both Question and Answer to display a question.',
				'default'       => array(),
				'prevent_empty' => false,
				'save_default'  => true,
			)
		);

		$default_groups = array();
		foreach ( self::GROUPS as $key => $title ) {
			$default_groups[] = array( '_id' => 'faq' . $key, 'group_title' => $title, 'questions' => array() );
		}
		$this->start_controls_section( 'groups_section', array( 'label' => 'Groups' ) );
		$this->add_control(
			'faq_groups',
			array(
				'label'         => 'FAQ groups',
				'type'          => Boopickleball_Training_Groups_Control::TYPE,
				'fields'        => $groups->get_controls(),
				'title_field'   => '{{ group_title || "New group" }}',
				'button_text'   => 'Add Group',
				'default'       => $default_groups,
				'prevent_empty' => false,
				'save_default'  => true,
			)
		);
		$this->end_controls_section();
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
			<?php foreach ( (array) ( $settings['faq_groups'] ?? array() ) as $group ) : ?>
				<?php
				$title     = trim( (string) ( $group['group_title'] ?? '' ) );
				$questions = array_filter(
					(array) ( $group['questions'] ?? array() ),
					static function ( $item ) {
						return '' !== trim( (string) ( $item['question'] ?? '' ) ) && '' !== trim( (string) ( $item['answer'] ?? '' ) );
					}
				);
				if ( '' === $title || ! $questions ) {
					continue;
				}
				?>
				<div class="bp-home-faq-group">
					<h3><?php echo esc_html( $title ); ?></h3>
					<div class="bp-home-faq-list">
						<?php foreach ( $questions as $item ) : ?>
							<?php
							$question = trim( (string) ( $item['question'] ?? '' ) );
							$answer   = trim( (string) ( $item['answer'] ?? '' ) );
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
