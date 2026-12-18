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
		$old_location_defaults = array(
			'section_8_kicker'      => 'TRAIN WITH BOOPICKLEBALL',
			'section_8_heading_1'   => 'Personal coaching in Da Nang.',
			'section_8_paragraph_1' => 'Private pickleball coaching is available in Da Nang, Vietnam. Contact details, court location, and availability can be confirmed when scheduling.',
			'section_8_city'        => 'DA NANG',
			'section_8_country'     => 'VIETNAM',
		);
		foreach ( $old_location_defaults as $key => $value ) {
			if ( $value === ( $data['settings'][ $key ] ?? null ) ) {
				unset( $data['settings'][ $key ] );
			}
		}
		parent::__construct( $data, $args );
	}

	protected function register_controls() {
		parent::register_controls();
		$this->start_controls_section( 'location_amenities_section', array( 'label' => 'Premium Location Amenities' ) );
		$amenity = new \Elementor\Repeater();
		$amenity->add_control( 'title', array( 'label' => 'Title', 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );
		$amenity->add_control( 'description', array( 'label' => 'Description', 'type' => \Elementor\Controls_Manager::TEXTAREA ) );
		$this->add_control(
			'location_amenities',
			array(
				'label'         => 'Amenities',
				'type'          => \Elementor\Controls_Manager::REPEATER,
				'fields'        => $amenity->get_controls(),
				'title_field'   => '{{ title }}',
				'button_text'   => 'Add Amenity',
				'prevent_empty' => false,
				'save_default'  => true,
				'default'       => array(
					array( 'title' => 'Weather Protection', 'description' => 'Indoor courts allow you to train in rain or sunshine.' ),
					array( 'title' => 'Airflow', 'description' => 'Practice in a spacious, ventilated training environment.' ),
					array( 'title' => 'Quality Courts', 'description' => 'A dedicated pickleball surface for drills and match play.' ),
					array( 'title' => 'Club Facilities', 'description' => 'Changing areas, showers and refreshments on-site.' ),
					array( 'title' => 'Ice Bath', 'description' => 'An optional cold-water recovery facility at the club.' ),
				),
			)
		);
		$this->end_controls_section();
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
		$tokens['{{private_breadcrumb}}'] = bp_seo_breadcrumb_html( get_queried_object_id() );
		$tokens['{{private_related_content}}'] = bp_seo_related_links_html( get_queried_object_id() );
		$tokens['{{location_amenities}}'] = $this->render_amenities( $settings['location_amenities'] ?? array() );
		$venue = array_map( 'trim', array(
			'name'    => $settings['section_8_venue'] ?? '',
			'street'  => $settings['section_8_street'] ?? '',
			'city'    => $settings['section_8_city'] ?? '',
			'country' => $settings['section_8_country'] ?? '',
		) );
		$map_query = implode( ', ', array_filter( $venue ) );
		$tokens['{{venue_map_embed}}'] = esc_url( 'https://www.google.com/maps?q=' . rawurlencode( $map_query ) . '&hl=en&output=embed' );
		$tokens['{{venue_directions_url}}'] = esc_url( 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $map_query ) );
		$maps_url = $this->resolve_control_url( $settings['section_8_maps_url'] ?? array() );
		if ( ! $maps_url ) {
			$maps_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $map_query );
		}
		$tokens['{{venue_rating}}'] = $this->render_venue_rating( $settings, $maps_url );
		$tokens['{{venue_schema}}'] = $this->venue_schema( $venue, $maps_url );
		return $tokens;
	}

	private function render_amenities( array $amenities ) {
		$cards = '';
		foreach ( $amenities as $amenity ) {
			$title = trim( $amenity['title'] ?? '' );
			$description = trim( $amenity['description'] ?? '' );
			if ( '' === $title || '' === $description ) {
				continue;
			}
			$cards .= '<article><span class="bp-pv-amenity-icon" aria-hidden="true">✓</span><h3>' . esc_html( $title ) . '</h3><p>' . esc_html( $description ) . '</p></article>';
		}
		return $cards ? '<div class="bp-pv-amenities">' . $cards . '</div>' : '';
	}

	private function render_venue_rating( array $settings, $maps_url ) {
		$rating = (float) ( $settings['section_8_rating'] ?? 0 );
		if ( $rating < 1 || $rating > 5 ) {
			return '';
		}
		$stars = 5.0 === $rating ? '★★★★★' : '★';
		return sprintf(
			'<a class="bp-pv-venue-rating" href="%s" target="_blank" rel="noopener noreferrer"><span class="bp-pv-venue-stars" aria-hidden="true">%s</span><strong>%s / 5</strong><span class="bp-pv-rating-source">%s</span></a>',
			esc_url( $maps_url ),
			esc_html( $stars ),
			esc_html( number_format( $rating, 1, '.', '' ) ),
			esc_html( $settings['section_8_rating_note'] ?? 'Google Maps venue rating (snapshot)' )
		);
	}

	private function venue_schema( array $venue, $maps_url ) {
		$page_id = boopickleball_current_page_id();
		if ( ! $page_id || 'private' !== get_post_meta( $page_id, '_boopickleball_page_key', true ) || 'publish' !== get_post_status( $page_id ) || is_preview() || post_password_required( $page_id ) ) {
			return '';
		}
		$data = array( '@context' => 'https://schema.org' ) + bp_seo_service_schema( $page_id, bp_seo_page_label( $page_id ), get_post_meta( $page_id, '_boopickleball_seo_description', true ) );
		if ( ! in_array( '', $venue, true ) ) {
			$data['availableChannel'] = array(
				'@type'           => 'ServiceChannel',
				'serviceLocation' => array(
					'@type'   => 'SportsActivityLocation',
					'name'    => $venue['name'],
					'hasMap'  => $maps_url,
					'address' => array(
						'@type'           => 'PostalAddress',
						'streetAddress'   => $venue['street'],
						'addressLocality' => $venue['city'],
						'addressCountry'  => $venue['country'],
					),
				),
			);
		}
		return '<script type="application/ld+json">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . '</script>';
	}
}
