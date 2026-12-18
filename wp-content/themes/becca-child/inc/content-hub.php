<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_content_hub_page_groups() {
	return array(
		'Core Pages'       => array(
			'home'   => 'Home',
			'guides' => 'Guides',
		),
		'Coaching Pages'   => array(
			'private' => 'Private Coaching',
			'intro'   => 'Introduction to Pickleball',
			'camp'    => '3-Day Pickleball Camp',
		),
		'Guide Articles'   => array(
			'guide-drills' => 'Pickleball Kitchen Control Drill',
			'guide-courts' => 'Where to Play Pickleball in Da Nang',
		) + array_map( static fn( $article ) => $article['title'], bp_guide_content_articles() ),
	);
}

function bp_content_hub_page_card( $key, $label ) {
	$page_id = function_exists( 'boopickleball_page_id' ) ? boopickleball_page_id( $key ) : 0;
	$page    = $page_id ? get_post( $page_id ) : null;
	$status  = $page instanceof WP_Post ? get_post_status( $page ) : '';
	$edit    = $page instanceof WP_Post && current_user_can( 'edit_post', $page_id ) ? get_edit_post_link( $page_id, 'raw' ) : '';
	$builder = $edit && did_action( 'elementor/loaded' ) ? admin_url( 'post.php?post=' . $page_id . '&action=elementor' ) : $edit;
	$view    = 'publish' === $status ? get_permalink( $page_id ) : '';
	$checks  = $page instanceof WP_Post ? bp_content_hub_page_checks( $page_id ) : array();
	$ready   = count( array_filter( $checks ) );
	?>
	<article class="bp-content-hub-card">
		<div class="bp-content-hub-card-head">
			<h3><?php echo esc_html( $label ); ?></h3>
			<span class="bp-content-hub-status bp-content-hub-status-<?php echo esc_attr( $status ?: 'missing' ); ?>">
				<?php echo esc_html( $status ? ucfirst( $status ) : 'Page not found' ); ?>
			</span>
		</div>
		<?php if ( $page instanceof WP_Post ) : ?>
			<p class="description">Page title: <?php echo esc_html( get_the_title( $page ) ); ?></p>
			<div class="bp-content-hub-checks" aria-label="Content readiness">
				<strong><?php echo esc_html( sprintf( 'Content ready: %1$d/%2$d checks', $ready, count( $checks ) ) ); ?></strong>
				<ul>
					<?php foreach ( $checks as $name => $complete ) : ?>
						<li class="<?php echo $complete ? 'is-complete' : 'needs-attention'; ?>">
							<span aria-hidden="true"><?php echo $complete ? '✓' : '!'; ?></span>
							<?php echo esc_html( $name ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="bp-content-hub-actions">
				<?php if ( $builder ) : ?>
					<a class="button button-primary" href="<?php echo esc_url( $builder ); ?>">Edit with Elementor</a>
				<?php endif; ?>
				<?php if ( $edit ) : ?>
					<a class="button" href="<?php echo esc_url( $edit ); ?>">Page settings</a>
				<?php endif; ?>
				<?php if ( $view ) : ?>
					<a class="button button-link" href="<?php echo esc_url( $view ); ?>" target="_blank" rel="noopener noreferrer">View page</a>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<p class="description">This page key is not present in the current site database.</p>
		<?php endif; ?>
	</article>
	<?php
}

function bp_content_hub_page_checks( $page_id ) {
	$image_id = get_post_thumbnail_id( $page_id );
	return array(
		'SEO title'       => '' !== trim( (string) get_post_meta( $page_id, '_boopickleball_seo_title', true ) ),
		'SEO description' => '' !== trim( (string) get_post_meta( $page_id, '_boopickleball_seo_description', true ) ),
		'Featured image'  => (bool) $image_id,
		'Image alt text'  => $image_id && '' !== trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ),
	);
}

function bp_content_hub_readiness() {
	$pages = array();
	foreach ( bp_content_hub_page_groups() as $group ) {
		foreach ( $group as $key => $label ) {
			$page_id = function_exists( 'boopickleball_page_id' ) ? boopickleball_page_id( $key ) : 0;
			if ( $page_id && get_post( $page_id ) instanceof WP_Post ) {
				$pages[ $page_id ] = array(
					'key'    => $key,
					'label'  => $label,
					'checks' => bp_content_hub_page_checks( $page_id ),
				);
			}
		}
	}

	$ready_pages = 0;
	$issues      = array();
	$issue_names = array(
		'SEO title'       => array( 'Add SEO title', 'page' ),
		'SEO description' => array( 'Add SEO description', 'page' ),
		'Featured image'  => array( 'Choose featured image', 'page' ),
		'Image alt text'  => array( 'Add image alt text', 'image' ),
	);
	foreach ( $pages as $page_id => $page_data ) {
		if ( count( array_filter( $page_data['checks'] ) ) === count( $page_data['checks'] ) ) {
			++$ready_pages;
			continue;
		}
		foreach ( $page_data['checks'] as $name => $complete ) {
			if ( $complete ) {
				continue;
			}
			$target = 'page' === $issue_names[ $name ][1] ? $page_id : get_post_thumbnail_id( $page_id );
			if ( ! $target || ! current_user_can( 'edit_post', $target ) ) {
				continue;
			}
			$issues[] = array(
				'page'   => get_the_title( $page_id ),
				'issue'  => $issue_names[ $name ][0],
				'target' => 'page' === $issue_names[ $name ][1]
					? get_edit_post_link( $page_id, 'raw' )
					: admin_url( 'post.php?post=' . $target . '&action=edit' ),
			);
		}
	}

	return array(
		'total'        => count( $pages ),
		'ready'        => $ready_pages,
		'attention'    => count( $pages ) - $ready_pages,
		'issue_count'  => count( $issues ),
		'issues'       => $issues,
	);
}

function bp_content_hub_render_readiness() {
	$summary = bp_content_hub_readiness();
	?>
	<section class="bp-content-hub-readiness" aria-labelledby="bp-content-hub-readiness-title">
		<h2 id="bp-content-hub-readiness-title">Content readiness</h2>
		<div class="bp-content-hub-summary">
			<div><strong><?php echo esc_html( number_format_i18n( $summary['ready'] ) ); ?></strong><span>Pages ready</span></div>
			<div><strong><?php echo esc_html( number_format_i18n( $summary['attention'] ) ); ?></strong><span>Pages to review</span></div>
			<div><strong><?php echo esc_html( number_format_i18n( $summary['issue_count'] ) ); ?></strong><span>Items to fix</span></div>
		</div>
		<?php if ( $summary['issues'] ) : ?>
			<h3>Recommended next steps</h3>
			<ul class="bp-content-hub-issues">
				<?php foreach ( $summary['issues'] as $issue ) : ?>
					<li>
						<span><strong><?php echo esc_html( $issue['page'] ); ?></strong><span><?php echo esc_html( $issue['issue'] ); ?></span></span>
						<a class="button" href="<?php echo esc_url( $issue['target'] ); ?>">Open</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="bp-content-hub-all-ready">All tracked pages pass the current checks.</p>
		<?php endif; ?>
	</section>
	<?php
}

function bp_content_hub_seo_metabox( $page ) {
	wp_nonce_field( 'bp_content_hub_save_seo_' . $page->ID, 'bp_content_hub_seo_nonce' );
	$title       = get_post_meta( $page->ID, '_boopickleball_seo_title', true );
	$description = get_post_meta( $page->ID, '_boopickleball_seo_description', true );
	?>
	<p>These values supply the page’s search description and social sharing title. Leave the title blank to use the WordPress page title. A guide may use its card summary when the description is blank.</p>
	<p>
		<label for="bp-content-hub-seo-title-input"><strong>SEO title</strong></label><br>
		<input class="large-text" type="text" id="bp-content-hub-seo-title-input" name="bp_content_hub_seo_title" maxlength="70" value="<?php echo esc_attr( $title ); ?>">
	</p>
	<p>
		<label for="bp-content-hub-seo-description"><strong>Meta description</strong></label><br>
		<textarea class="large-text" id="bp-content-hub-seo-description" name="bp_content_hub_seo_description" rows="3" maxlength="180"><?php echo esc_textarea( $description ); ?></textarea>
		<span class="description">Keep it clear and concise; search engines may shorten longer descriptions.</span>
	</p>
	<?php
}

add_action(
	'add_meta_boxes_page',
	static function ( $page ) {
		if ( '' !== get_post_meta( $page->ID, '_boopickleball_page_key', true ) || bp_guide_card_settings( $page->ID )['topic'] ) {
			add_meta_box( 'bp-content-hub-seo', 'Search & Social Preview', 'bp_content_hub_seo_metabox', 'page', 'normal', 'default' );
		}
	}
);

add_action(
	'save_post_page',
	static function ( $post_id, $page ) {
		$nonce = isset( $_POST['bp_content_hub_seo_nonce'] ) && is_string( $_POST['bp_content_hub_seo_nonce'] )
			? sanitize_text_field( wp_unslash( $_POST['bp_content_hub_seo_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'bp_content_hub_save_seo_' . $post_id )
			|| wp_is_post_autosave( $post_id )
			|| wp_is_post_revision( $post_id )
			|| ! current_user_can( 'edit_post', $post_id )
			|| ( '' === get_post_meta( $post_id, '_boopickleball_page_key', true ) && ! bp_guide_card_settings( $post_id )['topic'] ) ) {
			return;
		}

		$fields = array(
			'_boopickleball_seo_title'       => 'bp_content_hub_seo_title',
			'_boopickleball_seo_description' => 'bp_content_hub_seo_description',
		);
		foreach ( $fields as $meta_key => $input_key ) {
			$value = isset( $_POST[ $input_key ] ) && is_string( $_POST[ $input_key ] )
				? sanitize_textarea_field( wp_unslash( $_POST[ $input_key ] ) ) : '';
			if ( '' === $value ) {
				delete_post_meta( $post_id, $meta_key );
			} else {
				update_post_meta( $post_id, $meta_key, $value );
			}
		}
	},
	10,
	2
);

function bp_content_hub_gallery_card( $title, $description, $page, $option ) {
	$ids   = get_option( $option, array() );
	$count = is_array( $ids ) ? count( $ids ) : 0;
	?>
	<article class="bp-content-hub-card">
		<div class="bp-content-hub-card-head">
			<h3><?php echo esc_html( $title ); ?></h3>
			<span class="bp-content-hub-status"><?php echo esc_html( sprintf( _n( '%s image', '%s images', $count, 'becca-child' ), number_format_i18n( $count ) ) ); ?></span>
		</div>
		<p class="description"><?php echo esc_html( $description ); ?></p>
		<div class="bp-content-hub-actions">
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'upload.php?page=' . $page ) ); ?>">Manage gallery</a>
			<a class="button" href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>">Media Library</a>
		</div>
	</article>
	<?php
}

function bp_content_hub_admin_menu() {
	add_menu_page(
		'Boopickleball Content',
		'Boopickleball Content',
		'edit_pages',
		'bp-content-hub',
		'bp_content_hub_render',
		'dashicons-edit-page',
		58
	);
}
add_action( 'admin_menu', 'bp_content_hub_admin_menu', 30 );

function bp_content_hub_admin_assets( $hook ) {
	if ( 'toplevel_page_bp-content-hub' !== $hook ) {
		return;
	}
	wp_register_style( 'bp-content-hub', false, array(), '1.0' );
	wp_enqueue_style( 'bp-content-hub' );
	wp_add_inline_style(
		'bp-content-hub',
		'.bp-content-hub-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:14px;max-width:1200px}.bp-content-hub-card{padding:18px 20px;background:#fff;border:1px solid #dcdcde;border-radius:8px}.bp-content-hub-card h3{margin:0;font-size:15px}.bp-content-hub-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px}.bp-content-hub-status{display:inline-block;padding:4px 9px;border-radius:999px;background:#f0f0f1;color:#50575e;font-size:12px;white-space:nowrap}.bp-content-hub-status-publish,.bp-content-hub-checks .is-complete{background:#edfaef;color:#146c2e}.bp-content-hub-status-draft,.bp-content-hub-status-pending{background:#fcf0d7;color:#7a4b00}.bp-content-hub-status-trash,.bp-content-hub-status-missing,.bp-content-hub-checks .needs-attention{background:#fbeaea;color:#8b2424}.bp-content-hub-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}.bp-content-hub-card .description{margin:10px 0 0}.bp-content-hub-section{margin:26px 0 12px}.bp-content-hub-note{max-width:1200px;margin:8px 0 20px}.bp-content-hub-checks{margin-top:12px;padding-top:10px;border-top:1px solid #dcdcde}.bp-content-hub-checks ul{display:flex;flex-wrap:wrap;gap:6px 12px;margin:8px 0 0}.bp-content-hub-checks li{display:flex;align-items:center;gap:4px;padding:3px 7px;border-radius:4px;font-size:12px}.bp-content-hub-readiness{max-width:1200px;margin:20px 0 30px;padding:20px;background:#fff;border:1px solid #dcdcde;border-radius:8px}.bp-content-hub-readiness>h2{margin:0 0 14px}.bp-content-hub-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px}.bp-content-hub-summary>div{display:flex;flex-direction:column;gap:3px;padding:14px;background:#f6f7f7;border-radius:6px}.bp-content-hub-summary strong{font-size:22px;line-height:1.2}.bp-content-hub-summary span{color:#50575e}.bp-content-hub-readiness h3{margin:18px 0 8px}.bp-content-hub-issues{margin:0}.bp-content-hub-issues li{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid #dcdcde}.bp-content-hub-issues li>span,.bp-content-hub-issues li>span span{display:block}.bp-content-hub-issues li>span span{color:#646970;font-size:12px}.bp-content-hub-all-ready{margin:14px 0 0;padding:12px;background:#edfaef;color:#146c2e;border-radius:5px}'
	);
}
add_action( 'admin_enqueue_scripts', 'bp_content_hub_admin_assets' );

function bp_content_hub_render() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'becca-child' ) );
	}
	?>
	<div class="wrap bp-content-hub">
		<h1>Boopickleball Content</h1>
		<p class="bp-content-hub-note">Choose a section to edit. Page content opens in Elementor; gallery links open the existing image manager. This dashboard does not change the public page layout.</p>
		<?php bp_content_hub_render_readiness(); ?>

		<?php foreach ( bp_content_hub_page_groups() as $group => $pages ) : ?>
			<h2 class="bp-content-hub-section"><?php echo esc_html( $group ); ?></h2>
			<div class="bp-content-hub-grid">
				<?php foreach ( $pages as $key => $label ) : ?>
					<?php bp_content_hub_page_card( $key, $label ); ?>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>

		<?php if ( current_user_can( 'upload_files' ) ) : ?>
			<h2 class="bp-content-hub-section">Photo Galleries</h2>
			<div class="bp-content-hub-grid">
				<?php bp_content_hub_gallery_card( 'Activities', 'Add, remove, and reorder photos used in the Activities gallery.', 'bp-activities-gallery', 'bp_activities_gallery_ids' ); ?>
				<?php bp_content_hub_gallery_card( 'Player Feedback', 'Manage review screenshots and player photos shown in the feedback gallery.', 'bp-player-feedback-gallery', 'bp_player_feedback_gallery_ids' ); ?>
				<?php bp_content_hub_gallery_card( 'Pro Player Collab Gallery', 'Manage the photos shown in the Pro Player Collab Gallery.', 'bp-training-gallery', 'bp_training_gallery_ids' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( current_user_can( 'manage_options' ) ) : ?>
			<h2 class="bp-content-hub-section">Site Settings</h2>
			<div class="bp-content-hub-grid">
				<article class="bp-content-hub-card">
					<div class="bp-content-hub-card-head"><h3>Programs &amp; Pricing</h3><span class="bp-content-hub-status">Programs and packages</span></div>
					<p class="description">Edit program details, packages, prices, images, and booking links.</p>
					<div class="bp-content-hub-actions"><a class="button button-primary" href="<?php echo esc_url( admin_url( 'options-general.php?page=bp-programs' ) ); ?>">Manage programs</a></div>
				</article>
				<article class="bp-content-hub-card">
					<div class="bp-content-hub-card-head"><h3>Contact Details</h3><span class="bp-content-hub-status">WhatsApp, Facebook, email</span></div>
					<p class="description">Update the contact destinations used by buttons across the website.</p>
					<div class="bp-content-hub-actions"><a class="button button-primary" href="<?php echo esc_url( admin_url( 'options-general.php?page=bp-contact' ) ); ?>">Manage contact details</a></div>
				</article>
			</div>
		<?php endif; ?>

		<h2 class="bp-content-hub-section">WordPress</h2>
		<div class="bp-content-hub-grid">
			<article class="bp-content-hub-card">
				<div class="bp-content-hub-card-head"><h3>All Pages</h3><span class="bp-content-hub-status">Pages and policies</span></div>
				<p class="description">Browse every page, including policy pages and guide articles.</p>
				<div class="bp-content-hub-actions"><a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">Open Pages</a></div>
			</article>
			<?php if ( current_user_can( 'upload_files' ) ) : ?>
				<article class="bp-content-hub-card">
					<div class="bp-content-hub-card-head"><h3>Media Library</h3><span class="bp-content-hub-status">Images and videos</span></div>
					<p class="description">Upload new media or update titles, alt text, and media groups.</p>
					<div class="bp-content-hub-actions"><a class="button" href="<?php echo esc_url( admin_url( 'upload.php' ) ); ?>">Open Media Library</a></div>
				</article>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
