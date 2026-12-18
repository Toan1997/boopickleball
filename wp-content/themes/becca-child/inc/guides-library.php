<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_guide_topics() {
	return array(
		'training' => 'Drills & Training',
		'courts'   => 'Where to Play',
	);
}

function bp_guide_legacy_cards() {
	return array(
		'guide-drills' => array(
			'topic'   => 'training',
			'summary' => 'Level up your pickleball game while traveling! Use this four-step NVZ partner drill for softer drops, fast resets, and cleaner kitchen control.',
			'cover'   => 'coach-phuc-pickleball-match.webp',
		),
		'guide-courts' => array(
			'topic'   => 'courts',
			'summary' => 'Discover the best pickleball courts in Da Nang! Your visitor directory for top venues, booking fees, local social play, and court locations.',
			'cover'   => 'pickleball-athlete-group.webp',
		),
	);
}

function bp_guide_card_supported_page( WP_Post $page ) {
	$key = get_post_meta( $page->ID, '_boopickleball_page_key', true );
	return '' === $key || str_starts_with( $key, 'guide-' );
}

function bp_sanitize_guide_card( $input ) {
	$topic = is_string( $input['topic'] ?? null ) ? sanitize_key( $input['topic'] ) : '';
	$cover = is_numeric( $input['cover'] ?? null ) ? absint( $input['cover'] ) : 0;
	return array(
		'topic'   => isset( bp_guide_topics()[ $topic ] ) ? $topic : '',
		'summary' => sanitize_textarea_field( $input['summary'] ?? '' ),
		'cover'   => $cover && wp_attachment_is_image( $cover ) ? $cover : 0,
		'pinned'  => rest_sanitize_boolean( $input['pinned'] ?? false ),
	);
}

add_action(
	'init',
	static function () {
		register_post_meta(
			'page',
			'_bp_guide_card',
			array(
				'type'              => 'object',
				'single'            => true,
				'revisions_enabled' => true,
				'sanitize_callback' => 'bp_sanitize_guide_card',
				'auth_callback'     => static function ( $allowed, $key, $id, $user_id ) {
					$page = get_post( $id );
					return $page instanceof WP_Post && bp_guide_card_supported_page( $page ) && user_can( $user_id, 'edit_post', $id );
				},
				'show_in_rest'      => array(
					'schema' => array(
						'type'                 => 'object',
						'context'              => array( 'edit' ),
						'properties'           => array(
							'topic'   => array( 'type' => 'string' ),
							'summary' => array( 'type' => 'string' ),
							'cover'   => array( 'type' => 'integer' ),
							'pinned'  => array( 'type' => 'boolean' ),
						),
						'additionalProperties' => false,
					),
				),
			)
		);
	}
);

function bp_guide_card_settings( $post_id ) {
	$stored = get_post_meta( $post_id, '_bp_guide_card', true );
	$stored = is_array( $stored ) ? $stored : array();
	$key    = get_post_meta( $post_id, '_boopickleball_page_key', true );
	$legacy = bp_guide_legacy_cards()[ $key ] ?? array();
	$cover  = (int) ( $stored['cover'] ?? 0 );
	if ( ! array_key_exists( 'cover', $stored ) && isset( $legacy['cover'] ) ) {
		$url   = trailingslashit( wp_get_upload_dir()['baseurl'] ) . 'boopickleball/' . $legacy['cover'];
		$cover = attachment_url_to_postid( $url );
	}
	return array(
		'topic'   => $stored['topic'] ?? $legacy['topic'] ?? '',
		'summary' => $stored['summary'] ?? $legacy['summary'] ?? '',
		'cover'   => $cover,
		'pinned'  => ! empty( $stored['pinned'] ),
	);
}

function bp_guide_library_cards() {
	$query = new WP_Query(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'has_password'   => false,
			'no_found_rows'  => true,
			'orderby'        => array( 'date' => 'DESC', 'ID' => 'DESC' ),
			'meta_query'     => array(
				'relation' => 'OR',
				array( 'key' => '_bp_guide_card', 'compare' => 'EXISTS' ),
				array(
					'key'     => '_boopickleball_page_key',
					'value'   => array_keys( bp_guide_legacy_cards() ),
					'compare' => 'IN',
				),
			),
		)
	);

	$topics  = bp_guide_topics();
	$legacy  = bp_guide_legacy_cards();
	$pinned  = array();
	$regular = array();
	$older   = array_fill_keys( array_keys( $legacy ), null );
	foreach ( $query->posts as $page ) {
		$card = bp_guide_card_settings( $page->ID );
		if ( ! isset( $topics[ $card['topic'] ] ) ) {
			continue;
		}
		$card['page'] = $page;
		$key          = get_post_meta( $page->ID, '_boopickleball_page_key', true );
		if ( $card['pinned'] ) {
			$pinned[] = $card;
		} elseif ( isset( $legacy[ $key ] ) && ! isset( $older[ $key ] ) ) {
			$older[ $key ] = $card;
		} else {
			$regular[] = $card;
		}
	}

	return array_merge( $pinned, $regular, array_values( array_filter( $older ) ) );
}

function bp_render_guide_card( array $card ) {
	$page  = $card['page'];
	$url   = get_permalink( $page );
	$title = get_the_title( $page );
	$cover = wp_attachment_is_image( $card['cover'] ) ? $card['cover'] : get_post_thumbnail_id( $page );
	$image = $cover ? wp_get_attachment_image( $cover, 'medium_large', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ) : '';
	$full  = $cover ? wp_get_attachment_image_url( $cover, 'full' ) : '';
	$size = $cover ? wp_get_attachment_metadata( $cover ) : array();
	$portrait = ( $size['height'] ?? 0 ) > ( $size['width'] ?? 0 );
	?>
	<article class="bp-guide-card<?php echo $portrait ? ' bp-guide-card-portrait' : ''; ?>" data-guide-category="<?php echo esc_attr( $card['topic'] ); ?>">
		<?php if ( $image ) : ?>
			<a class="bp-guide-thumb" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" data-bp-guide-full="<?php echo esc_url( $full ); ?>">
				<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php endif; ?>
		<div class="bp-guide-card-copy">
			<h2><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></h2>
			<?php if ( '' !== $card['summary'] ) : ?>
				<p><?php echo esc_html( $card['summary'] ); ?></p>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

add_shortcode(
	'bp_guides_library',
	static function ( $attributes, $sidebar = '' ) {
		$cards   = bp_guide_library_cards();
		$sidebar = trim( $sidebar ?? '' );
		$topics  = array_intersect_key( bp_guide_topics(), array_flip( array_column( $cards, 'topic' ) ) );
		ob_start();
		?>
		<div class="bp-guide-library">
			<?php if ( count( $topics ) > 1 ) : ?>
				<div class="bp-guide-filters" role="group" aria-label="Filter guides" hidden>
					<button type="button" data-guide-filter="all" aria-pressed="true">All</button>
					<?php foreach ( $topics as $key => $label ) : ?>
						<button type="button" data-guide-filter="<?php echo esc_attr( $key ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
				</div>
				<p class="bp-guide-results screen-reader-text" role="status"></p>
			<?php endif; ?>
			<div class="bp-guides-split">
				<div class="bp-guide-grid">
					<?php if ( ! $cards ) : ?>
						<p class="bp-guide-empty">New guides are coming soon.</p>
					<?php endif; ?>
					<?php foreach ( $cards as $card ) : ?>
						<?php bp_render_guide_card( $card ); ?>
					<?php endforeach; ?>
				</div>
				<?php echo do_shortcode( wp_kses_post( $sidebar ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
);

function bp_upgrade_guide_library_widgets( array &$elements ) {
	$updated = false;
	foreach ( $elements as &$element ) {
		if ( 'shortcode' === ( $element['widgetType'] ?? '' ) ) {
			$html = $element['settings']['shortcode'] ?? '';
			if ( str_starts_with( trim( $html ), '<div class="bp-guide-library">' )
				&& str_contains( $html, 'data-guide-category=' )
				&& preg_match( '~<aside class="bp-guides-sidebar"[^>]*>.*?</aside>~s', $html, $match ) ) {
				$element['settings']['shortcode'] = "[bp_guides_library]\n" . $match[0] . "\n[/bp_guides_library]";
				$updated = true;
			}
		}
		if ( ! empty( $element['elements'] ) && bp_upgrade_guide_library_widgets( $element['elements'] ) ) {
			$updated = true;
		}
	}
	return $updated;
}

add_filter(
	'elementor/frontend/builder_content_data',
	static function ( $elements, $post_id ) {
		if ( is_array( $elements ) && 'guides' === get_post_meta( $post_id, '_boopickleball_page_key', true ) ) {
			bp_upgrade_guide_library_widgets( $elements );
		}
		return $elements;
	},
	10,
	2
);

if ( is_admin() ) {
	require_once __DIR__ . '/guides-library-admin.php';
}
