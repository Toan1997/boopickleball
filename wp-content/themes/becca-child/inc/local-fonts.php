<?php
/**
 * Serve the existing Boopickleball typography from the child theme.
 */

function bp_local_font_stylesheet() {
	return '/assets/fonts/fonts.css';
}

function bp_can_use_local_fonts() {
	return boopickleball_current_page_id() && ! is_admin() && ! is_preview() && ! is_customize_preview()
		&& ! isset( $_GET['elementor-preview'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		&& is_file( get_stylesheet_directory() . bp_local_font_stylesheet() );
}

/**
 * Recognize the existing Google Fonts requests. Leave newly selected families
 * or styles supplied by other widgets to their original provider.
 */
function bp_is_bundled_font_request( $handle, $src ) {
	if ( ! is_string( $src ) || 'fonts.googleapis.com' !== wp_parse_url( $src, PHP_URL_HOST ) ) {
		return false;
	}
	$query = (string) wp_parse_url( html_entity_decode( $src, ENT_QUOTES ), PHP_URL_QUERY );
	if ( 'boopickleball-template-fonts' === $handle ) {
		return 'family=Instrument+Serif:ital@0;1&family=Overpass:ital,wght@0,400;0,600;0,700;0,800;1,400;1,700&display=swap' === $query;
	}
	parse_str( $query, $params );
	$family = $params['family'] ?? '';
	if ( 'becca-google-fonts' === $handle ) {
		return 'Inter:300,400,500,600,700' === $family;
	}
	if ( ! preg_match( '/^google-fonts-\d+$/', $handle ) || ! is_string( $family ) || '' === $family ) {
		return false;
	}
	foreach ( explode( '|', $family ) as $request ) {
		$name = explode( ':', $request, 2 )[0];
		if ( ! in_array( $name, array( 'Roboto', 'Roboto Slab' ), true ) ) {
			return false;
		}
	}
	return true;
}

function bp_replace_google_font_styles() {
	if ( ! bp_can_use_local_fonts() ) {
		return;
	}
	$path = bp_local_font_stylesheet();
	wp_enqueue_style( 'bp-local-fonts', get_stylesheet_directory_uri() . $path, array(), (string) filemtime( get_stylesheet_directory() . $path ) );

	$styles = wp_styles();
	foreach ( $styles->queue as $handle ) {
		$style = $styles->registered[ $handle ] ?? null;
		if ( ! $style || ! bp_is_bundled_font_request( $handle, $style->src ) ) {
			continue;
		}
		// Keep the original handle as an alias so any dependencies still resolve.
		$style->src = false;
		$style->deps = array_unique( array_merge( $style->deps, array( 'bp-local-fonts' ) ) );
	}
}

add_action( 'wp_enqueue_scripts', 'bp_replace_google_font_styles', 110 );
// Elementor enqueues its kit fonts during wp_head, after wp_enqueue_scripts.
add_action( 'wp_print_styles', 'bp_replace_google_font_styles', 110 );

function bp_has_remote_google_fonts() {
	$styles = wp_styles();
	foreach ( $styles->queue as $handle ) {
		$src = $styles->registered[ $handle ]->src ?? false;
		if ( is_string( $src ) && 'fonts.googleapis.com' === wp_parse_url( $src, PHP_URL_HOST ) ) {
			return true;
		}
	}
	return false;
}

add_filter(
	'wp_resource_hints',
	static function ( $urls, $relation_type ) {
		if ( ! bp_can_use_local_fonts() || bp_has_remote_google_fonts() || ! in_array( $relation_type, array( 'dns-prefetch', 'preconnect' ), true ) ) {
			return $urls;
		}
		return array_values( array_filter( $urls, static function ( $url ) {
			$href = is_array( $url ) ? ( $url['href'] ?? '' ) : $url;
			return ! in_array( wp_parse_url( '//' . ltrim( preg_replace( '~^https?://~', '', $href ), '/' ), PHP_URL_HOST ), array( 'fonts.googleapis.com', 'fonts.gstatic.com' ), true );
		} ) );
	},
	10,
	2
);

add_action(
	'wp_head',
	static function () {
		if ( ! bp_can_use_local_fonts() || ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance->frontend ) ) {
			return;
		}
		$callback = array( \Elementor\Plugin::$instance->frontend, 'print_google_fonts_preconnect_tag' );
		if ( remove_action( 'wp_head', $callback, 8 ) ) {
			// Check after Elementor has enqueued fonts and WordPress has printed styles.
			add_action( 'wp_head', static function () use ( $callback ) {
				if ( bp_has_remote_google_fonts() ) {
					call_user_func( $callback );
				}
			}, 9 );
		}
	},
	6
);
