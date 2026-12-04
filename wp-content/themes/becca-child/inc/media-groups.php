<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const BP_MEDIA_GROUP_TAXONOMY = 'bp_media_group';

function bp_media_group_labels() {
	return array(
		'training'    => 'Training',
		'match-play'  => 'Match Play',
		'activities' => 'Activities',
		'feedback'    => 'Feedback',
	);
}

add_action(
	'init',
	static function () {
		register_taxonomy(
			BP_MEDIA_GROUP_TAXONOMY,
			'attachment',
			array(
				'label'        => 'Media groups',
				'public'       => false,
				'rewrite'      => false,
				'capabilities' => array( 'assign_terms' => 'upload_files' ),
			)
		);
	}
);

function bp_media_group_term_ids() {
	$ids = array();
	foreach ( bp_media_group_labels() as $slug => $label ) {
		$term = get_term_by( 'slug', $slug, BP_MEDIA_GROUP_TAXONOMY );
		if ( $term ) {
			$ids[ $slug ] = (int) $term->term_id;
		} else {
			$created = wp_insert_term( $label, BP_MEDIA_GROUP_TAXONOMY, array( 'slug' => $slug ) );
			$id      = is_wp_error( $created ) ? $created->get_error_data( 'term_exists' ) : $created['term_id'];
			if ( $id ) {
				$ids[ $slug ] = (int) $id;
			}
		}
	}
	return $ids;
}

function bp_media_group_supports_attachment( $attachment_id ) {
	return $attachment_id > 0 && 'attachment' === get_post_type( $attachment_id ) &&
		( wp_attachment_is( 'image', $attachment_id ) || wp_attachment_is( 'video', $attachment_id ) );
}

add_filter(
	'attachment_fields_to_edit',
	static function ( $fields, $post ) {
		if ( ! is_admin() || ! current_user_can( 'upload_files' ) || ! current_user_can( 'edit_post', $post->ID ) || ! bp_media_group_supports_attachment( $post->ID ) ) {
			return $fields;
		}

		$selected = wp_get_object_terms( $post->ID, BP_MEDIA_GROUP_TAXONOMY, array( 'fields' => 'slugs' ) );
		$selected = is_wp_error( $selected ) ? array() : $selected;
		$name     = "attachments[{$post->ID}][bp_media_group_choices]";
		$html     = '<fieldset><legend class="screen-reader-text">Media groups</legend>';
		$html    .= '<input type="hidden" name="' . esc_attr( $name . '[present]' ) . '" value="1">';
		foreach ( bp_media_group_labels() as $slug => $label ) {
			$html .= sprintf(
				'<label><input type="checkbox" name="%s" value="1"%s> %s</label><br>',
				esc_attr( $name . '[' . $slug . ']' ),
				checked( in_array( $slug, $selected, true ), true, false ),
				esc_html( $label )
			);
		}
		$fields['bp_media_group_choices'] = array(
			'label' => 'Media groups',
			'input' => 'html',
			'html'  => $html . '</fieldset>',
		);
		return $fields;
	},
	10,
	2
);

add_filter(
	'attachment_fields_to_save',
	static function ( $post, $attachment ) {
		$id      = (int) $post['ID'];
		$choices = $attachment['bp_media_group_choices'] ?? array();
		if ( empty( $choices['present'] ) || ! current_user_can( 'upload_files' ) || ! current_user_can( 'edit_post', $id ) || ! bp_media_group_supports_attachment( $id ) ) {
			return $post;
		}

		$ids = array_intersect_key( bp_media_group_term_ids(), $choices );
		wp_set_object_terms( $id, array_values( $ids ), BP_MEDIA_GROUP_TAXONOMY );
		return $post;
	},
	10,
	2
);

add_action(
	'restrict_manage_posts',
	static function ( $post_type, $which ) {
		if ( 'upload' !== get_current_screen()?->id || 'bar' !== $which ) {
			return;
		}

		$labels = bp_media_group_labels();
		$filter = get_query_var( BP_MEDIA_GROUP_TAXONOMY );
		$slug   = is_string( $filter ) ? sanitize_key( $filter ) : '';
		?>
		<label class="screen-reader-text" for="bp-media-group-list">Filter by media group</label>
		<select name="<?php echo esc_attr( BP_MEDIA_GROUP_TAXONOMY ); ?>" id="bp-media-group-list">
			<option value="">All media groups</option>
			<?php foreach ( $labels as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $slug, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	},
	10,
	2
);

add_action(
	'wp_enqueue_media',
	static function () {
		if ( ! is_admin() || ! current_user_can( 'upload_files' ) ) {
			return;
		}

		$file = '/boopickleball-media-groups.js';
		wp_enqueue_script( 'bp-media-groups', get_stylesheet_directory_uri() . $file, array( 'media-views' ), (string) filemtime( get_stylesheet_directory() . $file ), true );
		wp_localize_script(
			'bp-media-groups',
			'bpMediaGroups',
			array(
				'queryVar' => BP_MEDIA_GROUP_TAXONOMY,
				'labels'   => bp_media_group_labels(),
			)
		);
	}
);

require_once __DIR__ . '/media-groups-seed.php';
