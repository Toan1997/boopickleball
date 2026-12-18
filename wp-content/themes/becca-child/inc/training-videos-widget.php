<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class Boopickleball_Video_List_Widget extends Boopickleball_Editable_Content_Widget {
	protected const GRID_CLASS = 'bp-media-grid';

	protected function legacy_defaults() {
		$defaults = array();
		foreach ( $this->definition()['groups'] as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				$defaults[ $key ] = $field[2];
			}
		}
		return $defaults;
	}

	protected function legacy_video( array $settings, $prefix, $id ) {
		return array(
			'_id'         => $id,
			'video_title' => $settings[ $prefix . 'title' ],
			'description' => $settings[ $prefix . 'description' ],
			'duration'    => $settings[ $prefix . 'duration' ],
			'video'       => $settings[ $prefix . 'file' ],
			'poster'      => $settings[ $prefix . 'poster' ],
		);
	}

	protected function add_videos_control( $owner ) {
		$videos = new \Elementor\Repeater();
		$videos->add_control( 'video_title', array( 'label' => 'Video title', 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );
		$videos->add_control( 'video', array( 'label' => 'Video', 'type' => \Elementor\Controls_Manager::MEDIA, 'media_types' => array( 'video' ) ) );
		$videos->add_control( 'poster', array( 'label' => 'Poster image', 'type' => \Elementor\Controls_Manager::MEDIA, 'media_types' => array( 'image' ) ) );
		$videos->add_control( 'description', array( 'label' => 'Description', 'type' => \Elementor\Controls_Manager::TEXTAREA ) );
		$videos->add_control( 'duration', array( 'label' => 'Duration', 'type' => \Elementor\Controls_Manager::TEXT, 'placeholder' => '00:30' ) );

		$owner->add_control(
			'videos',
			array(
				'label'         => 'Videos',
				'type'          => \Elementor\Controls_Manager::REPEATER,
				'fields'        => $videos->get_controls(),
				'title_field'   => '{{ video_title }}',
				'button_text'   => 'Add Video',
				'prevent_empty' => false,
				'save_default'  => true,
			)
		);
	}

	protected function render_video_grid( array $videos, $grouped = false ) {
		if ( ! $videos ) {
			return;
		}
		?>
		<div class="<?php echo esc_attr( static::GRID_CLASS ); ?>">
			<?php foreach ( $videos as $video ) : ?>
				<?php $this->render_video( $video, $grouped ); ?>
			<?php endforeach; ?>
		</div>
		<?php
	}

	private function render_video( array $video, $grouped ) {
		$file = esc_url( $this->resolve_control_url( $video['video'] ?? array() ) );
		if ( '' === $file ) {
			return;
		}

		$title  = trim( (string) ( $video['video_title'] ?? '' ) );
		$title  = '' === $title ? 'Training video' : $title;
		$poster = esc_url( $this->resolve_control_url( $video['poster'] ?? array() ) );
		$poster_id = (int) ( $video['poster']['id'] ?? 0 );
		$poster_alt = $poster_id ? get_post_meta( $poster_id, '_wp_attachment_image_alt', true ) : '';
		?>
		<article class="bp-media-item">
			<a class="bp-play" href="<?php echo $file; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" data-bp-video="<?php echo esc_attr( $title ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Play %s', $title ) ); ?>">
				<?php if ( '' !== $poster ) : ?>
				<img loading="lazy" decoding="async" width="640" height="400" src="<?php echo $poster; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" alt="<?php echo esc_attr( $poster_alt ); ?>">
				<?php endif; ?>
				<span aria-hidden="true">▶</span>
				<?php if ( ! empty( $video['duration'] ) ) : ?>
					<small aria-hidden="true"><?php echo esc_html( $video['duration'] ); ?></small>
				<?php endif; ?>
			</a>
			<div class="bp-media-copy">
				<?php if ( $grouped ) : ?>
					<h4><?php echo esc_html( $title ); ?></h4>
				<?php else : ?>
					<h3><?php echo esc_html( $title ); ?></h3>
				<?php endif; ?>
				<?php if ( ! empty( $video['description'] ) ) : ?>
					<p><?php echo esc_html( $video['description'] ); ?></p>
				<?php endif; ?>
			</div>
		</article>
		<?php
	}
}

abstract class Boopickleball_Training_Videos_Widget extends Boopickleball_Video_List_Widget {
	public function __construct( $data = array(), $args = null ) {
		if ( $data && ! array_key_exists( 'training_groups', $data['settings'] ?? array() ) ) {
			$data['settings'] = $this->convert_legacy_settings( $data['settings'] ?? array() );
		}

		parent::__construct( $data, $args );
	}

	private function convert_legacy_settings( array $settings ) {
		$defaults = $this->legacy_defaults();
		$legacy   = array_replace( $defaults, $settings );
		$groups   = array();

		foreach ( array_keys( $defaults ) as $key ) {
			if ( preg_match( '/^group_(\d+)_title$/', $key, $matches ) ) {
				$number = (int) $matches[1];
				$groups[ $number ] = array(
					'_id'             => sprintf( 'bpg%04d', $number ),
					'group_title'     => $legacy[ $key ],
					'description'     => $legacy[ "group_{$number}_intro" ],
					'open_by_default' => $legacy[ 1 === $number ? 'open_first_group' : "group_{$number}_open_by_default" ],
					'videos'          => array(),
				);
			} elseif ( preg_match( '/^group_(\d+)_video_(\d+)_title$/', $key, $matches ) ) {
				$number = (int) $matches[1];
				$video  = (int) $matches[2];
				$prefix = "group_{$number}_video_{$video}_";
				$groups[ $number ]['videos'][] = $this->legacy_video( $legacy, $prefix, sprintf( 'bpv%02d%02d', $number, $video ) );
			}
		}

		$settings = array_diff_key( $settings, $defaults );
		$settings['training_groups'] = array_values( $groups );
		return $settings;
	}

	protected function register_controls() {
		$this->start_controls_section( 'groups', array( 'label' => 'Groups' ) );

		$groups = new \Elementor\Repeater();
		$groups->add_control( 'group_title', array( 'label' => 'Group title', 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );
		$groups->add_control( 'description', array( 'label' => 'Group description', 'type' => \Elementor\Controls_Manager::TEXTAREA ) );
		$groups->add_control( 'open_by_default', array( 'label' => 'Open by default', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$this->add_videos_control( $groups );
		$this->add_control(
			'training_groups',
			array(
				'label'         => 'Training groups',
				'type'          => Boopickleball_Training_Groups_Control::TYPE,
				'fields'        => $groups->get_controls(),
				'title_field'   => '{{ group_title }}',
				'button_text'   => 'Add Group',
				'prevent_empty' => false,
				'save_default'  => true,
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$groups = $this->get_settings_for_display( 'training_groups' );
		if ( empty( $groups ) ) {
			return;
		}
		?>
		<div class="bp-library">
			<?php foreach ( $groups as $group ) : ?>
				<?php
				$title = trim( (string) ( $group['group_title'] ?? '' ) );
				if ( '' === $title ) {
					continue;
				}
				?>
				<details class="bp-library-item"<?php if ( 'yes' === ( $group['open_by_default'] ?? '' ) ) : ?> open<?php endif; ?>>
					<summary>
						<h3><?php echo esc_html( $title ); ?></h3>
						<span class="bp-disclosure-toggle" aria-hidden="true"></span>
					</summary>
					<div>
						<?php if ( ! empty( $group['description'] ) ) : ?>
							<p class="bp-level-copy"><?php echo esc_html( $group['description'] ); ?></p>
						<?php endif; ?>
						<?php $this->render_video_grid( (array) ( $group['videos'] ?? array() ), true ); ?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
		<?php
	}
}

class Boopickleball_Pro_Drills_Widget extends Boopickleball_Training_Videos_Widget {
	protected const LAYOUT = 'pro-drills';
}

class Boopickleball_Plyometric_Widget extends Boopickleball_Training_Videos_Widget {
	protected const LAYOUT = 'plyometric';
}

abstract class Boopickleball_Flat_Videos_Widget extends Boopickleball_Video_List_Widget {
	public function __construct( $data = array(), $args = null ) {
		if ( $data && ! array_key_exists( 'videos', $data['settings'] ?? array() ) ) {
			$settings = $data['settings'] ?? array();
			$defaults = $this->legacy_defaults();
			$legacy   = array_replace( $defaults, $settings );
			$videos   = array();

			foreach ( array_keys( $defaults ) as $key ) {
				if ( preg_match( '/^video_(\d+)_title$/', $key, $matches ) ) {
					$number   = (int) $matches[1];
					$videos[] = $this->legacy_video( $legacy, "video_{$number}_", sprintf( 'bpv%04d', $number ) );
				}
			}

			$data['settings']           = array_diff_key( $settings, $defaults );
			$data['settings']['videos'] = $videos;
		}

		parent::__construct( $data, $args );
	}

	protected function register_controls() {
		$this->start_controls_section( 'video_list', array( 'label' => 'Videos' ) );
		$this->add_videos_control( $this );
		$this->end_controls_section();
	}

	protected function render() {
		$this->render_video_grid( (array) $this->get_settings_for_display( 'videos' ) );
	}
}

class Boopickleball_Match_Videos_Widget extends Boopickleball_Flat_Videos_Widget {
	protected const LAYOUT = 'match-videos';
}

class Boopickleball_Collaboration_Videos_Widget extends Boopickleball_Flat_Videos_Widget {
	protected const LAYOUT     = 'collaboration-videos';
	protected const GRID_CLASS = 'bp-media-grid bp-collab-videos';
}
