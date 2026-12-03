<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	static function () {
		register_nav_menu( 'bp-footer-policies', 'Footer Policies' );
	}
);

add_filter(
	'wp_nav_menu_objects',
	static function ( $items, $args ) {
		if ( 'bp-footer-policies' !== $args->theme_location ) {
			return $items;
		}

		foreach ( $items as $index => $item ) {
			if ( 'post_type' !== $item->type ) {
				continue;
			}

			$page   = get_post( $item->object_id );
			$status = $page ? get_post_status( $page ) : false;
			if ( 'publish' === $status ) {
				continue;
			}

			if ( in_array( $status, array( 'draft', 'pending' ), true ) && current_user_can( 'edit_post', $page->ID ) ) {
				$item->url = get_preview_post_link( $page );
				continue;
			}

			unset( $items[ $index ] );
		}

		return $items;
	},
	10,
	2
);

add_action(
	'wp_footer',
	static function () {
		if ( ! boopickleball_current_page_id() || ! has_nav_menu( 'bp-footer-policies' ) ) {
			return;
		}

		wp_nav_menu(
			array(
				'theme_location'       => 'bp-footer-policies',
				'container'            => 'nav',
				'container_class'      => 'bp-policy-footer',
				'container_aria_label' => 'Website policies',
				'menu_class'           => 'bp-policy-footer-links',
				'fallback_cb'          => false,
				'depth'                => 1,
			)
		);
	},
	5
);
