<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_program_legacy_elements( $key ) {
	$id = 'home' === $key ? (int) get_option( 'page_on_front' ) : boopickleball_page_id( $key );
	$json = get_post_meta( $id, '_elementor_data', true );
	return (array) json_decode( $json ?: '[]', true );
}

function bp_program_legacy_price( $text ) {
	return preg_replace( '/\D/', '', trim( (string) $text ) );
}

function bp_program_legacy_text( $html ) {
	return trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

function bp_program_legacy_benefits( $html ) {
	preg_match_all( '~<li\b[^>]*>(.*?)</li>~is', $html, $matches );
	return implode( "\n", array_map( 'bp_program_legacy_text', $matches[1] ) );
}

function bp_program_legacy_packages( array $settings ) {
	$packages = array();
	foreach ( array( 1 => 'quick', 2 => 'popular', 3 => 'value' ) as $number => $variant ) {
		$prefix = "package_{$number}_";
		$benefits = array();
		for ( $index = 1; $index <= 7; $index++ ) {
			$line = trim( $settings[ $prefix . 'benefit_' . $index ] ?? '' );
			if ( '' !== $line ) {
				$benefits[] = $line;
			}
		}
		$packages[] = array(
			'title'         => $settings[ $prefix . 'title' ] ?? '',
			'duration'      => $settings[ $prefix . 'length' ] ?? '',
			'description'   => $settings[ $prefix . 'description' ] ?? '',
			'price'         => bp_program_legacy_price( $settings[ $prefix . 'price' ] ?? '' ),
			'price_note'    => $settings[ $prefix . 'price_note' ] ?? '',
			'booking_label' => $settings[ $prefix . 'button_1_label' ] ?? '',
			'booking_url'   => bp_program_action_url( $settings[ $prefix . 'button_1_url' ]['url'] ?? '' ),
			'badge'         => $settings[ $prefix . 'badge' ] ?? '',
			'benefits'      => implode( "\n", $benefits ),
			'image'         => 0,
			'visible'       => true,
			'order'         => 10 * $number,
			'variant'       => $variant,
		);
	}
	return $packages;
}

function bp_program_home_widget_ids() {
	return array(
		'private' => array( 'a1bc0e8f', '2ab680d0', '9b143f67', '9c0f9438', '19f38901' ),
		'intro'   => array( 'e89d4004', 'c308a801', '7cc81a31', 'bdd732fd', '64bc6578' ),
		'camp'    => array( '7a8277f0', '3f17dd5a', '7c380dc0', '0655dd1b', 'e70487fb' ),
	);
}

function bp_program_catalog_seed() {
	$home  = bp_program_legacy_elements( 'home' );
	$intro = bp_program_legacy_elements( 'intro' );
	$camp  = bp_program_legacy_elements( 'camp' );
	$private = bp_program_element_settings( bp_program_legacy_elements( 'private' ), 'b0opv203' );
	$definitions = json_decode( file_get_contents( __DIR__ . '/content-layouts/fields.json' ), true );
	foreach ( $definitions['private-coaching']['groups'] as $group ) {
		foreach ( $group['fields'] as $key => $field ) {
			$private[ $key ] ??= $field[2];
		}
	}

	$programs = array();
	foreach ( bp_program_home_widget_ids() as $key => list( $image_id, $title_id, $description_id, $price_id, $link_id ) ) {
		$card_image = bp_program_element_settings( $home, $image_id )['image'] ?? array();
		$title = bp_program_element_settings( $home, $title_id )['title'] ?? bp_program_types()[ $key ];
		$description = bp_program_element_settings( $home, $description_id )['editor'] ?? '';
		$rate = bp_program_legacy_text( bp_program_element_settings( $home, $price_id )['editor'] ?? '' );
		$link = bp_program_element_settings( $home, $link_id )['shortcode'] ?? '';
		preg_match( '~\[boopickleball_link\b[^\]]*\](.*?)\[/boopickleball_link\]~s', $link, $label_match );
		preg_match( '~<a\b[^>]*href="([^"]+)"[^>]*>(.*?)</a>~is', $link, $anchor_match );
		preg_match( '~^\s*(?:From\s+)?([\d,. ]+)\s*VND(?:\s*/\s*(.*))?$~iu', $rate, $rate_match );
		$programs[ $key ] = array(
			'title'       => bp_program_legacy_text( $title ),
			'description' => bp_program_legacy_text( $description ),
			'image'       => absint( $card_image['id'] ?? 0 ),
			'price'       => bp_program_legacy_price( $rate_match[1] ?? '' ),
			'unit'        => $rate_match[2] ?? '',
			'card_label'  => bp_program_legacy_text( $label_match[1] ?? $anchor_match[2] ?? 'View Program' ),
			'card_url'    => bp_program_action_url( $anchor_match[1] ?? '' ),
			'visible'     => true,
			'order'       => 10 * ( count( $programs ) + 1 ),
		);
	}

	$facts_html = bp_program_element_settings( $intro, '014d77b7' )['html'] ?? '';
	$intro_html = bp_program_element_settings( $intro, 'c3c1da11' )['html'] ?? '';
	$camp_html  = bp_program_element_settings( $camp, '0810020b' )['html'] ?? '';
	preg_match_all( '~<dd\b[^>]*>(.*?)</dd>~is', $facts_html, $intro_facts );
	preg_match( '~<p class="bp-rate-unit">(.*?)</p>~is', $intro_html, $intro_note );
	preg_match( '~<p class="bp-camp-subrate">(.*?)</p>~is', $camp_html, $camp_note );
	foreach ( array( 'intro' => $intro_html, 'camp' => $camp_html ) as $key => $html ) {
		preg_match( '~<a\b[^>]*href="([^"]+)"[^>]*>(.*?)</a>~is', $html, $booking );
		$programs[ $key ]['booking_label'] = bp_program_legacy_text( $booking[2] ?? 'Booking Information' );
		$programs[ $key ]['booking_url'] = bp_program_action_url( $booking[1] ?? ( 'intro' === $key ? '#booking' : '#schedule-options' ) );
	}
	preg_match( '~<h3\b[^>]*>(.*?)</h3>~is', $intro_html, $intro_rate_title );
	$programs['intro'] += array(
		'detail_title' => bp_program_legacy_text( bp_program_element_settings( $intro, 'b157051f' )['title'] ?? bp_program_types()['intro'] ),
		'duration'     => bp_program_legacy_text( $intro_facts[1][0] ?? '60 minutes' ),
		'format'       => bp_program_legacy_text( $intro_facts[1][1] ?? '' ),
		'detail_label' => bp_program_legacy_text( $intro_rate_title[1] ?? '' ),
		'detail_note'  => bp_program_legacy_text( $intro_note[1] ?? '' ),
		'benefits'     => bp_program_legacy_benefits( $intro_html ),
	);
	$programs['camp'] += array(
		'detail_title' => bp_program_legacy_text( bp_program_element_settings( $camp, 'ad0e26bf' )['title'] ?? bp_program_types()['camp'] ),
		'duration'     => '',
		'detail_note'  => bp_program_legacy_text( $camp_note[1] ?? '' ),
		'benefits'     => bp_program_legacy_benefits( bp_program_element_settings( $camp, '48d7b2d8' )['html'] ?? '' ),
	);
	$programs['private'] += array(
		'detail_title' => $private['section_1_heading_1'],
		'duration'     => $private['section_1_point_1'],
	);
	return array( 'programs' => $programs, 'packages' => bp_program_legacy_packages( $private ) );
}
