<?php
/**
 * Keep legacy demo assets off self-contained Boopickleball pages.
 * Unknown widgets/shortcodes deliberately retain the normal plugin assets.
 */

function bp_can_trim_frontend_assets() {
	static $eligible = null;
	if ( null !== $eligible ) {
		return $eligible;
	}
	$eligible = false;
	$page_id  = boopickleball_current_page_id();
	if ( ! $page_id || is_admin() || is_preview() || is_customize_preview() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}
	$template = get_page_template_slug( $page_id );
	if ( ! in_array( $template, array( 'elementor_canvas', 'page-boopickleball-policy.php' ), true ) ) {
		return false;
	}
	$data = get_post_meta( $page_id, '_elementor_data', true );
	if ( $data ) {
		$elements = is_array( $data ) ? $data : json_decode( $data, true );
		if ( ! is_array( $elements ) || ! bp_has_self_contained_elements( $elements ) ) {
			return false;
		}
	}
	$content = get_post_field( 'post_content', $page_id ) . ' ' . wp_json_encode( $data );
	// Embeds and plugin markup inside HTML widgets can need their own libraries.
	if ( preg_match( '/(?:qodef-|qi-block|qi_addons|rev_slider|revslider|woocommerce|wpcf7|instagram-feed|sbi-feed|ctf-feed|fb-page|fb-login|(?:fas|far|fab|fa) fa-)/i', $content ) ) {
		return false;
	}
	preg_match_all( '/' . get_shortcode_regex() . '/s', $content, $shortcodes );
	foreach ( $shortcodes[2] as $tag ) {
		if ( ! in_array( $tag, array( 'boopickleball_link', 'boopickleball_share_bar', 'boopickleball_contact', 'bp_catalog_button', 'bp_guides_library', 'bp_training_gallery', 'bp_activities_section', 'bp_player_feedback_gallery', 'bp_breadcrumb', 'bp_article_meta', 'bp_related_content', 'bp_guide_prices' ), true ) ) {
			return false;
		}
	}
	$eligible = true;
	return true;
}

function bp_has_self_contained_elements( $elements ) {
	foreach ( $elements as $element ) {
		$type = $element['widgetType'] ?? '';
		if ( $type && ! str_starts_with( $type, 'boopickleball-' ) && ! in_array( $type, array( 'heading', 'text-editor', 'image', 'html', 'shortcode', 'spacer', 'divider', 'button' ), true ) ) {
			return false;
		}
		if ( ! empty( $element['elements'] ) && ! bp_has_self_contained_elements( $element['elements'] ) ) {
			return false;
		}
	}
	return true;
}

function bp_trim_frontend_assets() {
	if ( ! bp_can_trim_frontend_assets() ) {
		return;
	}
	foreach ( array(
		'animate', 'sbi_styles', 'ctf_styles', 'contact-form-7',
		'elegant-icons', 'font-awesome', 'qi-blocks-grid', 'qi-blocks-main',
		'qi-addons-for-elementor-grid-style', 'qi-addons-for-elementor-helper-parts-style', 'qi-addons-for-elementor-style',
		'becca-core-style', 'becca-core-elementor', 'becca-membership-style', 'rs-plugin-settings', 'swiper',
	) as $handle ) {
		wp_dequeue_style( $handle );
	}
	// The parent reset/typography is still needed, but its Swiper dependency is not.
	$styles = wp_styles();
	if ( isset( $styles->registered['becca-main'] ) ) {
		$styles->registered['becca-main']->deps = array_diff( $styles->registered['becca-main']->deps, array( 'swiper' ) );
	}
	// The parent uses time() here, which otherwise defeats browser caching.
	$custom_css = get_template_directory() . '/assets/css/custom-style.css';
	if ( isset( $styles->registered['custom-style'] ) && is_file( $custom_css ) ) {
		$styles->registered['custom-style']->ver = (string) filemtime( $custom_css );
	}
	foreach ( array(
		'swv', 'contact-form-7', 'qi-blocks-main', 'qi-addons-for-elementor-script', 'qi-addons-for-elementor-elementor',
		'tp-tools', 'revmin', 'typed', 'parallax-scroll', 'gsap', 'ScrollTrigger',
		'becca-main-js', 'becca-core-script', 'becca-core-elementor', 'becca-membership-script',
		'jquery-appear', 'swiper', 'hoverIntent', 'modernizr', 'jquery-ui-tabs',
		'wc-jquery-blockui', 'wc-add-to-cart', 'wc-js-cookie', 'woocommerce', 'wc-select2', 'select2',
		'wc-cart-fragments', 'sourcebuster-js', 'wc-order-attribution',
	) as $handle ) {
		wp_dequeue_script( $handle );
	}
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
}

// Run again before printing: some plugins enqueue assets while rendering content.
add_action( 'wp_enqueue_scripts', 'bp_trim_frontend_assets', 100 );
add_action( 'wp_print_styles', 'bp_trim_frontend_assets', 100 );
add_action( 'wp_print_footer_scripts', 'bp_trim_frontend_assets', 0 );

// These settings can affect several published pages without saving a page itself.
function bp_purge_shared_content_cache() {
	do_action( 'litespeed_purge_all', 'Boopickleball shared content updated' );
}

foreach ( array( 'bp_program_catalog', 'bp_contact_settings', 'bp_activities_gallery_ids', 'bp_player_feedback_gallery_ids', 'bp_training_gallery_ids' ) as $bp_content_option ) {
	add_action( 'add_option_' . $bp_content_option, 'bp_purge_shared_content_cache', 10, 0 );
	add_action( 'update_option_' . $bp_content_option, 'bp_purge_shared_content_cache', 10, 0 );
	add_action( 'delete_option_' . $bp_content_option, 'bp_purge_shared_content_cache', 10, 0 );
}
add_action( 'wp_update_nav_menu', 'bp_purge_shared_content_cache', 10, 0 );

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! boopickleball_current_page_id() || is_preview() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		foreach ( array( 'boopickleball-video', 'boopickleball-photo-viewer', 'boopickleball-reviews', 'boopickleball-about', 'boopickleball-activities', 'boopickleball-guides', 'boopickleball-camp' ) as $handle ) {
			wp_script_add_data( $handle, 'strategy', 'defer' );
		}
	},
	90
);
