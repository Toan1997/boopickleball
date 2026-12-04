<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_media_group_widget_files( array $settings ) {
	if ( isset( $settings['url'] ) || isset( $settings['id'] ) ) {
		return array( $settings );
	}

	$files = array();
	foreach ( $settings as $value ) {
		if ( is_array( $value ) ) {
			$files = array_merge( $files, bp_media_group_widget_files( $value ) );
		}
	}
	return $files;
}

function bp_media_group_home_files( array $elements ) {
	$mapping = array(
		'boopickleball-content-pro-drills'            => 'training',
		'boopickleball-content-plyometric'            => 'training',
		'boopickleball-content-collaboration-videos' => 'training',
		'boopickleball-content-match-videos'         => 'match-play',
		'boopickleball-content-testimonials'          => 'feedback',
	);
	$files = array();
	foreach ( $elements as $element ) {
		$group = $mapping[ $element['widgetType'] ?? '' ] ?? '';
		if ( $group ) {
			$files[ $group ] = array_merge( $files[ $group ] ?? array(), bp_media_group_widget_files( $element['settings'] ?? array() ) );
		}
		foreach ( bp_media_group_home_files( $element['elements'] ?? array() ) as $child_group => $child_files ) {
			$files[ $child_group ] = array_merge( $files[ $child_group ] ?? array(), $child_files );
		}
	}
	return $files;
}

function bp_seed_media_groups() {
	$term_ids = bp_media_group_term_ids();
	if ( count( $term_ids ) !== count( bp_media_group_labels() ) ) {
		return false;
	}

	$media = array(
		'training'   => bp_training_gallery_ids(),
		'activities' => bp_activities_gallery_ids(),
		'feedback'   => bp_player_feedback_gallery_ids(),
	);
	$home = (int) get_option( 'page_on_front' );
	$data = json_decode( get_post_meta( $home, '_elementor_data', true ) ?: '[]', true );
	foreach ( bp_media_group_home_files( is_array( $data ) ? $data : array() ) as $group => $files ) {
		foreach ( $files as $file ) {
			$id = absint( $file['id'] ?? 0 );
			if ( ! bp_media_group_supports_attachment( $id ) && is_string( $file['url'] ?? null ) ) {
				$url    = $file['url'];
				$prefix = '/wp-content/uploads/';
				if ( str_starts_with( $url, $prefix ) ) {
					$url = trailingslashit( wp_get_upload_dir()['baseurl'] ) . substr( $url, strlen( $prefix ) );
				}
				$id = attachment_url_to_postid( $url );
			}
			if ( bp_media_group_supports_attachment( $id ) ) {
				$media[ $group ][] = $id;
			}
		}
	}

	foreach ( $media as $group => $ids ) {
		foreach ( array_unique( $ids ) as $id ) {
			$assigned = wp_set_object_terms( $id, $term_ids[ $group ], BP_MEDIA_GROUP_TAXONOMY, true );
			if ( is_wp_error( $assigned ) ) {
				return false;
			}
		}
	}
	return true;
}

function bp_maybe_seed_media_groups() {
	if ( is_admin() && current_user_can( 'manage_options' ) && ! get_option( 'bp_media_groups_seeded' ) && bp_seed_media_groups() ) {
		update_option( 'bp_media_groups_seeded', true, false );
	}
}
add_action( 'load-upload.php', 'bp_maybe_seed_media_groups' );
add_action( 'wp_enqueue_media', 'bp_maybe_seed_media_groups' );
