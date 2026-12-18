<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Utility pages are usable on the site but do not belong in search results.
 * The shop becomes indexable automatically when products are published.
 */
function bp_seo_excluded_page_ids() {
	$pages = array( 'cart', 'checkout', 'myaccount' );
	$has_woocommerce = function_exists( 'wc_get_page_id' );
	$products = $has_woocommerce && post_type_exists( 'product' ) ? wp_count_posts( 'product' ) : null;
	if ( ! $products || ! (int) $products->publish ) {
		$pages[] = 'shop';
	}

	$ids = array();
	foreach ( $pages as $page ) {
		// WooCommerce retains these page IDs when it is deactivated.
		$id = (int) ( $has_woocommerce ? wc_get_page_id( $page ) : get_option( 'woocommerce_' . $page . '_page_id', 0 ) );
		if ( $id > 0 ) {
			$ids[] = $id;
		}
	}

	return array_values( array_unique( $ids ) );
}

add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( $args, $post_type ) {
		$args['has_password'] = false;

		if ( 'page' === $post_type ) {
			$args['post__not_in'] = array_values(
				array_unique( array_merge( (array) ( $args['post__not_in'] ?? array() ), bp_seo_excluded_page_ids() ) )
			);
		}

		return $args;
	},
	10,
	2
);

// This coaching site uses Pages and Guides rather than author archive pages.
add_filter(
	'wp_sitemaps_add_provider',
	static function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

add_filter(
	'wp_robots',
	static function ( $robots ) {
		$excluded = bp_seo_excluded_page_ids();
		$utility_page = $excluded && is_page( $excluded );
		$empty_shop = function_exists( 'wc_get_page_id' ) && function_exists( 'is_shop' ) && is_shop()
			&& in_array( (int) wc_get_page_id( 'shop' ), $excluded, true );

		if ( is_author() || $utility_page || $empty_shop || ( is_singular() && post_password_required() ) ) {
			unset( $robots['index'] );
			return wp_robots_no_robots( $robots );
		}

		return $robots;
	}
);
