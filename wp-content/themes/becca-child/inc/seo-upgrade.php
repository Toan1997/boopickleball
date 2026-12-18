<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BP_SEO_CONTENT_VERSION = 1;

function bp_seo_upgrade_copy() {
	return array(
		'home' => array(
			'Boopickleball | Pickleball Coaching in Da Nang', 'Pickleball Coaching in Da Nang, Vietnam | Coach Bo',
			'Pickleball coaching in Da Nang with Coach Bo. Explore private lessons, beginner sessions and pickleball camps, with practical training tailored to your game.',
			'Visiting Da Nang? Train with Coach Bo near My Khe Beach. Explore private pickleball lessons, beginner classes, intensive camps and plyometric training.',
		),
		'private' => array(
			'Private Pickleball Coaching in Da Nang | Boopickleball', 'Private Pickleball Lessons in Da Nang | Coach Bo',
			'Book a personalized 60-minute pickleball coaching lesson in Da Nang. Work on shot mechanics, footwork, and doubles tactics with Coach Bo.',
			'Book personalized 60-minute pickleball lessons with Coach Bo in Da Nang, Vietnam. Choose one-on-one or small-group coaching and flexible lesson packages.',
		),
		'intro' => array(
			'Beginner Pickleball Lessons in Da Nang | Boopickleball', 'Beginner Pickleball Lessons in Da Nang | Coach Bo',
			'Start pickleball in Da Nang with a 60-minute beginner session for groups of 3–4. Learn the rules, basic shots, and where to stand on court.',
			'New to pickleball while visiting Da Nang? Learn rules, basic shots and court positioning with Coach Bo in a 60-minute beginner lesson for groups of 3–4.',
		),
		'camp' => array(
			'3-Day Pickleball Camp in Da Nang | Boopickleball', '3-Day Pickleball Training Camp in Da Nang | Coach Bo',
			'Explore Boopickleball’s three-day training camp in Da Nang. Build more consistent shots and practice match strategy through focused drills.',
			'Make pickleball part of your Vietnam trip. Join Coach Bo’s 3-day camp in Da Nang to train shot consistency, tactical decisions and doubles match play.',
		),
		'guides' => array(
			'Da Nang Pickleball Guides & Training Tips | Boopickleball', 'Pickleball in Da Nang: Courts & Training Guides | Boopickleball',
			'Explore Boopickleball’s Da Nang pickleball guides, with on-court drills, kitchen control tips, and practical advice on finding a place to play.',
			'Plan your pickleball trip to Da Nang with court guides, practical training advice and drills from Coach Bo. Find where to play and how to improve.',
		),
		'guide-drills' => array(
			'Master the Kitchen: 4-Step Partner Pickleball Drill | Boopickleball', '4-Step Pickleball Kitchen Control Drill | Coach Bo',
			'Level up your pickleball game! Learn our go-to 4-step NVZ partner pickleball drill for consistent kitchen control, resets, and fast hands.',
			'Practice a four-step partner pickleball drill for kitchen control, dinks, resets and fast hands. Learn how to build consistency on the non-volley line.',
		),
		'guide-courts' => array(
			'Best Pickleball Courts in Da Nang: 2026 Guide & Fees | Boopickleball', 'Best Pickleball Courts in Da Nang: 2026 Guide & Fees',
			'Discover the best pickleball courts in Da Nang! Directory of top venues by district, hourly fees, paddle rentals, and social open play.',
			'Find pickleball courts in Da Nang near My Khe Beach and other districts. Explore court fees, paddle rentals, social play and lessons for visiting players.',
		),
	);
}

function bp_seo_upgrade_program_titles() {
	return array(
		'private' => array( 'Elite Private Pickleball Coaching', 'Private Pickleball Lessons in Da Nang' ),
		'intro' => array( 'Introduction to Pickleball', 'Beginner Pickleball Lessons in Da Nang' ),
		'camp' => array( '3-Day Express Pickleball Camp', '3-Day Pickleball Training Camp in Da Nang' ),
	);
}

function bp_seo_upgrade_setting( array &$settings, $name, $old, $new ) {
	if ( ( $settings[ $name ] ?? null ) === $old ) {
		$settings[ $name ] = $new;
	}
}

function bp_seo_upgrade_elements( array &$elements, $key ) {
	$titles = bp_seo_upgrade_program_titles();
	$heading_ids = array( 'home' => 'a266d7bf', 'intro' => 'b157051f', 'camp' => 'ad0e26bf' );
	$breadcrumb_ids = array( 'intro' => '73688fdc', 'camp' => '73d7ba77', 'guide-drills' => '4d95e2d8', 'guide-courts' => '56932a21' );
	$legacy_breadcrumbs = array(
		'intro' => '<nav class="bp-detail-breadcrumb" aria-label="Breadcrumb">[boopickleball_link page="home" anchor="training"]Programs & Pricing[/boopickleball_link]<span aria-hidden="true">/</span><span aria-current="page">Introduction to Pickleball</span></nav>',
		'camp' => '<nav class="bp-detail-breadcrumb" aria-label="Breadcrumb">[boopickleball_link page="home"]Home[/boopickleball_link]<span aria-hidden="true">/</span>[boopickleball_link page="home" anchor="training"]Coaching[/boopickleball_link]<span aria-hidden="true">/</span><span aria-current="page">3-Day Express Pickleball Camp</span></nav>',
		'guide-drills' => '<nav class="bp-detail-breadcrumb" aria-label="Breadcrumb">[boopickleball_link page="home"]Home[/boopickleball_link]<span aria-hidden="true"> › </span>[boopickleball_link page="guides"]Drills &amp; Training[/boopickleball_link]<span aria-hidden="true"> › </span><span aria-current="page">The Ultimate 4-Step Pickleball Drill for Consistent Kitchen Control</span></nav>',
		'guide-courts' => '<nav class="bp-detail-breadcrumb" aria-label="Breadcrumb">[boopickleball_link page="home"]Home[/boopickleball_link]<span aria-hidden="true"> › </span>[boopickleball_link page="guides"]Where to Play[/boopickleball_link]<span aria-hidden="true"> › </span><span>Da Nang</span><span aria-hidden="true"> › </span><span aria-current="page">Best Pickleball Courts in Da Nang: 2026 Ultimate Guide & Fees</span></nav>',
	);
	$article_meta_ids = array( 'guide-drills' => '0058f88a', 'guide-courts' => 'a3b116f1' );
	$legacy_article_meta = array( 'guide-drills' => 'Coach BoJuly 15, 2026Drills & Training', 'guide-courts' => 'Coach BoJuly 9, 2026Da Nang – Where to Play' );
	foreach ( $elements as &$element ) {
		$id = $element['id'] ?? '';
		if ( ! is_array( $element['settings'] ?? null ) ) {
			if ( ! empty( $element['elements'] ) ) {
				bp_seo_upgrade_elements( $element['elements'], $key );
			}
			continue;
		}
		$settings = &$element['settings'];
		if ( $id === ( $heading_ids[ $key ] ?? null ) && is_array( $settings ) ) {
			$pair = 'home' === $key ? array( 'Pickleball Coaching & Plyometric Training', 'Pickleball Coaching in Da Nang, Vietnam' ) : $titles[ $key ];
			bp_seo_upgrade_setting( $settings, 'title', $pair[0], $pair[1] );
		}
		if ( 'home' === $key && '2014d38d' === $id ) {
			bp_seo_upgrade_setting( $settings, 'editor', '<p>Train with Coach Bo through drills built around your game and athletic work that carries over to the court.</p>', '<p>Train with Coach Bo near My Khe Beach through personalized pickleball lessons, match-play drills and plyometric training.</p>' );
		}
		if ( 'private' === $key && 'boopickleball-content-private-coaching' === ( $element['widgetType'] ?? '' ) ) {
			bp_seo_upgrade_setting( $settings, 'section_1_heading_1', ...$titles['private'] );
		}
		if ( 'home' === $key && '0234bde6' === $id && isset( $settings['shortcode'] ) ) {
			$settings['shortcode'] = str_replace(
				array( '<a href="#match-play">Match Play</a>', '<a href="#student-testimonials">Testimonials</a>', '>Google Reviews</a>' ),
				array( '', '<a href="#about">Meet Coach Bo</a>', '>Reviews</a>' ),
				$settings['shortcode']
			);
			if ( ! str_contains( $settings['shortcode'], '#activities' ) ) {
				$settings['shortcode'] = str_replace( '<a href="#training">Programs &amp; Pricing</a>', '<a href="#training">Programs &amp; Pricing</a><a href="#activities">Activities</a>', $settings['shortcode'] );
			}
		}
		if ( $id === ( $breadcrumb_ids[ $key ] ?? null ) ) {
			bp_seo_upgrade_setting( $settings, 'shortcode', $legacy_breadcrumbs[ $key ], '[bp_breadcrumb]' );
		}
		if ( $id === ( $article_meta_ids[ $key ] ?? null ) && bp_program_legacy_text( $settings['html'] ?? '' ) === $legacy_article_meta[ $key ] && str_contains( $settings['html'], 'coach-phuc-portrait.webp" alt=""' ) ) {
			$element['widgetType'] = 'shortcode';
			unset( $settings['html'] );
			$settings['shortcode'] = '[bp_article_meta]';
		}
		if ( 'guide-courts' === $key && '8d0ca1ef' === $id && isset( $settings['shortcode'] ) ) {
			$settings['shortcode'] = str_replace( 'alt="Covered pickleball courts near My Khe Beach in Da Nang"', 'alt="Coach Bo standing with players beside a covered pickleball court"', $settings['shortcode'] );
		}
		if ( 'guide-drills' === $key && '84e5aba3' === $id && isset( $settings['shortcode'] ) ) {
			$settings['shortcode'] = str_replace( 'Elevate Your Game With Pickleball Drills While Traveling in Da Nang, Vietnam ?', 'Elevate Your Game With Pickleball Drills While Traveling in Da Nang', $settings['shortcode'] );
		}
		if ( ! empty( $element['elements'] ) ) {
			bp_seo_upgrade_elements( $element['elements'], $key );
		}
		unset( $settings );
	}
	unset( $element );
}

function bp_seo_upgrade_related_section( array &$elements, $key ) {
	if ( 'private' === $key || ! isset( bp_seo_upgrade_copy()[ $key ] ) ) {
		return;
	}
	foreach ( $elements as $element ) {
		if ( 'b9e0a001' === ( $element['id'] ?? '' ) ) {
			return;
		}
	}
	foreach ( $elements as $index => $element ) {
		$classes = preg_split( '/\s+/', $element['settings']['css_classes'] ?? '' );
		if ( ! in_array( 'bp-footer', $classes, true ) ) {
			continue;
		}
		$section = array(
			'id' => 'b9e0a001', 'elType' => 'section', 'settings' => array( 'css_classes' => 'bp-row bp-related-section', 'layout' => 'boxed' ), 'isInner' => false,
			'elements' => array( array(
				'id' => 'b9e0a002', 'elType' => 'column', 'settings' => array( '_column_size' => 100 ), 'isInner' => false,
				'elements' => array( array( 'id' => 'b9e0a003', 'elType' => 'widget', 'widgetType' => 'shortcode', 'settings' => array( 'shortcode' => '[bp_related_content]' ), 'elements' => array() ) ),
			) ),
		);
		array_splice( $elements, $index, 0, array( $section ) );
		return;
	}
}

function bp_seo_upgrade_page_data( $post_id, $key ) {
	$original = get_post_meta( $post_id, '_elementor_data', true );
	$elements = json_decode( $original, true );
	if ( ! is_array( $elements ) ) {
		return true;
	}
	$before = $elements;
	bp_seo_upgrade_elements( $elements, $key );
	bp_seo_upgrade_related_section( $elements, $key );
	if ( $elements === $before ) {
		return true;
	}
	$encoded = wp_json_encode( $elements );
	if ( false === $encoded || ! update_metadata( 'post', $post_id, '_elementor_data', wp_slash( $encoded ), $original ) ) {
		return false;
	}
	delete_metadata( 'post', $post_id, '_elementor_element_cache' );
	if ( ! wp_is_post_revision( $post_id ) && is_wp_error( wp_update_post( array( 'ID' => $post_id ), true ) ) ) {
		return false;
	}
	return true;
}

function bp_seo_upgrade_meta( $page_id, $name, $old, $new ) {
	$current = get_post_meta( $page_id, $name, true );
	if ( $current === $new || ( '' !== $current && $current !== $old ) ) {
		return true;
	}
	return (bool) update_post_meta( $page_id, $name, $new, $current );
}

function bp_seo_upgrade_content() {
	if ( BP_SEO_CONTENT_VERSION === (int) get_option( 'bp_seo_content_version', 0 ) ) {
		return true;
	}
	$success = true;
	foreach ( bp_seo_upgrade_copy() as $key => $copy ) {
		$page_id = boopickleball_page_id( $key );
		if ( ! $page_id ) {
			continue;
		}
		$success = bp_seo_upgrade_meta( $page_id, '_boopickleball_seo_title', $copy[0], $copy[1] ) && $success;
		$success = bp_seo_upgrade_meta( $page_id, '_boopickleball_seo_description', $copy[2], $copy[3] ) && $success;
		$success = bp_seo_upgrade_page_data( $page_id, $key ) && $success;
		foreach ( wp_get_post_revisions( $page_id, array( 'check_enabled' => false ) ) as $revision ) {
			if ( wp_is_post_autosave( $revision ) ) {
				$success = bp_seo_upgrade_page_data( $revision->ID, $key ) && $success;
			}
		}
	}
	$catalog = bp_program_catalog();
	$before = $catalog;
	foreach ( bp_seo_upgrade_program_titles() as $key => list( $old, $new ) ) {
		if ( ( $catalog['programs'][ $key ]['detail_title'] ?? '' ) === $old ) {
			$catalog['programs'][ $key ]['detail_title'] = $new;
		}
	}
	if ( $before !== $catalog ) {
		$success = update_option( BP_PROGRAM_CATALOG_OPTION, $catalog ) && $success;
	}
	$home_id = boopickleball_page_id( 'home' );
	$home_elements = json_decode( get_post_meta( $home_id, '_elementor_data', true ), true );
	$image_id = is_array( $home_elements ) ? (int) ( bp_program_element_settings( $home_elements, '55de522e' )['image']['id'] ?? 0 ) : 0;
	if ( $image_id && 'f573aba72636a668ff27-2048x1638-1.webp' === basename( get_attached_file( $image_id ) ?: '' ) ) {
		$success = bp_seo_upgrade_meta( $image_id, '_wp_attachment_image_alt', '', 'Coach Bo holding a Proton pickleball paddle beside the courts in Da Nang' ) && $success;
	}
	$policies = array(
		'refund-returns' => array( 'Refund and Returns Policy', 'Read Boopickleball’s refund and returns policy for pickleball coaching reservations and training programs in Da Nang.' ),
		'privacy-policy' => array( 'Privacy Policy', 'Learn how Boopickleball handles personal information when you visit the website or enquire about pickleball coaching.' ),
		'cookie-policy' => array( 'Cookie Policy', 'Learn how cookies are used on the Boopickleball website and how to manage your preferences.' ),
		'terms-of-service' => array( 'Terms of Service', 'Review the terms for booking and participating in Boopickleball pickleball coaching and training programs.' ),
		'affiliate-terms-and-conditions' => array( 'Affiliate Terms & Conditions', 'Read the terms and conditions for participating in Boopickleball’s affiliate arrangements.' ),
	);
	foreach ( $policies as $slug => list( $label, $description ) ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'policy' === get_post_meta( $page->ID, '_boopickleball_page_key', true ) ) {
			$success = bp_seo_upgrade_meta( $page->ID, '_boopickleball_seo_title', '', $label . ' | Boopickleball' ) && $success;
			$success = bp_seo_upgrade_meta( $page->ID, '_boopickleball_seo_description', '', $description ) && $success;
		}
	}
	if ( $success ) {
		update_option( 'bp_seo_content_version', BP_SEO_CONTENT_VERSION, false );
		bp_purge_shared_content_cache();
	}
	return $success;
}

add_action( 'admin_init', static function () {
	if ( current_user_can( 'manage_options' ) ) {
		bp_seo_upgrade_content();
	}
} );
