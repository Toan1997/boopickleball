<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BP_PROGRAM_CATALOG_OPTION = 'bp_program_catalog';

function bp_program_catalog() {
	return (array) get_option( BP_PROGRAM_CATALOG_OPTION, array() );
}

function bp_program_types() {
	return array(
		'private' => 'Private Coaching',
		'intro'   => 'Introduction to Pickleball',
		'camp'    => '3-Day Pickleball Camp',
	);
}

function bp_program_price_vnd( $price ) {
	return '' === (string) $price ? '' : number_format( (int) $price, 0, '.', ',' ) . ' VND';
}

function bp_program_sorted( array $items ) {
	uasort( $items, static fn( $a, $b ) => $a['order'] <=> $b['order'] );
	return $items;
}

function bp_program_private_rate( array $packages ) {
	$prices = array();
	foreach ( $packages as $package ) {
		if ( ! empty( $package['visible'] ) && '' !== (string) $package['price'] ) {
			$prices[] = (int) $package['price'];
		}
	}
	return $prices ? min( $prices ) : '';
}

function bp_program_action_url( $url ) {
	$url = trim( (string) $url );
	if ( str_starts_with( $url, '#' ) || ( str_starts_with( $url, '/' ) && ! str_starts_with( $url, '//' ) ) ) {
		return sanitize_url( $url );
	}
	$parts = wp_parse_url( $url );
	if ( ! is_array( $parts ) || empty( $parts['host'] ) || ! in_array( $parts['scheme'] ?? '', array( 'http', 'https' ), true ) ) {
		return '';
	}
	$home = wp_parse_url( home_url() );
	if ( $parts['host'] === $home['host'] && ( $parts['port'] ?? null ) === ( $home['port'] ?? null ) ) {
		$relative = ( $parts['path'] ?? '/' ) . ( isset( $parts['query'] ) ? '?' . $parts['query'] : '' ) . ( isset( $parts['fragment'] ) ? '#' . $parts['fragment'] : '' );
		return str_starts_with( $relative, '//' ) ? '' : sanitize_url( $relative );
	}
	return sanitize_url( $url, array( 'http', 'https' ) );
}

function bp_program_element_settings( array $elements, $id ) {
	foreach ( $elements as $element ) {
		if ( $id === $element['id'] ) {
			return $element['settings'] ?? array();
		}
		$found = bp_program_element_settings( $element['elements'] ?? array(), $id );
		if ( $found ) {
			return $found;
		}
	}
	return array();
}

require_once __DIR__ . '/program-catalog-seed.php';
require_once __DIR__ . '/program-catalog-render.php';
if ( is_admin() ) {
	require_once __DIR__ . '/program-catalog-admin.php';
}
