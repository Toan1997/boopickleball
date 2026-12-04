<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'add_meta_boxes_page',
	static function ( $page ) {
		if ( bp_guide_card_supported_page( $page ) ) {
			add_meta_box( 'bp-guide-card', 'Guides Library', 'bp_guide_card_metabox', 'page', 'normal', 'high' );
		}
	}
);

function bp_guide_card_metabox( WP_Post $page ) {
	$card = bp_guide_card_settings( $page->ID );
	wp_nonce_field( 'bp-save-guide-card-' . $page->ID, 'bp_guide_card_nonce' );
	?>
	<p>Choose a topic to list this page on Guides after publishing. The card uses the page title.</p>
	<p>
		<label for="bp-guide-topic"><strong>Guide topic</strong></label><br>
		<select name="bp_guide_card[topic]" id="bp-guide-topic">
			<option value="">Do not list in Guides</option>
			<?php foreach ( bp_guide_topics() as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $key, $card['topic'] ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="bp-guide-summary"><strong>Card summary</strong></label><br>
		<textarea id="bp-guide-summary" name="bp_guide_card[summary]" rows="3" class="large-text"><?php echo esc_textarea( $card['summary'] ); ?></textarea>
	</p>
	<div data-bp-guide-cover>
		<strong>Card cover</strong>
		<p data-bp-guide-cover-preview>
			<?php echo wp_get_attachment_image( $card['cover'], 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</p>
		<input type="hidden" name="bp_guide_card[cover]" value="<?php echo esc_attr( $card['cover'] ); ?>">
		<button type="button" class="button" data-bp-guide-cover-select>Choose Cover</button>
		<button type="button" class="button-link" data-bp-guide-cover-remove <?php echo $card['cover'] ? '' : 'hidden'; ?>>Use Featured Image</button>
		<p class="description">The card uses the page’s Featured Image by default.</p>
	</div>
	<p>
		<label><input type="checkbox" name="bp_guide_card[pinned]" value="1" <?php checked( $card['pinned'] ); ?>> Pin to top of Guides</label>
	</p>
	<?php
}

add_action(
	'save_post_page',
	static function ( $post_id, $page ) {
		$nonce = isset( $_POST['bp_guide_card_nonce'] ) && is_string( $_POST['bp_guide_card_nonce'] )
			? sanitize_text_field( wp_unslash( $_POST['bp_guide_card_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'bp-save-guide-card-' . $post_id )
			|| wp_is_post_autosave( $post_id )
			|| wp_is_post_revision( $post_id )
			|| ! current_user_can( 'edit_post', $post_id )
			|| ! bp_guide_card_supported_page( $page ) ) {
			return;
		}

		$input = isset( $_POST['bp_guide_card'] ) && is_array( $_POST['bp_guide_card'] ) ? wp_unslash( $_POST['bp_guide_card'] ) : array();
		$card  = bp_sanitize_guide_card( $input );
		if ( $card !== bp_guide_card_settings( $post_id ) ) {
			update_post_meta( $post_id, '_bp_guide_card', wp_slash( $card ) );
		}
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		$screen = get_current_screen();
		if ( 'page' !== ( $screen->post_type ?? '' ) || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$page = get_post();
		if ( $page instanceof WP_Post && ! bp_guide_card_supported_page( $page ) ) {
			return;
		}
		wp_enqueue_media();
		$file = '/boopickleball-guide-editor.js';
		wp_enqueue_script( 'bp-guide-editor', get_stylesheet_directory_uri() . $file, array( 'media-views', 'wp-data' ), (string) filemtime( get_stylesheet_directory() . $file ), true );
	}
);
