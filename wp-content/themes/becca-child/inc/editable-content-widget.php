<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class Boopickleball_Editable_Content_Widget extends \Elementor\Widget_Base {
	protected const LAYOUT = '';

	public static function register_layouts( $widgets_manager ) {
		$layouts = array(
			Boopickleball_Hero_Actions_Widget::class,
			Boopickleball_Training_Links_Widget::class,
			Boopickleball_Collaboration_Videos_Widget::class,
			Boopickleball_Pro_Drills_Widget::class,
			Boopickleball_Plyometric_Widget::class,
			Boopickleball_Match_Videos_Widget::class,
			Boopickleball_Testimonials_Widget::class,
			Boopickleball_About_Coach_Widget::class,
			Boopickleball_Connect_Widget::class,
			Boopickleball_Private_Coaching_Widget::class,
		);

		foreach ( $layouts as $widget_class ) {
			$widgets_manager->register( new $widget_class() );
		}
	}

	public function get_name() {
		return 'boopickleball-content-' . static::LAYOUT;
	}

	public function get_title() {
		return $this->definition()['title'];
	}

	public function get_icon() {
		return 'eicon-edit';
	}

	protected function definition() {
		static $definitions;

		if ( null === $definitions ) {
			$definitions = json_decode( file_get_contents( __DIR__ . '/content-layouts/fields.json' ), true );
		}

		return $definitions[ static::LAYOUT ];
	}

	protected function register_controls() {
		$control_types = array(
			'text'     => \Elementor\Controls_Manager::TEXT,
			'textarea' => \Elementor\Controls_Manager::TEXTAREA,
			'link'     => \Elementor\Controls_Manager::URL,
			'image'    => \Elementor\Controls_Manager::MEDIA,
			'video'    => \Elementor\Controls_Manager::MEDIA,
			'switcher' => \Elementor\Controls_Manager::SWITCHER,
			'number'   => \Elementor\Controls_Manager::NUMBER,
		);

		foreach ( $this->editor_groups() as $index => $group ) {
			$this->start_controls_section( 'content_group_' . $index, array( 'label' => $group['title'] ) );

			foreach ( $group['fields'] as $key => list( $kind, $label, $default ) ) {
				$args = array(
					'label'       => $label,
					'type'        => $control_types[ $kind ],
					'default'     => $default,
					'label_block' => true,
				);

				if ( 'link' === $kind ) {
					$args['options'] = array();
				} elseif ( 'image' === $kind || 'video' === $kind ) {
					$args['media_types']     = array( $kind );
					$args['default']['url'] = $this->resolve_url( $default['url'] );
				} elseif ( 'switcher' === $kind ) {
					$args['return_value'] = 'yes';
				}

				$this->add_control( $key, array_merge( $args, $group['fields'][ $key ][3] ?? array() ) );
			}

			$this->end_controls_section();
		}
	}

	protected function editor_groups() {
		return $this->definition()['groups'];
	}

	protected function layout_tokens( array $tokens, array $settings ) {
		return $tokens;
	}

	private function resolve_url( $url ) {
		$uploads_prefix = '/wp-content/uploads/';

		if ( str_starts_with( $url, $uploads_prefix ) ) {
			$uploads = wp_get_upload_dir();
			return trailingslashit( $uploads['baseurl'] ) . substr( $url, strlen( $uploads_prefix ) );
		}

		if ( str_starts_with( $url, '/' ) && ! str_starts_with( $url, '//' ) ) {
			return home_url( $url );
		}

		return $url;
	}

	protected function resolve_control_url( $control ) {
		$attachment_url = empty( $control['id'] ) ? false : wp_get_attachment_url( (int) $control['id'] );
		return $attachment_url ?: $this->resolve_url( $control['url'] ?? '' );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$tokens   = array();

		foreach ( $this->definition()['groups'] as $group ) {
			foreach ( $group['fields'] as $key => $field ) {
				$kind  = $field[0];
				$value = $settings[ $key ] ?? $field[2];

				if ( 'image' === $kind || 'video' === $kind || 'link' === $kind ) {
					$value = esc_url( $this->resolve_control_url( $value ) );
				} else {
					$value = esc_html( $value );
				}

				$tokens[ '{{' . $key . '}}' ] = $value;
			}
		}

		// The bundled templates are trusted and each editable value is escaped above.
		$template = file_get_contents( __DIR__ . '/content-layouts/' . static::LAYOUT . '.html' );
		echo strtr( $template, $this->layout_tokens( $tokens, $settings ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

class Boopickleball_Hero_Actions_Widget extends Boopickleball_Editable_Content_Widget {
	protected const LAYOUT = 'hero-actions';
}

class Boopickleball_Training_Links_Widget extends Boopickleball_Editable_Content_Widget {
	protected const LAYOUT = 'training-links';
}

class Boopickleball_Testimonials_Widget extends Boopickleball_Editable_Content_Widget {
	protected const LAYOUT = 'testimonials';
}

class Boopickleball_About_Coach_Widget extends Boopickleball_Editable_Content_Widget {
	protected const LAYOUT = 'about-coach';
}

class Boopickleball_Connect_Widget extends Boopickleball_Editable_Content_Widget {
	protected const LAYOUT = 'connect';

	public function __construct( $data = array(), $args = null ) {
		foreach ( array( 'card_1_button_1', 'card_3_button_1' ) as $key ) {
			$settings = $data['settings'] ?? array();
			if ( isset( $settings[ $key . '_message' ] ) || empty( $settings[ $key . '_url' ]['url'] ) ) {
				continue;
			}
			wp_parse_str( wp_parse_url( $settings[ $key . '_url' ]['url'], PHP_URL_QUERY ) ?: '', $query );
			if ( isset( $query['text'] ) && is_string( $query['text'] ) ) {
				$data['settings'][ $key . '_message' ] = $query['text'];
			}
		}
		parent::__construct( $data, $args );
	}
}

class Boopickleball_Private_Coaching_Widget extends Boopickleball_Editable_Content_Widget {
	protected const LAYOUT = 'private-coaching';

	public function __construct( $data = array(), $args = null ) {
		if ( 'Booking contact details will be added here. For now, review the programs or reach out through the contact information provided by Boopickleball.' === ( $data['settings']['section_10_paragraph_1'] ?? '' ) ) {
			unset( $data['settings']['section_10_paragraph_1'] );
		}
		parent::__construct( $data, $args );
	}

	protected function editor_groups() {
		$groups = parent::editor_groups();
		if ( ! bp_program_catalog() ) {
			return $groups;
		}

		foreach ( $groups as $index => &$group ) {
			$group['fields'] = array_filter(
				$group['fields'],
				static fn( $key ) => ! str_starts_with( $key, 'package_' ) && ! in_array( $key, array( 'section_1_heading_1', 'section_1_point_1' ), true ),
				ARRAY_FILTER_USE_KEY
			);
			if ( ! $group['fields'] ) {
				unset( $groups[ $index ] );
			}
		}
		return $groups;
	}

	protected function layout_tokens( array $tokens, array $settings ) {
		$catalog = bp_program_catalog();
		$program = $catalog['programs']['private'] ?? array();
		if ( $program ) {
			$tokens['{{section_1_heading_1}}'] = esc_html( $program['detail_title'] );
			$tokens['{{section_1_point_1}}']   = esc_html( $program['duration'] );
		}
		$tokens['{{private_packages}}'] = bp_program_private_cards( $catalog['packages'] ?? bp_program_legacy_packages( $settings ) );
		return $tokens;
	}
}
