<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_seo_entity_id( $entity ) {
	return home_url( '/' ) . '#' . $entity;
}

function bp_seo_current_page_id() {
	$page_id = boopickleball_current_page_id();
	if ( ! $page_id && is_page() && bp_guide_card_settings( get_queried_object_id() )['topic'] ) {
		$page_id = get_queried_object_id();
	}
	return $page_id;
}

function bp_seo_page_label( $page_id ) {
	$key = get_post_meta( $page_id, '_boopickleball_page_key', true );
	$program = bp_program_catalog()['programs'][ $key ] ?? array();
	return wp_strip_all_tags( html_entity_decode( $program['detail_title'] ?? get_the_title( $page_id ), ENT_QUOTES, 'UTF-8' ) );
}

function bp_seo_breadcrumb_items( $page_id ) {
	$items = array( array( 'name' => 'Home', 'url' => home_url( '/' ) ) );
	$key = get_post_meta( $page_id, '_boopickleball_page_key', true );
	if ( str_starts_with( $key, 'guide-' ) || ( '' === $key && bp_guide_card_settings( $page_id )['topic'] ) ) {
		$url = boopickleball_page_url( 'guides' );
		if ( $url ) {
			$items[] = array( 'name' => 'Guides', 'url' => $url );
		}
	}
	$items[] = array( 'name' => bp_seo_page_label( $page_id ), 'url' => get_permalink( $page_id ) );
	return $items;
}

function bp_seo_breadcrumb_html( $page_id ) {
	if ( ! $page_id || (int) get_option( 'page_on_front' ) === (int) $page_id ) {
		return '';
	}
	$items = bp_seo_breadcrumb_items( $page_id );
	$current = array_pop( $items );
	$html = '<nav class="bp-detail-breadcrumb" aria-label="Breadcrumb">';
	foreach ( $items as $item ) {
		$html .= '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a><span aria-hidden="true"> / </span>';
	}
	return $html . '<span aria-current="page">' . esc_html( $current['name'] ) . '</span></nav>';
}

add_shortcode( 'bp_breadcrumb', static fn() => bp_seo_breadcrumb_html( get_queried_object_id() ) );

add_shortcode(
	'bp_article_meta',
	static function () {
		$page_id = get_queried_object_id();
		$date = get_post_datetime( $page_id );
		$topic = bp_guide_card_settings( $page_id )['topic'];
		$label = bp_guide_topics()[ $topic ] ?? '';
		$key = get_post_meta( $page_id, '_boopickleball_page_key', true );
		$legacy = isset( bp_guide_legacy_cards()[ $key ] );
		$portrait = $legacy ? trailingslashit( wp_get_upload_dir()['baseurl'] ) . 'boopickleball/coach-phuc-portrait.webp' : get_site_icon_url( 32 );
		$author = $legacy ? 'Coach Bo' : 'Boopickleball';
		return '<div class="bp-article-meta"><span class="bp-article-meta-item">' . ( $portrait ? '<img class="bp-article-meta-avatar" width="18" height="18" src="' . esc_url( $portrait ) . '" alt="">' : '' ) . '<span>' . esc_html( $author ) . '</span></span>'
			. ( $date ? '<time class="bp-article-meta-item" datetime="' . esc_attr( $date->format( DATE_W3C ) ) . '">' . esc_html( $date->format( 'F j, Y' ) ) . '</time>' : '' )
			. '</div>' . ( $label ? '<span class="bp-article-cat-pill">' . esc_html( $label ) . '</span>' : '' );
	}
);

function bp_seo_related_links_html( $page_id ) {
	$key = get_post_meta( $page_id, '_boopickleball_page_key', true );
	$groups = array(
		'home'         => array( 'Training and travel guides', 'guide-visitor', 'guide-prices', 'guide-courts', 'guide-drills', 'guides' ),
		'private'      => array( 'Explore more ways to train', 'intro', 'camp', 'guide-prices', 'guide-courts', 'guide-drills' ),
		'intro'        => array( 'Continue your pickleball journey', 'private', 'camp', 'guide-beginner', 'guide-courts' ),
		'camp'         => array( 'Plan your pickleball trip', 'private', 'intro', 'guide-holiday', 'guide-courts' ),
		'guides'       => array( 'Coaching and training in Da Nang', 'private', 'intro', 'camp' ),
		'guide-courts' => array( 'Plan your training in Da Nang', 'private', 'intro', 'guide-visitor', 'guide-solo' ),
		'guide-drills' => array( 'Put these drills into practice', 'private', 'intro', 'guide-footwork', 'guide-courts' ),
		'guide-visitor' => array( 'Plan your first court session', 'private', 'guide-courts', 'guide-prices', 'guide-solo' ),
		'guide-prices'  => array( 'Find the right coaching format', 'private', 'intro', 'camp', 'guide-visitor' ),
		'guide-solo'    => array( 'More advice for visiting players', 'private', 'guide-courts', 'guide-visitor', 'guide-prices' ),
		'guide-holiday' => array( 'Plan your training holiday', 'camp', 'private', 'guide-prices', 'guide-visitor' ),
		'guide-beginner'=> array( 'Keep learning on court', 'intro', 'private', 'guide-drills', 'guide-prices' ),
		'guide-footwork'=> array( 'Build movement into your game', 'private', 'guide-drills', 'guide-holiday', 'guides' ),
	);
	$labels = array(
		'private' => 'Private pickleball lessons in Da Nang',
		'intro' => 'Beginner pickleball lessons',
		'camp' => '3-day pickleball training camp',
		'guide-courts' => 'Where to play pickleball in Da Nang',
		'guide-drills' => 'Four-step kitchen control drill',
		'guide-visitor' => 'Da Nang pickleball guide for visitors',
		'guide-prices' => 'Pickleball lesson prices in Da Nang',
		'guide-solo' => 'Pickleball for solo travelers',
		'guide-holiday' => 'Three-day training holiday itinerary',
		'guide-beginner' => 'Your first pickleball lesson',
		'guide-footwork' => 'Pickleball footwork drills',
		'guides' => 'All pickleball guides',
	);
	$group = $groups[ $key ] ?? array();
	if ( ! $group && bp_guide_card_settings( $page_id )['topic'] ) {
		$group = array( 'Explore coaching and travel guides', 'private', 'intro', 'camp', 'guides' );
	}
	if ( ! $group ) {
		return '';
	}
	$heading = array_shift( $group );
	$links = '';
	foreach ( $group as $target ) {
		$url = boopickleball_page_url( $target );
		if ( $url ) {
			$links .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $labels[ $target ] ) . '<span aria-hidden="true"> →</span></a></li>';
		}
	}
	return $links ? '<aside class="bp-related-content"><h2>' . esc_html( $heading ) . '</h2><ul>' . $links . '</ul></aside>' : '';
}

add_shortcode( 'bp_related_content', static fn() => bp_seo_related_links_html( get_queried_object_id() ) );

function bp_seo_service_schema( $page_id, $title, $description ) {
	return array(
		'@type'       => 'Service',
		'@id'         => get_permalink( $page_id ) . '#coaching-service',
		'name'        => $title,
		'description' => $description,
		'url'         => get_permalink( $page_id ),
		'provider'    => array( '@id' => bp_seo_entity_id( 'organization' ) ),
		'areaServed'  => array( '@type' => 'City', 'name' => 'Da Nang' ),
	);
}

function bp_seo_print_graph( $page_id, $title, $description ) {
	if ( post_password_required( $page_id ) ) {
		return;
	}
	$key = get_post_meta( $page_id, '_boopickleball_page_key', true );
	$url = get_permalink( $page_id );
	$image = get_the_post_thumbnail_url( $page_id, 'full' );
	$site_id = bp_seo_entity_id( 'website' );
	$organization_id = bp_seo_entity_id( 'organization' );
	$person_id = bp_seo_entity_id( 'coach-bo' );
	$organization = array(
		'@type' => 'Organization', '@id' => $organization_id, 'name' => 'Boopickleball', 'url' => home_url( '/' ),
		'logo' => get_site_icon_url( 512 ) ?: get_stylesheet_directory_uri() . '/assets/brand/boopickleball-site-icon.png',
	);
	$contact = bp_contact_settings();
	if ( ! empty( $contact['whatsapp'] ) ) {
		$organization['telephone'] = '+' . $contact['whatsapp'];
	}
	if ( ! empty( $contact['email'] ) ) {
		$organization['email'] = $contact['email'];
	}
	$person = array(
		'@type' => 'Person', '@id' => $person_id, 'name' => 'Coach Bo', 'jobTitle' => 'Pickleball Coach',
		'url' => home_url( '/#about' ), 'worksFor' => array( '@id' => $organization_id ),
	);
	if ( ! empty( $contact['facebook'] ) ) {
		$person['sameAs'] = array( $contact['facebook'] );
	}
	$website = array( '@type' => 'WebSite', '@id' => $site_id, 'name' => 'Boopickleball', 'url' => home_url( '/' ), 'publisher' => array( '@id' => $organization_id ), 'inLanguage' => 'en' );
	$page = array(
		'@type' => 'guides' === $key ? 'CollectionPage' : 'WebPage', '@id' => $url . '#webpage',
		'url' => $url, 'name' => $title, 'isPartOf' => array( '@id' => $site_id ), 'inLanguage' => 'en',
	);
	if ( $description ) {
		$page['description'] = $description;
	}
	if ( $image ) {
		$page['primaryImageOfPage'] = array( '@type' => 'ImageObject', 'url' => $image );
	}
	$graph = array( $organization, $person, $website );
	if ( ! is_front_page() ) {
		$breadcrumb = array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => array() );
		foreach ( bp_seo_breadcrumb_items( $page_id ) as $index => $item ) {
			$breadcrumb['itemListElement'][] = array( '@type' => 'ListItem', 'position' => $index + 1, 'name' => $item['name'], 'item' => $item['url'] );
		}
		$graph[] = $breadcrumb;
		$page['breadcrumb'] = array( '@id' => $breadcrumb['@id'] );
	}
	if ( in_array( $key, array( 'private', 'intro', 'camp' ), true ) ) {
		$service = bp_seo_service_schema( $page_id, bp_seo_page_label( $page_id ), $description );
		// The Private Coaching widget renders its service with the displayed venue settings.
		if ( 'private' !== $key ) {
			$graph[] = $service;
		}
		$page['mainEntity'] = array( '@id' => $service['@id'] );
	} elseif ( str_starts_with( $key, 'guide-' ) || ( '' === $key && bp_guide_card_settings( $page_id )['topic'] ) ) {
		$article = array(
			'@type' => 'Article', '@id' => $url . '#article', 'headline' => bp_seo_page_label( $page_id ),
			'url' => $url, 'mainEntityOfPage' => array( '@id' => $page['@id'] ), 'inLanguage' => 'en',
			'author' => array( '@id' => isset( bp_guide_legacy_cards()[ $key ] ) ? $person_id : $organization_id ), 'publisher' => array( '@id' => $organization_id ),
			'datePublished' => get_post_time( DATE_W3C, true, $page_id ), 'dateModified' => get_post_modified_time( DATE_W3C, true, $page_id ),
		);
		if ( $description ) {
			$article['description'] = $description;
		}
		if ( $image ) {
			$article['image'] = array( $image );
		}
		$graph[] = $article;
		$page['mainEntity'] = array( '@id' => $article['@id'] );
	}
	$graph[] = $page;
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
