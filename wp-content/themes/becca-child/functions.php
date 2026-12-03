<?php

require_once get_stylesheet_directory() . '/inc/activities-gallery.php';
require_once get_stylesheet_directory() . '/inc/footer-policies.php';

add_action(
	'elementor/controls/register',
	static function ( $controls_manager ) {
		require_once get_stylesheet_directory() . '/inc/training-groups-control.php';
		$controls_manager->register( new Boopickleball_Training_Groups_Control() );
	}
);

add_action(
	'elementor/editor/after_enqueue_scripts',
	static function () {
		$script = '/boopickleball-training-editor.js';
		wp_enqueue_script( 'boopickleball-training-editor', get_stylesheet_directory_uri() . $script, array( 'elementor-editor' ), (string) filemtime( get_stylesheet_directory() . $script ), true );
	}
);

add_action(
	'elementor/widgets/register',
	static function ( $widgets_manager ) {
		require_once get_stylesheet_directory() . '/inc/faq-widget.php';
		$widgets_manager->register( new Boopickleball_FAQ_Widget() );
		require_once get_stylesheet_directory() . '/inc/sponsor-widget.php';
		$widgets_manager->register( new Boopickleball_Sponsor_Widget() );
		require_once get_stylesheet_directory() . '/inc/training-gallery-widget.php';
		$widgets_manager->register( new Boopickleball_Training_Gallery_Widget() );
		require_once get_stylesheet_directory() . '/inc/section-title-widget.php';
		$widgets_manager->register( new Boopickleball_Section_Title_Widget() );
		require_once get_stylesheet_directory() . '/inc/editable-content-widget.php';
		require_once get_stylesheet_directory() . '/inc/training-videos-widget.php';
		Boopickleball_Editable_Content_Widget::register_layouts( $widgets_manager );
	}
);

if ( ! function_exists( 'becca_child_theme_enqueue_scripts' ) ) {
	/**
	 * Function that enqueue theme's child style
	 */
	function becca_child_theme_enqueue_scripts() {
		$main_style = 'becca-main';

		$style_version = (string) filemtime( get_stylesheet_directory() . '/style.css' );

		wp_enqueue_style( 'becca-child-style', get_stylesheet_directory_uri() . '/style.css', array( $main_style ), $style_version );
	}

	add_action( 'wp_enqueue_scripts', 'becca_child_theme_enqueue_scripts' );
}

function boopickleball_current_page_id() {
	$page_id = is_page() ? get_queried_object_id() : 0;

	return $page_id && get_post_meta( $page_id, '_boopickleball_page_key', true ) ? $page_id : 0;
}

add_filter(
	'body_class',
	static function ( $classes ) {
		if ( boopickleball_current_page_id() ) {
			$classes[] = 'boopickleball-page';
		}

		return $classes;
	}
);

add_filter(
	'language_attributes',
	static function ( $attributes ) {
		if ( boopickleball_current_page_id() ) {
			$attributes = preg_replace( '/\blang="[^"]*"/', 'lang="en"', $attributes );
		}

		return $attributes;
	}
);

add_filter(
	'pre_get_document_title',
	static function ( $title ) {
		$page_id = boopickleball_current_page_id();

		return $page_id ? ( get_post_meta( $page_id, '_boopickleball_seo_title', true ) ?: $title ) : $title;
	}
);

add_action(
	'wp_head',
	static function () {
		$page_id = boopickleball_current_page_id();
		if ( ! $page_id ) {
			return;
		}

		$title       = wp_get_document_title();
		$description = get_post_meta( $page_id, '_boopickleball_seo_description', true );
		$image_id    = get_post_thumbnail_id( $page_id );
		$image       = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : false;

		if ( $description ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
		}
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:site_name" content="Boopickleball">' . "\n";

		if ( $image ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
			printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) );
			echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		}

		if ( 'publish' === get_post_status( $page_id ) && ! is_preview() ) {
			printf( '<meta property="og:url" content="%s">' . "\n", esc_url( get_permalink( $page_id ) ) );

			if ( is_front_page() ) {
				$data = array(
					'@context' => 'https://schema.org',
					'@type'    => 'WebSite',
					'name'     => 'Boopickleball',
					'url'      => home_url( '/' ),
				);

				echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
			}
		}
	},
	5
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$scripts = array(
			'boopickleball-photo-viewer' => '/boopickleball-photo-viewer.js',
			'boopickleball-reviews'      => '/boopickleball-reviews.js',
		);
		foreach ( $scripts as $handle => $path ) {
			wp_register_script( $handle, get_stylesheet_directory_uri() . $path, array(), (string) filemtime( get_stylesheet_directory() . $path ), true );
		}
	},
	5
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$page_id = boopickleball_current_page_id();
		if ( ! $page_id ) {
			return;
		}

		$key = get_post_meta( $page_id, '_boopickleball_page_key', true );
		if ( in_array( $key, array( 'camp', 'guides', 'guide-drills', 'guide-courts', 'private' ), true ) ) {
			wp_enqueue_style(
				'boopickleball-template-fonts',
				'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Overpass:ital,wght@0,400;0,600;0,700;0,800;1,400;1,700&display=swap',
				array(),
				null
			);
		}

		$video_script = '/boopickleball-video.js';
		wp_enqueue_script( 'boopickleball-video', get_stylesheet_directory_uri() . $video_script, array(), (string) filemtime( get_stylesheet_directory() . $video_script ), true );

		wp_enqueue_script( 'boopickleball-photo-viewer' );

		if ( 'home' === $key ) {
			wp_enqueue_script( 'boopickleball-reviews' );
			$about_script = '/boopickleball-about.js';
			wp_enqueue_script( 'boopickleball-about', get_stylesheet_directory_uri() . $about_script, array(), (string) filemtime( get_stylesheet_directory() . $about_script ), true );
			$activities_script = '/boopickleball-activities.js';
			wp_enqueue_script( 'boopickleball-activities', get_stylesheet_directory_uri() . $activities_script, array( 'boopickleball-about' ), (string) filemtime( get_stylesheet_directory() . $activities_script ), true );
		} elseif ( 'guides' === $key ) {
			$guides_script = '/boopickleball-guides.js';
			wp_enqueue_script( 'boopickleball-guides', get_stylesheet_directory_uri() . $guides_script, array(), (string) filemtime( get_stylesheet_directory() . $guides_script ), true );
		} elseif ( 'camp' === $key ) {
			$camp_script = '/boopickleball-camp.js';
			wp_enqueue_script( 'boopickleball-camp', get_stylesheet_directory_uri() . $camp_script, array(), (string) filemtime( get_stylesheet_directory() . $camp_script ), true );
		}
	}
);

add_filter(
	'wp_robots',
	static function ( $robots ) {
		$page_id = boopickleball_current_page_id();
		if ( $page_id && ( is_preview() || 'publish' !== get_post_status( $page_id ) ) ) {
			$robots['noindex'] = true;
		}

		return $robots;
	}
);

add_shortcode(
	'boopickleball_link',
	static function ( $attributes, $label = '' ) {
		static $pages = array();
		$attributes   = shortcode_atts(
			array( 'page' => '', 'anchor' => '', 'class' => '', 'fallback' => '', 'allow_html' => '' ),
			$attributes,
			'boopickleball_link'
		);
		$key = sanitize_key( $attributes['page'] );

		if ( ! array_key_exists( $key, $pages ) ) {
			$found = get_posts(
				array(
					'post_type'      => 'page',
					'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
					'meta_key'       => '_boopickleball_page_key',
					'meta_value'     => $key,
					'fields'         => 'ids',
					'posts_per_page' => 1,
					'no_found_rows'  => true,
				)
			);
			$pages[ $key ] = (int) ( $found[0] ?? 0 );
		}

		$page_id = $pages[ $key ];
		$url     = '';
		if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
			$url = get_permalink( $page_id );
		} elseif ( $page_id && current_user_can( 'edit_post', $page_id ) ) {
			$url = get_preview_post_link( $page_id );
		}

		$anchor = sanitize_title( $attributes['anchor'] );
		if ( $url && $anchor ) {
			$url .= '#' . $anchor;
		}
		if ( ! $url && $attributes['fallback'] ) {
			$url = '#' . sanitize_title( $attributes['fallback'] );
		}

		$content = '1' === $attributes['allow_html'] ? wp_kses_post( $label ) : esc_html( $label );
		if ( ! $url ) {
			return $content;
		}

		$classes = implode( ' ', array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( $attributes['class'] ) ) ) );

		return sprintf( '<a href="%s" class="%s">%s</a>', esc_url( $url ), esc_attr( $classes ), $content );
	}
);

add_shortcode(
	'boopickleball_share_bar',
	static function () {
		$page_id = get_queried_object_id();
		$url     = $page_id ? get_permalink( $page_id ) : home_url( '/' );
		$title   = $page_id ? get_the_title( $page_id ) : get_bloginfo( 'name' );

		$enc_url   = rawurlencode( $url );
		$enc_title = rawurlencode( $title );

		$networks = array(
			array(
				'label' => 'Facebook',
				'href'  => 'https://www.facebook.com/sharer/sharer.php?u=' . $enc_url,
				'icon'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>',
			),
			array(
				'label' => 'Telegram',
				'href'  => 'https://t.me/share/url?url=' . $enc_url . '&text=' . $enc_title,
				'icon'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 3.6a1.1 1.1 0 0 0-1.15-.16L2.7 10.6a1.1 1.1 0 0 0 .06 2.06l4.64 1.56 1.77 5.56a1.1 1.1 0 0 0 1.88.4l2.58-2.66 4.74 3.47a1.1 1.1 0 0 0 1.72-.66l3-15.4a1.1 1.1 0 0 0-.19-.93zM9.4 13.8l8.4-5.4-6.6 6.7-.35 3.1-1.45-4.4z"/></svg>',
			),
			array(
				'label' => 'WhatsApp',
				'href'  => 'https://api.whatsapp.com/send?text=' . $enc_title . '%20' . $enc_url,
				'icon'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.94 9.94 0 0 0-8.6 14.92L2 22l5.25-1.38A9.95 9.95 0 1 0 12.04 2zm5.8 14.12c-.24.68-1.4 1.3-1.95 1.38-.52.08-1.18.12-1.9-.12-.44-.14-1-.33-1.72-.64-3.02-1.3-5-4.35-5.15-4.55-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.52.28-.3.6-.38.8-.38h.58c.18 0 .44-.07.68.52.25.6.84 2.06.92 2.21.08.15.13.33.02.53-.1.2-.15.33-.3.51-.15.18-.32.4-.46.54-.15.15-.3.32-.13.62.18.3.78 1.29 1.68 2.09 1.16 1.03 2.13 1.35 2.44 1.5.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.84 2.07.99.3.15.5.22.58.35.08.12.08.72-.16 1.4z"/></svg>',
			),
			array(
				'label' => 'Threads',
				'href'  => 'https://www.threads.net/intent/post?text=' . $enc_title . '%20' . $enc_url,
				'icon'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.18 2C6.64 2 3 5.83 3 11.72 3 17.85 6.86 22 12.22 22c3.2 0 5.69-1.08 7.36-3.03l-1.56-1.34c-1.3 1.46-3.22 2.24-5.72 2.24-4.18 0-7.14-3.23-7.14-8.15 0-4.72 2.86-7.6 6.99-7.6 3.74 0 6.23 2.34 6.23 5.95 0 2.75-1.42 4.46-3.28 4.46-1.02 0-1.64-.63-1.55-1.76.08-1 .23-2.46.37-3.83l-1.92-.22c-.1.97-.2 1.98-.28 2.8-.61-1.38-1.77-2.22-3.27-2.22-2.22 0-3.86 1.72-3.86 4.08 0 2.23 1.48 3.75 3.55 3.75 1.37 0 2.47-.56 3.16-1.58.42.98 1.37 1.58 2.66 1.58 2.9 0 5.15-2.55 5.15-6.51C20.43 5.28 17.07 2 12.18 2zm-1.41 11.86c-1.01 0-1.74-.75-1.74-1.83 0-1.24.83-2.16 1.97-2.16 1.07 0 1.84.82 1.84 1.95 0 1.18-.88 2.04-2.07 2.04z"/></svg>',
			),
			array(
				'label' => 'X',
				'href'  => 'https://twitter.com/intent/tweet?text=' . $enc_title . '&url=' . $enc_url,
				'icon'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2H21.5l-7.11 8.13L22.75 22h-6.54l-5.12-6.69L5.23 22H1.97l7.6-8.69L1.5 2h6.7l4.63 6.11L18.24 2zm-1.15 18h1.8L7.22 3.9H5.29L17.094 20z"/></svg>',
			),
			array(
				'label' => 'Reddit',
				'href'  => 'https://www.reddit.com/submit?url=' . $enc_url . '&title=' . $enc_title,
				'icon'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm5.8 11.2a1.7 1.7 0 0 1-1 1.5c0 .1.1.3.1.4 0 2.3-2.6 4.1-5.9 4.1s-5.9-1.8-5.9-4.1c0-.1 0-.3.1-.4a1.7 1.7 0 0 1 1.6-2.9c.9-.6 2.1-1 3.5-1.1l.7-3.4a.5.5 0 0 1 .6-.4l2.4.5a1.2 1.2 0 1 1-.2 1l-1.9-.4-.5 2.4c1.3.1 2.5.5 3.4 1.1a1.7 1.7 0 0 1 2.1 1.7z"/></svg>',
			),
		);

		$buttons = '';
		foreach ( $networks as $network ) {
			$buttons .= sprintf(
				'<a class="bp-share-btn" href="%s" target="_blank" rel="noopener noreferrer">%s<span>%s</span></a>',
				esc_url( $network['href'] ),
				$network['icon'],
				esc_html( $network['label'] )
			);
		}

		return '<div class="bp-share-box"><h4>Share this article:</h4><div class="bp-share-links">' . $buttons . '</div></div>';
	}
);

add_action(
	'wp_footer',
	static function () {
		$page_id = boopickleball_current_page_id();
		if ( ! $page_id ) {
			return;
		}

		printf(
			'<div class="bp-float-facebook"><span class="bp-float-facebook-label">Connect with Coach Bo</span><a class="bp-float-whatsapp-icon" href="%2$s" target="_blank" rel="noopener noreferrer" aria-label="Connect with Coach Bo on WhatsApp" title="WhatsApp"><svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M20.52 3.48A11.78 11.78 0 0 0 12.13 0C5.6 0 .28 5.3.28 11.83c0 2.08.55 4.1 1.59 5.88L0 24l6.46-1.69a11.82 11.82 0 0 0 5.66 1.44h.01c6.53 0 11.85-5.3 11.85-11.83 0-3.16-1.23-6.13-3.46-8.44ZM12.13 21.75c-1.77 0-3.51-.48-5.02-1.38l-.36-.22-3.83 1 1.02-3.73-.24-.38a9.82 9.82 0 0 1-1.51-5.21c0-5.43 4.43-9.85 9.88-9.85a9.8 9.8 0 0 1 6.99 2.9 9.77 9.77 0 0 1 2.89 6.96c0 5.43-4.43 9.85-9.88 9.85Zm5.42-7.38c-.3-.15-1.77-.87-2.05-.97-.28-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.78-1.67-2.08-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.8.37-.27.3-1.05 1.03-1.05 2.5 0 1.48 1.07 2.9 1.22 3.1.15.2 2.1 3.22 5.1 4.52.72.32 1.28.5 1.72.65.72.22 1.37.2 1.89.12.57-.08 1.75-.72 2-1.42.25-.7.25-1.3.17-1.42-.08-.12-.28-.2-.58-.35Z"/></svg></a><a class="bp-float-facebook-icon" id="bp-float-facebook-link" href="%1$s" target="_blank" rel="noopener noreferrer" aria-label="Connect with Coach Bo on Facebook" title="Facebook"><svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M13.6 21v-8.2h2.8l.4-3.2h-3.2V7.5c0-.9.3-1.6 1.6-1.6H17V3.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.5v3.2h2.8V21h3.3Z"/></svg></a><button class="bp-float-toggle" type="button" aria-label="Show Facebook link" aria-controls="bp-float-facebook-link" aria-expanded="false"><svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M13.6 21v-8.2h2.8l.4-3.2h-3.2V7.5c0-.9.3-1.6 1.6-1.6H17V3.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.5v3.2h2.8V21h3.3Z"/></svg></button></div>',
			esc_url( 'https://www.facebook.com/bo.ho.31542/' ),
			esc_url( 'https://wa.me/84932553955' )
		);
		$uploads          = wp_upload_dir();
		$player_dupr_image = trailingslashit( $uploads['baseurl'] ) . 'boopickleball/coach-phuc-doubles-dupr-profile.webp';
		$guide_page_urls   = array(
			'97' => get_permalink( 97 ),
			'98' => get_permalink( 98 ),
			'99' => get_permalink( 99 ),
		);
		?>
		<script>
			(() => {
				const guidePageUrls = <?php echo wp_json_encode( array_map( 'esc_url', $guide_page_urls ) ); ?>;
				document.querySelectorAll('a[href*="page_id="]').forEach((link) => {
					const url = new URL(link.href, window.location.href);
					const publishedUrl = guidePageUrls[url.searchParams.get('page_id')];
					if (publishedUrl) link.href = `${publishedUrl}${url.hash}`;
				});

				const playerImage = document.querySelector('#bp-about-panel-player img');
				if (playerImage && !playerImage.closest('.elementor-widget-boopickleball-content-about-coach')) {
					playerImage.src = <?php echo wp_json_encode( esc_url( $player_dupr_image ) ); ?>;
					playerImage.alt = 'Coach Bo’s DUPR doubles profile showing a 5.106 rating';
				}

				const navLinks = document.querySelectorAll('.bp-nav-links a, .bp-mobile-nav a');
				navLinks.forEach((link) => {
					const label = link.textContent.trim();
					if (label === 'Match Play') {
						link.remove();
					} else if (label === 'Testimonials') {
						link.textContent = 'Meet Coach Bo';
						link.href = '#about';
					} else if (label === 'Google Reviews') {
						link.textContent = 'Reviews';
					}
				});

				const homeUrl = <?php echo wp_json_encode( esc_url( home_url( '/' ) ) ); ?>;
			['.bp-nav-links', '.bp-mobile-nav'].forEach((selector) => {
				document.querySelectorAll(selector).forEach((nav) => {
					if (nav.querySelector('a[href*="#activities"]')) return;
					const programsLink = Array.from(nav.querySelectorAll('a')).find((link) => link.textContent.trim() === 'Programs & Pricing');
					const activityLink = programsLink ? programsLink.cloneNode(true) : document.createElement('a');
					activityLink.href = `${homeUrl}#activities`;
					activityLink.textContent = 'Activities';
					activityLink.removeAttribute('aria-current');
					if (programsLink) programsLink.insertAdjacentElement('afterend', activityLink);
					else nav.append(activityLink);
				});
			});

				const facebookWidget = document.querySelector('.bp-float-facebook');
				if (facebookWidget) {
					const socialToggle = facebookWidget.querySelector('.bp-float-toggle');
					const setSocialOpen = (open) => {
						facebookWidget.classList.toggle('is-open', open);
						socialToggle?.setAttribute('aria-expanded', String(open));
					};
					socialToggle?.addEventListener('click', () => {
						setSocialOpen(!facebookWidget.classList.contains('is-open'));
					});
					document.addEventListener('pointerdown', (event) => {
						if (!facebookWidget.contains(event.target)) {
						setSocialOpen(false);
						if (facebookWidget.contains(document.activeElement)) document.activeElement.blur();
						}
					});
					facebookWidget.addEventListener('keydown', (event) => {
						if (event.key === 'Escape') {
							setSocialOpen(false);
							document.activeElement.blur();
						}
					});
					let idleTimer;
					window.addEventListener('scroll', () => {
						facebookWidget.classList.add('is-scrolling');
						window.clearTimeout(idleTimer);
						idleTimer = window.setTimeout(() => facebookWidget.classList.remove('is-scrolling'), 1400);
					}, { passive: true });
				}

				const whatsappLink = Array.from(document.querySelectorAll('.bp-connect-button')).find((link) => link.textContent.trim() === 'WhatsApp Me');
				if (whatsappLink && !whatsappLink.closest('.elementor-widget-boopickleball-content-connect')) {
					whatsappLink.href = 'https://wa.me/84932553955';
					whatsappLink.target = '_blank';
					whatsappLink.rel = 'noopener noreferrer';
				}
			})();
		</script>
		<?php
	},
	50
);
