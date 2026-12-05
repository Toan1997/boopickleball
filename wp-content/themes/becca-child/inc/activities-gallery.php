<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_gallery_autoplay_seconds( $value ) {
	return is_numeric( $value ) ? max( 1, min( 120, (int) $value ) ) : 5;
}

function bp_activities_gallery_ids() {
	$ids = get_option( 'bp_activities_gallery_ids', array() );
	$ids = array_map( 'absint', is_array( $ids ) ? $ids : array() );
	$ids = array_values( array_unique( array_filter( $ids, 'wp_attachment_is_image' ) ) );

	return $ids;
}

const BP_ACTIVITIES_DEFAULT_TITLE = 'International Pickleball Community';

function bp_activities_gallery_shortcode( $attributes = array() ) {
	$ids = bp_activities_gallery_ids();
	if ( ! $ids ) {
		return '';
	}

	$attributes = shortcode_atts( array( 'title' => BP_ACTIVITIES_DEFAULT_TITLE, 'autoplay' => '', 'interval' => 5 ), $attributes, 'bp_activities_section' );
	$title      = trim( (string) $attributes['title'] );
	$gallery_id = wp_unique_id( 'bp-activities-gallery-' );
	$photos     = array();
	foreach ( $ids as $id ) {
		$image = wp_get_attachment_image_src( $id, 'full' );
		if ( ! $image ) {
			continue;
		}

		$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
		if ( ! $alt ) {
			$alt = 'Coach Bo with international pickleball players and guests';
		}

		$photos[] = array(
			'id'  => $id,
			'url' => $image[0],
			'alt' => $alt,
		);
	}

	if ( ! $photos ) {
		return '';
	}

	ob_start();
	?>
	<section class="bp-activities-section" id="activities" aria-labelledby="<?php echo esc_attr( $gallery_id ); ?>-title">
		<div class="bp-activities-inner">
			<header class="bp-activities-heading">
				<p class="bp-kicker">Activities</p>
				<h2 id="<?php echo esc_attr( $gallery_id ); ?>-title"><?php echo esc_html( '' === $title ? BP_ACTIVITIES_DEFAULT_TITLE : $title ); ?></h2>
				<p>Meet professional athletes and international guests, share the court, and capture memorable moments together.</p>
			</header>
			<div class="bp-gallery-slider bp-activities-slider" id="<?php echo esc_attr( $gallery_id ); ?>" data-gallery-autoplay="<?php echo 'yes' === $attributes['autoplay'] ? 'yes' : ''; ?>" data-gallery-interval="<?php echo esc_attr( bp_gallery_autoplay_seconds( $attributes['interval'] ) ); ?>">
				<div class="bp-activities-track-wrap">
					<div class="bp-gallery-track bp-activities-track" tabindex="0" aria-label="Activity photos">
						<?php foreach ( $photos as $index => $photo ) : ?>
							<figure class="bp-gallery-slide bp-activities-slide">
								<button class="bp-activities-photo" type="button" data-bp-lightbox="<?php echo esc_url( $photo['url'] ); ?>" aria-haspopup="dialog" aria-label="View activity photo <?php echo esc_attr( $index + 1 ); ?>">
									<?php echo wp_get_attachment_image( $photo['id'], 'large', false, array( 'loading' => 'lazy', 'alt' => $photo['alt'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</figure>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="bp-activities-controls" data-gallery-controls aria-label="Gallery navigation">
					<button type="button" class="bp-activities-arrow" data-gallery-prev aria-label="Previous activity photos"><span aria-hidden="true">&#8592;</span></button>
					<span class="bp-activities-count" aria-live="polite"><span data-activities-current>1</span> / <?php echo esc_html( count( $photos ) ); ?></span>
					<button type="button" class="bp-activities-arrow" data-gallery-next aria-label="Next activity photos"><span aria-hidden="true">&#8594;</span></button>
				</div>
			</div>
			<div class="bp-activities-cta">
				<a class="bp-action bp-primary" href="#training">Book a Session</a>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'bp_activities_section', 'bp_activities_gallery_shortcode' );

function bp_player_feedback_gallery_ids() {
	$ids = get_option( 'bp_player_feedback_gallery_ids', array() );
	$ids = array_map( 'absint', is_array( $ids ) ? $ids : array() );
	$ids = array_values( array_unique( array_filter( $ids, 'wp_attachment_is_image' ) ) );

	return $ids;
}

const BP_FEEDBACK_DEFAULT_TITLE = 'What Players Say';

function bp_player_feedback_gallery_shortcode( $attributes = array() ) {
	$ids = bp_player_feedback_gallery_ids();
	if ( ! $ids ) {
		return '';
	}

	$attributes = shortcode_atts( array( 'title' => BP_FEEDBACK_DEFAULT_TITLE, 'autoplay' => '', 'interval' => 5 ), $attributes, 'bp_player_feedback_gallery' );
	$title      = trim( (string) $attributes['title'] );
	$gallery_id = wp_unique_id( 'bp-player-feedback-' );
	ob_start();
	?>
	<div class="bp-google-reviews" role="region" aria-labelledby="<?php echo esc_attr( $gallery_id ); ?>-title">
		<div class="bp-google-reviews-heading">
			<p class="bp-google-kicker">REAL PLAYER FEEDBACK</p>
			<h2 id="<?php echo esc_attr( $gallery_id ); ?>-title"><?php echo esc_html( '' === $title ? BP_FEEDBACK_DEFAULT_TITLE : $title ); ?></h2>
			<p>Messages, reviews, and memorable moments shared by players after training with Coach Bo.</p>
		</div>
		<div class="bp-gallery-slider bp-google-image-gallery" role="region" aria-label="Player feedback photo gallery" data-gallery-autoplay="<?php echo 'yes' === $attributes['autoplay'] ? 'yes' : ''; ?>" data-gallery-interval="<?php echo esc_attr( bp_gallery_autoplay_seconds( $attributes['interval'] ) ); ?>">
			<div class="bp-gallery-track" tabindex="0">
				<?php foreach ( $ids as $index => $id ) : ?>
					<?php $full = wp_get_attachment_image_url( $id, 'full' ); ?>
					<?php if ( ! $full ) { continue; } ?>
					<a class="bp-gallery-slide" href="<?php echo esc_url( $full ); ?>" target="_blank" rel="noopener" aria-label="Open player feedback image <?php echo esc_attr( $index + 1 ); ?> in a new tab">
						<?php echo wp_get_attachment_image( $id, 'large', false, array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: 'Player feedback after pickleball training with Coach Bo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="bp-gallery-controls" data-gallery-controls>
				<button type="button" class="bp-gallery-arrow" data-gallery-prev aria-label="Previous feedback images">&#8592;</button>
				<div class="bp-gallery-dots" aria-label="Choose a feedback image">
					<?php foreach ( $ids as $index => $id ) : ?>
						<button type="button" data-gallery-dot="<?php echo esc_attr( $index ); ?>" aria-label="Show feedback image <?php echo esc_attr( $index + 1 ); ?>" <?php echo 0 === $index ? 'aria-current="true"' : ''; ?>></button>
					<?php endforeach; ?>
				</div>
				<button type="button" class="bp-gallery-arrow" data-gallery-next aria-label="Next feedback images">&#8594;</button>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'bp_player_feedback_gallery', 'bp_player_feedback_gallery_shortcode' );

function bp_training_gallery_ids() {
	$ids = get_option( 'bp_training_gallery_ids', array() );
	$ids = array_map( 'absint', is_array( $ids ) ? $ids : array() );
	$ids = array_values( array_unique( array_filter( $ids, 'wp_attachment_is_image' ) ) );

	return $ids;
}

const BP_TRAINING_GALLERY_DEFAULT_TITLE = 'Pro Player Collab Gallery';

function bp_training_gallery_shortcode( $attributes = array() ) {
	$ids = bp_training_gallery_ids();
	if ( ! $ids ) {
		return '';
	}

	$attributes = shortcode_atts( array( 'title' => BP_TRAINING_GALLERY_DEFAULT_TITLE ), $attributes, 'bp_training_gallery' );
	$title      = trim( (string) $attributes['title'] );
	$gallery_id = wp_unique_id( 'bp-training-gallery-' );
	ob_start();
	?>
	<div class="bp-collab-gallery bp-training-gallery" role="region" aria-labelledby="<?php echo esc_attr( $gallery_id ); ?>-title">
		<h3 id="<?php echo esc_attr( $gallery_id ); ?>-title"><?php echo esc_html( '' === $title ? BP_TRAINING_GALLERY_DEFAULT_TITLE : $title ); ?></h3>
		<div class="bp-collab-photos">
			<?php foreach ( $ids as $index => $id ) : ?>
				<?php $full = wp_get_attachment_image_url( $id, 'full' ); ?>
				<?php if ( ! $full ) { continue; } ?>
				<button class="bp-collab-photo" type="button" data-bp-lightbox="<?php echo esc_url( $full ); ?>" aria-haspopup="dialog" aria-label="View training gallery photo <?php echo esc_attr( $index + 1 ); ?>">
					<?php echo wp_get_attachment_image( $id, 'medium_large', false, array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: 'Pickleball coaching and training with Coach Bo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'bp_training_gallery', 'bp_training_gallery_shortcode' );

function bp_activities_gallery_admin_menu() {
	add_media_page( 'Activities Gallery', 'Activities Gallery', 'upload_files', 'bp-activities-gallery', 'bp_activities_gallery_admin_page' );
	add_media_page( 'Player Feedback Gallery', 'Player Feedback Gallery', 'upload_files', 'bp-player-feedback-gallery', 'bp_player_feedback_gallery_admin_page' );
	add_media_page( BP_TRAINING_GALLERY_DEFAULT_TITLE, BP_TRAINING_GALLERY_DEFAULT_TITLE, 'upload_files', 'bp-training-gallery', 'bp_training_gallery_admin_page' );
}
add_action( 'admin_menu', 'bp_activities_gallery_admin_menu' );

function bp_activities_gallery_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'media_page_bp-activities-gallery', 'media_page_bp-player-feedback-gallery', 'media_page_bp-training-gallery' ), true ) ) {
		return;
	}

	wp_enqueue_media();
	$script = get_stylesheet_directory() . '/boopickleball-activities-admin.js';
	wp_enqueue_script( 'bp-activities-gallery-admin', get_stylesheet_directory_uri() . '/boopickleball-activities-admin.js', array( 'media-editor' ), (string) filemtime( $script ), true );
	wp_register_style( 'bp-activities-gallery-admin', false, array(), '1.0' );
	wp_enqueue_style( 'bp-activities-gallery-admin' );
	wp_add_inline_style( 'bp-activities-gallery-admin', '.bp-activities-admin-list{display:flex;flex-wrap:wrap;gap:12px;max-width:900px;margin:18px 0}.bp-activities-admin-list li{position:relative;margin:0;padding:6px;border:1px solid #dcdcde;background:#fff}.bp-activities-admin-list img{display:block;width:170px;height:125px;object-fit:cover}.bp-activities-admin-list button{display:block;margin:8px 2px 2px}' );
}
add_action( 'admin_enqueue_scripts', 'bp_activities_gallery_admin_assets' );

function bp_activities_gallery_save() {
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_die( esc_html__( 'You are not allowed to manage this gallery.', 'becca-child' ) );
	}
	check_admin_referer( 'bp_save_activities_gallery' );

	$raw = isset( $_POST['bp_activities_gallery_ids'] ) ? sanitize_text_field( wp_unslash( $_POST['bp_activities_gallery_ids'] ) ) : '';
	$ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
	$ids = array_values( array_unique( array_filter( $ids, 'wp_attachment_is_image' ) ) );
	update_option( 'bp_activities_gallery_ids', $ids, false );

	wp_safe_redirect( add_query_arg( 'updated', '1', admin_url( 'upload.php?page=bp-activities-gallery' ) ) );
	exit;
}
add_action( 'admin_post_bp_save_activities_gallery', 'bp_activities_gallery_save' );

function bp_player_feedback_gallery_save() {
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_die( esc_html__( 'You are not allowed to manage this gallery.', 'becca-child' ) );
	}
	check_admin_referer( 'bp_save_player_feedback_gallery' );

	$raw = isset( $_POST['bp_player_feedback_gallery_ids'] ) ? sanitize_text_field( wp_unslash( $_POST['bp_player_feedback_gallery_ids'] ) ) : '';
	$ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
	$ids = array_values( array_unique( array_filter( $ids, 'wp_attachment_is_image' ) ) );
	update_option( 'bp_player_feedback_gallery_ids', $ids, false );

	wp_safe_redirect( add_query_arg( 'updated', '1', admin_url( 'upload.php?page=bp-player-feedback-gallery' ) ) );
	exit;
}
add_action( 'admin_post_bp_save_player_feedback_gallery', 'bp_player_feedback_gallery_save' );

function bp_training_gallery_save() {
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_die( esc_html__( 'You are not allowed to manage this gallery.', 'becca-child' ) );
	}
	check_admin_referer( 'bp_save_training_gallery' );

	$raw = isset( $_POST['bp_training_gallery_ids'] ) ? sanitize_text_field( wp_unslash( $_POST['bp_training_gallery_ids'] ) ) : '';
	$ids = array_filter( array_map( 'absint', explode( ',', $raw ) ) );
	$ids = array_values( array_unique( array_filter( $ids, 'wp_attachment_is_image' ) ) );
	update_option( 'bp_training_gallery_ids', $ids, false );

	wp_safe_redirect( add_query_arg( 'updated', '1', admin_url( 'upload.php?page=bp-training-gallery' ) ) );
	exit;
}
add_action( 'admin_post_bp_save_training_gallery', 'bp_training_gallery_save' );

function bp_activities_gallery_admin_page() {
	if ( ! current_user_can( 'upload_files' ) ) {
		return;
	}

	$ids = bp_activities_gallery_ids();
	?>
	<div class="wrap">
		<h1>Activities Gallery</h1>
		<p>Add or upload photos, then remove any image you no longer want to show. Removing a photo here only removes it from this gallery; it stays in the Media Library.</p>
		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Activities gallery saved.</p></div>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="bp_save_activities_gallery">
			<?php wp_nonce_field( 'bp_save_activities_gallery' ); ?>
			<input type="hidden" id="bp-activities-gallery-ids" name="bp_activities_gallery_ids" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
			<p><button type="button" class="button button-primary" id="bp-activities-add-photos">Add or upload photos</button></p>
			<ul class="bp-activities-admin-list" id="bp-activities-admin-list">
				<?php foreach ( $ids as $id ) : ?>
					<li data-id="<?php echo esc_attr( $id ); ?>">
						<?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<button type="button" class="button-link-delete" data-remove-photo>Remove</button>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php submit_button( 'Save Activities Gallery' ); ?>
		</form>
	</div>
	<?php
}

function bp_player_feedback_gallery_admin_page() {
	if ( ! current_user_can( 'upload_files' ) ) {
		return;
	}

	$ids = bp_player_feedback_gallery_ids();
	?>
	<div class="wrap">
		<h1>Player Feedback Gallery</h1>
		<p>Add or upload feedback screenshots and player photos, then remove any image you no longer want to show. Removing an image here only removes it from this gallery; it stays in the Media Library.</p>
		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Player feedback gallery saved.</p></div>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="bp_save_player_feedback_gallery">
			<?php wp_nonce_field( 'bp_save_player_feedback_gallery' ); ?>
			<input type="hidden" id="bp-activities-gallery-ids" name="bp_player_feedback_gallery_ids" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
			<p><button type="button" class="button button-primary" id="bp-activities-add-photos">Add or upload photos</button></p>
			<ul class="bp-activities-admin-list" id="bp-activities-admin-list">
				<?php foreach ( $ids as $id ) : ?>
					<li data-id="<?php echo esc_attr( $id ); ?>">
						<?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<button type="button" class="button-link-delete" data-remove-photo>Remove</button>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php submit_button( 'Save Player Feedback Gallery' ); ?>
		</form>
	</div>
	<?php
}

function bp_training_gallery_admin_page() {
	if ( ! current_user_can( 'upload_files' ) ) {
		return;
	}

	$ids = bp_training_gallery_ids();
	?>
	<div class="wrap">
		<h1><?php echo esc_html( BP_TRAINING_GALLERY_DEFAULT_TITLE ); ?></h1>
		<p>Add or upload training photos, then remove any image you no longer want to show. Removing an image here only removes it from this gallery; it stays in the Media Library.</p>
		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Gallery saved.</p></div>
		<?php endif; ?>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="bp_save_training_gallery">
			<?php wp_nonce_field( 'bp_save_training_gallery' ); ?>
			<input type="hidden" id="bp-activities-gallery-ids" name="bp_training_gallery_ids" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
			<p><button type="button" class="button button-primary" id="bp-activities-add-photos">Add or upload photos</button></p>
			<ul class="bp-activities-admin-list" id="bp-activities-admin-list">
				<?php foreach ( $ids as $id ) : ?>
					<li data-id="<?php echo esc_attr( $id ); ?>">
						<?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<button type="button" class="button-link-delete" data-remove-photo>Remove</button>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php submit_button( 'Save Gallery' ); ?>
		</form>
	</div>
	<?php
}
