<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_guide_content_articles() {
	// Newest articles are shown first by the library. The visitor guide is pinned.
	return array(
		'guide-footwork' => array(
			'slug' => 'pickleball-footwork-drills', 'title' => 'Pickleball Footwork Drills for Better Court Movement',
			'seo' => 'Pickleball Footwork Drills & Movement Tips | Boopickleball',
			'summary' => 'Practise ready position, lateral recovery, transition footwork and partner movement with four drills that transfer to pickleball rallies.',
			'topic' => 'training', 'content' => 'footwork.html', 'image' => 'collaboration-plyometric-box-work.webp',
			'alt' => 'Coach Bo observing a player practising a controlled step-up in the training area', 'pin' => false,
		),
		'guide-beginner' => array(
			'slug' => 'first-pickleball-lesson-da-nang', 'title' => 'Your First Pickleball Lesson in Da Nang: A Beginner’s Guide',
			'seo' => 'First Pickleball Lesson in Da Nang: Beginner Guide',
			'summary' => 'New to pickleball in Vietnam? Learn the basic rules, what to expect in your first lesson, what to bring and how to book beginner coaching in Da Nang.',
			'topic' => 'training', 'content' => 'beginners.html', 'image' => 'collaboration-athlete-group-on-court.webp',
			'alt' => 'Coach Bo standing with two players at a pickleball training venue', 'pin' => false,
		),
		'guide-holiday' => array(
			'slug' => 'pickleball-training-holiday-vietnam', 'title' => 'A Pickleball Training Holiday in Vietnam: Three Days in Da Nang',
			'seo' => 'Pickleball Training Holiday in Vietnam: Da Nang Itinerary',
			'summary' => 'Plan a three-day pickleball training holiday in Da Nang, from touch and shot selection to doubles strategy, with a practical travel and booking checklist.',
			'topic' => 'training', 'content' => 'holiday.html', 'image' => 'collaboration-athletes-after-training.webp',
			'alt' => 'Coach Bo and visiting players relaxing together after training', 'pin' => false,
		),
		'guide-solo' => array(
			'slug' => 'pickleball-da-nang-solo-travelers', 'title' => 'Playing Pickleball in Da Nang as a Solo Traveler',
			'seo' => 'Pickleball in Da Nang for Solo Travelers | Boopickleball',
			'summary' => 'Travelling alone in Da Nang? Learn how to arrange private lessons, find suitable social play, prepare your equipment and get more out of two sessions.',
			'topic' => 'courts', 'content' => 'solo.html', 'image' => 'collaboration-athletes-on-court.webp',
			'alt' => 'Coach Bo with a visiting pickleball player holding paddles in the training area', 'pin' => false,
		),
		'guide-prices' => array(
			'slug' => 'pickleball-lesson-prices-da-nang', 'title' => 'How Much Do Pickleball Lessons in Da Nang Cost?',
			'seo' => 'Pickleball Lesson Prices in Da Nang | Boopickleball',
			'summary' => 'Compare current Boopickleball pickleball coaching rates in Da Nang, private lesson packages, beginner group pricing and the three-day training camp.',
			'topic' => 'training', 'content' => 'prices.html', 'image' => 'coach-phuc-on-court.webp',
			'alt' => 'Coach Bo preparing to return a pickleball on court', 'pin' => false,
		),
		'guide-visitor' => array(
			'slug' => 'pickleball-da-nang-visitor-guide', 'title' => 'Pickleball in Da Nang: A Travel Guide for International Visitors',
			'seo' => 'Pickleball in Da Nang for International Visitors | Travel Guide',
			'summary' => 'Plan your pickleball trip to Da Nang. Find a training venue near My Khe Beach, choose lessons or a camp and prepare for your first court session.',
			'topic' => 'courts', 'content' => 'visitors.html', 'image' => 'pickleball-athlete-group.webp',
			'alt' => 'Coach Bo and visiting pickleball players gathered beside the covered courts', 'pin' => true,
		),
	);
}

function bp_guide_content_price_list() {
	$catalog = bp_program_catalog();
	if ( empty( $catalog['programs'] ) ) {
		return '<p>Contact Boopickleball for current coaching rates.</p>';
	}
	ob_start();
	?>
	<div class="bp-guide-price-list">
		<?php foreach ( bp_program_types() as $key => $label ) : ?>
			<?php
			$program = $catalog['programs'][ $key ] ?? array();
			$url = boopickleball_page_url( $key, 'camp' === $key ? 'overview' : 'pricing' );
			if ( ! $program || ! $url ) {
				continue;
			}
			$rate = bp_program_home_rate( $key, $program, $catalog['packages'] ?? array() );
			?>
			<article class="bp-guide-price-card">
				<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></h3>
				<p class="bp-guide-price-amount"><?php echo esc_html( $rate ?: 'Contact for pricing' ); ?></p>
				<?php if ( ! empty( $program['duration'] ) ) : ?><p><?php echo esc_html( $program['duration'] ); ?></p><?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>
	<?php $packages = array_filter( $catalog['packages'] ?? array(), static fn( $package ) => ! empty( $package['visible'] ) ); ?>
	<?php if ( $packages && boopickleball_page_url( 'private' ) ) : ?>
		<div class="bp-guide-price-packages">
			<h3>Private coaching packages</h3>
			<dl>
				<?php foreach ( bp_program_sorted( $packages ) as $package ) : ?>
					<div><dt><?php echo esc_html( trim( $package['title'] . ' ' . $package['duration'] ) ); ?></dt><dd><?php echo esc_html( bp_program_price_vnd( $package['price'] ) ?: 'Contact for pricing' ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<a href="<?php echo esc_url( boopickleball_page_url( 'private', 'pricing' ) ); ?>">View package inclusions and booking details →</a>
		</div>
	<?php endif; ?>
	<?php
	return ob_get_clean();
}
add_shortcode( 'bp_guide_prices', 'bp_guide_content_price_list' );

function bp_guide_content_cover( array $article ) {
	$uploads = wp_get_upload_dir();
	$relative = 'boopickleball/' . $article['image'];
	$id = attachment_url_to_postid( trailingslashit( $uploads['baseurl'] ) . $relative );
	if ( ! $id ) {
		$path = trailingslashit( $uploads['basedir'] ) . $relative;
		if ( ! is_file( $path ) || ! wp_get_image_mime( $path ) ) {
			return 0;
		}
		$id = wp_insert_attachment( array( 'post_title' => pathinfo( $article['image'], PATHINFO_FILENAME ), 'post_mime_type' => wp_get_image_mime( $path ) ), $path, 0, true );
		if ( is_wp_error( $id ) || ! $id ) {
			return 0;
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $path ) );
	}
	if ( ! wp_attachment_is_image( $id ) ) {
		return 0;
	}
	if ( '' === get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $article['alt'] );
	}
	return (int) $id;
}

function bp_guide_content_widget( $id, $type, array $settings ) {
	return array( 'id' => substr( md5( $id ), 0, 8 ), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => array() );
}

function bp_guide_content_section( $id, $classes, array $widgets ) {
	return array(
		'id' => substr( md5( $id ), 0, 8 ), 'elType' => 'section', 'isInner' => false,
		'settings' => array( 'css_classes' => $classes, 'gap' => 'no' ),
		'elements' => array( array(
			'id' => substr( md5( $id . '-column' ), 0, 8 ), 'elType' => 'column', 'isInner' => false,
			'settings' => array( '_column_size' => 100 ), 'elements' => $widgets,
		) ),
	);
}

function bp_guide_content_chrome() {
	$page_id = boopickleball_page_id( 'guide-drills' );
	$elements = json_decode( get_post_meta( $page_id, '_elementor_data', true ), true );
	$chrome = array();
	foreach ( is_array( $elements ) ? $elements : array() as $section ) {
		$classes = preg_split( '/\s+/', $section['settings']['css_classes'] ?? '' );
		foreach ( array( 'bp-header', 'bp-footer' ) as $class ) {
			if ( in_array( $class, $classes, true ) ) {
				$chrome[ $class ] = $section;
			}
		}
	}
	return $chrome;
}

function bp_guide_content_layout( $key, array $article, $cover, $content, array $chrome ) {
	$header = bp_guide_content_section( $key . '-header', 'bp-row bp-article-v2 bp-article-header', array(
		bp_guide_content_widget( $key . '-breadcrumb', 'shortcode', array( 'shortcode' => '[bp_breadcrumb]' ) ),
		bp_guide_content_widget( $key . '-title', 'heading', array( 'title' => $article['title'], 'header_size' => 'h1', '_css_classes' => 'bp-article-title' ) ),
		bp_guide_content_widget( $key . '-meta', 'shortcode', array( 'shortcode' => '[bp_article_meta]' ) ),
	) );
	$metadata = wp_get_attachment_metadata( $cover );
	$portrait = ( $metadata['height'] ?? 0 ) > ( $metadata['width'] ?? 0 );
	$body = array( bp_guide_content_widget( $key . '-cover', 'image', array(
		'image' => array( 'id' => $cover, 'url' => wp_get_attachment_image_url( $cover, 'full' ) ), 'image_size' => 'large',
		'_css_classes' => 'bp-article-cover' . ( $portrait ? ' bp-guide-cover-portrait' : '' ),
	) ) );
	$parts = explode( '<!-- BP_PRICE_LIST -->', $content );
	foreach ( $parts as $index => $part ) {
		if ( $index > 0 ) {
			$body[] = bp_guide_content_widget( $key . '-prices', 'shortcode', array( 'shortcode' => '[bp_guide_prices]' ) );
		}
		$body[] = bp_guide_content_widget( $key . '-text-' . $index, 'text-editor', array( 'editor' => trim( $part ), '_css_classes' => 'bp-article-prose' ) );
	}
	$sections = array(
		$chrome['bp-header'],
		$header,
		bp_guide_content_section( $key . '-body', 'bp-row bp-article-v2 bp-article-body-row', $body ),
		bp_guide_content_section( $key . '-related', 'bp-row bp-related-section', array( bp_guide_content_widget( $key . '-related-links', 'shortcode', array( 'shortcode' => '[bp_related_content]' ) ) ) ),
		$chrome['bp-footer'],
	);
	return $sections;
}

function bp_guide_content_seed() {
	if ( get_option( 'bp_guide_content_seeded_v1' ) ) {
		return true;
	}
	$lock = (int) get_option( 'bp_guide_content_seed_lock', 0 );
	if ( $lock && $lock < time() - 600 ) {
		delete_option( 'bp_guide_content_seed_lock' );
	}
	if ( ! add_option( 'bp_guide_content_seed_lock', time(), '', false ) ) {
		return false;
	}
	try {
		return get_option( 'bp_guide_content_seeded_v1' ) ? true : bp_guide_content_seed_pages();
	} finally {
		delete_option( 'bp_guide_content_seed_lock' );
	}
}

function bp_guide_content_seed_pages() {
	$chrome = bp_guide_content_chrome();
	if ( ! defined( 'ELEMENTOR_VERSION' ) || ! isset( $chrome['bp-header'], $chrome['bp-footer'] ) ) {
		return false;
	}
	$success = true;
	foreach ( bp_guide_content_articles() as $key => $article ) {
		$existing = get_posts( array(
			'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ), 'numberposts' => 1,
			'meta_key' => '_boopickleball_page_key', 'meta_value' => $key,
		) );
		$page = $existing[0] ?? null;
		if ( $page && ( 'draft' !== $page->post_status || ! get_post_meta( $page->ID, '_bp_guide_seed_pending', true ) ) ) {
			continue;
		}
		if ( ! $page && get_page_by_path( $article['slug'] ) ) {
			continue; // Preserve a page an editor has already created at this URL.
		}
		$cover = bp_guide_content_cover( $article );
		$content = file_get_contents( __DIR__ . '/guide-content/' . $article['content'] );
		if ( ! $cover || false === $content || '' === trim( $content ) ) {
			$success = false;
			continue;
		}
		if ( ! $page ) {
			$id = wp_insert_post( wp_slash( array(
				'post_type' => 'page', 'post_status' => 'draft', 'post_title' => $article['title'], 'post_name' => $article['slug'],
				'post_content' => str_replace( '<!-- BP_PRICE_LIST -->', '[bp_guide_prices]', $content ), 'post_excerpt' => $article['summary'],
				'meta_input' => array( '_boopickleball_page_key' => $key, '_bp_guide_seed_pending' => 1 ),
			) ), true );
			if ( is_wp_error( $id ) || ! $id ) {
				$success = false;
				continue;
			}
		} else {
			$id = $page->ID;
		}
		$data = wp_json_encode( bp_guide_content_layout( $key, $article, $cover, $content, $chrome ) );
		if ( false === $data ) {
			$success = false;
			continue;
		}
		$meta = array(
			'_elementor_data' => $data, '_elementor_edit_mode' => 'builder', '_elementor_template_type' => 'wp-page', '_elementor_version' => ELEMENTOR_VERSION,
			'_wp_page_template' => 'elementor_canvas', '_boopickleball_seo_title' => $article['seo'], '_boopickleball_seo_description' => $article['summary'],
			'_bp_guide_card' => array( 'topic' => $article['topic'], 'summary' => $article['summary'], 'cover' => 0, 'pinned' => $article['pin'] ),
		);
		foreach ( $meta as $name => $value ) {
			update_post_meta( $id, $name, wp_slash( $value ) );
		}
		set_post_thumbnail( $id, $cover );
		if ( get_post_meta( $id, '_elementor_data', true ) !== $data || get_post_thumbnail_id( $id ) !== $cover || ! bp_guide_card_settings( $id )['topic'] ) {
			$success = false;
			continue;
		}
		$result = wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ), true );
		if ( is_wp_error( $result ) || 'publish' !== get_post_status( $id ) ) {
			$success = false;
			continue;
		}
		delete_post_meta( $id, '_bp_guide_seed_pending' );
	}
	if ( $success ) {
		update_option( 'bp_guide_content_seeded_v1', 1, false );
		bp_purge_shared_content_cache();
	}
	return $success;
}

add_action( 'admin_init', static function () {
	if ( current_user_can( 'manage_options' ) ) {
		bp_guide_content_seed();
	}
} );
