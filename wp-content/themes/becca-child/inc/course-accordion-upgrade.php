<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_course_accordion_children( DOMNode $node ) {
	$elements = array();
	foreach ( $node->childNodes as $child ) {
		if ( $child instanceof DOMElement ) {
			$elements[] = $child;
		} elseif ( ! ( $child instanceof DOMText ) || '' !== trim( $child->textContent ) ) {
			return array();
		}
	}
	return $elements;
}

function bp_course_accordion_extract_items( $html, $layout ) {
	$class = 'camp' === $layout ? 'bp-camp-accordion' : 'bp-detail-faq';
	if ( ! str_contains( $html, $class ) || ! class_exists( 'DOMDocument' ) ) {
		return array();
	}

	$document = new DOMDocument();
	$loaded   = $document->loadHTML( '<!doctype html><html><head><meta charset="UTF-8"></head><body>' . $html . '</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
	$body     = $loaded ? $document->getElementsByTagName( 'body' )->item( 0 ) : null;
	$roots    = $body ? bp_course_accordion_children( $body ) : array();
	$classes  = preg_split( '/\s+/', trim( ( $roots[0] ?? null )?->getAttribute( 'class' ) ?? '' ) );
	sort( $classes );
	$expected = 'camp' === $layout ? array( $class ) : array( $class, 'bp-library' );
	if ( 1 !== count( $roots ) || 'div' !== $roots[0]->tagName || $classes !== $expected || 1 !== $roots[0]->attributes->length ) {
		return array();
	}

	$items = array();
	foreach ( bp_course_accordion_children( $roots[0] ) as $index => $entry ) {
		$children = bp_course_accordion_children( $entry );
		$attributes = $entry->attributes->length - (int) $entry->hasAttribute( 'open' );
		$standard   = 'camp' === $layout ? 0 === $attributes : 1 === $attributes && 'bp-library-item' === $entry->getAttribute( 'class' );
		if ( 'details' !== $entry->tagName || ! $standard || 2 !== count( $children ) || 'summary' !== $children[0]->tagName || 'div' !== $children[1]->tagName || $children[0]->hasAttributes() || $children[0]->childElementCount || $children[1]->hasAttributes() ) {
			return array();
		}

		$content = '';
		foreach ( $children[1]->childNodes as $child ) {
			$content .= $document->saveHTML( $child );
		}
		$title = trim( $children[0]->textContent );
		if ( '' === $title || '' === trim( $content ) ) {
			return array();
		}
		$items[] = array(
			'_id'             => sprintf( 'bpa%04d', $index + 1 ),
			'item_title'      => $title,
			'item_content'    => $content,
			'open_by_default' => $entry->hasAttribute( 'open' ) ? 'yes' : '',
		);
	}
	return $items;
}

function bp_course_accordion_convert_widgets( array &$elements, $layout ) {
	$changed = false;
	foreach ( $elements as &$element ) {
		if ( 'html' === ( $element['widgetType'] ?? '' ) ) {
			$items = bp_course_accordion_extract_items( $element['settings']['html'] ?? '', $layout );
			if ( $items ) {
				$element['widgetType']         = 'boopickleball-course-accordion';
				$element['settings']['layout'] = $layout;
				$element['settings']['items']  = $items;
				unset( $element['settings']['html'] );
				$changed = true;
			}
		}
		if ( ! empty( $element['elements'] ) && bp_course_accordion_convert_widgets( $element['elements'], $layout ) ) {
			$changed = true;
		}
	}
	return $changed;
}

function bp_upgrade_course_accordion( $post_id, $main_id = 0 ) {
	$layouts = array( 'intro' => 'lesson', 'camp' => 'camp' );
	$key     = get_post_meta( $main_id ?: $post_id, '_boopickleball_page_key', true );
	if ( ! isset( $layouts[ $key ] ) ) {
		return false;
	}

	$original = get_post_meta( $post_id, '_elementor_data', true );
	$elements = json_decode( $original, true );
	if ( ! is_array( $elements ) || ! bp_course_accordion_convert_widgets( $elements, $layouts[ $key ] ) ) {
		return false;
	}
	$encoded = wp_json_encode( $elements );
	if ( false === $encoded || ! update_post_meta( $post_id, '_elementor_data', wp_slash( $encoded ), $original ) ) {
		return false;
	}
	delete_post_meta( $post_id, '_elementor_element_cache' );
	return true;
}

add_action(
	'elementor/document/before_get_config',
	static function ( $document ) {
		$main_id = $document->get_main_id();
		if ( current_user_can( 'edit_post', $main_id ) ) {
			bp_upgrade_course_accordion( $document->get_post()->ID, $main_id );
		}
	}
);
