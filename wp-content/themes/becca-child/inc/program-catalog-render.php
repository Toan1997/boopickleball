<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_program_home_rate( $key, array $program, array $packages ) {
	$price = 'private' === $key ? bp_program_private_rate( $packages ) : $program['price'];
	$rate  = bp_program_price_vnd( $price );
	if ( '' === $rate ) {
		return '';
	}
	return ( 'private' === $key ? 'From ' : '' ) . $rate . ( '' !== $program['unit'] ? ' / ' . $program['unit'] : '' );
}

function bp_program_benefits_html( $benefits ) {
	$html = '';
	foreach ( preg_split( '/\R/', $benefits, -1, PREG_SPLIT_NO_EMPTY ) as $line ) {
		$html .= '<li>' . esc_html( $line ) . '</li>';
	}
	return $html;
}

function bp_program_button_html( $url, $label, $class ) {
	return $url && $label ? sprintf( '<a class="%s" href="%s">%s</a>', esc_attr( $class ), esc_url( $url ), esc_html( $label ) ) : '';
}

add_shortcode(
	'bp_catalog_button',
	static function ( $attributes ) {
		$key = sanitize_key( $attributes['program'] ?? '' );
		$program = bp_program_catalog()['programs'][ $key ] ?? null;
		if ( ! $program ) {
			return '';
		}
		$url = $program['card_url'] ?: boopickleball_page_url( $key, '', 'contact' );
		$button = bp_program_button_html( $url, $program['card_label'], 'bp-action' );
		return $button ? '<div class="bp-actions">' . $button . '</div>' : '';
	}
);

function bp_program_text_html( $text ) {
	return strtr( esc_html( $text ), array( '[' => '&#91;', ']' => '&#93;' ) );
}

function bp_program_home_columns( array $columns, array $catalog ) {
	$mapping = array( '2798147c' => 'private', '08e2c623' => 'intro', '45c6c1c2' => 'camp' );
	$cards   = array();
	$other   = array();
	foreach ( $columns as $column ) {
		$key = $mapping[ $column['id'] ] ?? '';
		if ( ! isset( $catalog['programs'][ $key ] ) ) {
			$other[] = $column;
			continue;
		}
		$cards[ $key ] = $column;
	}

	$result = array();
	foreach ( bp_program_sorted( $catalog['programs'] ) as $key => $program ) {
		if ( empty( $program['visible'] ) || ! isset( $cards[ $key ] ) ) {
			continue;
		}

		$column   = $cards[ $key ];
		$rate     = bp_program_home_rate( $key, $program, $catalog['packages'] );
		$image    = (int) $program['image'];
		$settings = array(
			array( 'image' => array( 'id' => $image, 'url' => wp_get_attachment_image_url( $image, 'full' ) ?: '' ) ),
			array( 'title' => bp_program_text_html( $program['title'] ) ),
			array( 'editor' => wpautop( bp_program_text_html( $program['description'] ) ) ),
			array( 'editor' => $rate ? '<p><strong>' . bp_program_text_html( $rate ) . '</strong></p>' : '' ),
			array( 'shortcode' => '[bp_catalog_button program="' . $key . '"]' ),
		);
		$settings_by_id = array_combine( bp_program_home_widget_ids()[ $key ], $settings );
		foreach ( $column['elements'] as &$widget ) {
			if ( isset( $settings_by_id[ $widget['id'] ] ) ) {
				$widget['settings'] = $settings_by_id[ $widget['id'] ] + ( $widget['settings'] ?? array() );
			}
		}
		unset( $widget );
		$result[] = $column;
	}
	return array_merge( $result, $other );
}

function bp_program_replace_html( $html, $pattern, $replacement ) {
	return preg_replace_callback( $pattern, static fn() => $replacement, $html, 1 );
}

function bp_program_detail_widgets( array $element, array $program ) {
	$id   = $element['id'];
	$rate = bp_program_price_vnd( $program['price'] );
	$html = $element['settings']['html'] ?? '';

	switch ( $id ) {
		case 'b157051f':
		case 'ad0e26bf':
			$element['settings']['title'] = bp_program_text_html( $program['detail_title'] );
			break;
		case '014d77b7':
			$html = '<dl class="bp-detail-facts">';
			foreach ( array( 'Duration' => $program['duration'], 'Format' => $program['format'], 'Rate' => $rate ) as $label => $value ) {
				if ( '' !== $value ) {
					$html .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd></div>';
				}
			}
			$element['settings']['html'] = $html . '</dl>';
			break;
		case 'c3c1da11':
			$element['settings']['html'] = '<article class="bp-detail-rate">'
				. '<h3>' . esc_html( $program['detail_label'] ) . '</h3>'
				. '<p class="bp-rate-amount">' . esc_html( $rate ) . '</p>'
				. '<p class="bp-rate-unit">' . esc_html( $program['detail_note'] ) . '</p>'
				. '<ul>' . bp_program_benefits_html( $program['benefits'] ) . '</ul>'
				. '<div class="bp-actions">' . bp_program_button_html( $program['booking_url'], $program['booking_label'], 'bp-action' ) . '</div></article>';
			break;
		case '0810020b':
			$note = implode( ' · ', array_filter( array( $program['detail_note'], $program['duration'] ), 'strlen' ) );
			$html = bp_program_replace_html( $html, '~<p class="bp-camp-price">.*?</p>~s', '<p class="bp-camp-price">' . esc_html( $rate ) . '</p>' );
			$html = bp_program_replace_html( $html, '~<p class="bp-camp-subrate">.*?</p>~s', '<p class="bp-camp-subrate">' . esc_html( $note ) . '</p>' );
			$button = bp_program_button_html( $program['booking_url'], $program['booking_label'], 'bp-pill-cta' );
			$element['settings']['html'] = bp_program_replace_html( $html, '~<div class="bp-camp-cta-wrap">.*?</div>~s', '<div class="bp-camp-cta-wrap">' . $button . '</div>' );
			break;
		case '48d7b2d8':
			$html = preg_replace_callback(
				'~(<ul\b[^>]*>).*?(</ul>)~s',
				static fn( $matches ) => $matches[1] . bp_program_benefits_html( $program['benefits'] ) . $matches[2],
				$html,
				1
			);
			$element['settings']['html'] = $html;
			break;
	}
	return $element;
}

function bp_program_render_elements( array $elements, $key, array $catalog ) {
	$result = array();
	foreach ( $elements as $element ) {
		if ( 'home' === $key && '3d6124a0' === $element['id'] ) {
			$element['elements'] = bp_program_home_columns( $element['elements'], $catalog );
			if ( ! $element['elements'] ) {
				continue;
			}
		} elseif ( 'home' === $key && 'f98d7276' === $element['id'] ) {
			$program = $catalog['programs']['private'];
			$rate    = bp_program_home_rate( 'private', $program, $catalog['packages'] );
			$duration = preg_replace( '/^(\d+)-minute session$/', '$1 min per lesson', $program['duration'] );
			$title   = preg_replace( '/\s+\([^()]*\)$/', '', $program['title'] );
			$parts   = array_filter( array( $duration, $rate ), 'strlen' );
			$element['settings']['editor'] = '<p><strong>' . bp_program_text_html( $title ) . '</strong>'
				. ( $parts ? ' · ' . bp_program_text_html( implode( ' · ', $parts ) ) : '' ) . '</p>';
		} elseif ( 'home' !== $key ) {
			$element = bp_program_detail_widgets( $element, $catalog['programs'][ $key ] );
		}
		if ( ! empty( $element['elements'] ) ) {
			$element['elements'] = bp_program_render_elements( $element['elements'], $key, $catalog );
		}
		$result[] = $element;
	}
	return $result;
}

add_filter(
	'elementor/frontend/builder_content_data',
	static function ( $elements, $post_id ) {
		$key = get_post_meta( $post_id, '_boopickleball_page_key', true );
		if ( ! is_array( $elements ) || ! in_array( $key, array( 'home', 'intro', 'camp' ), true ) ) {
			return $elements;
		}
		$catalog = bp_program_catalog();
		return empty( $catalog['programs'] ) ? $elements : bp_program_render_elements( $elements, $key, $catalog );
	},
	10,
	2
);

function bp_program_private_cards( array $packages ) {
	ob_start();
	?>
	<div class="bp-pv-package-grid">
		<?php foreach ( bp_program_sorted( $packages ) as $package ) : ?>
			<?php if ( ! $package['visible'] || '' === $package['title'] ) { continue; } ?>
			<article class="bp-pv-package bp-pv-package-<?php echo esc_attr( $package['variant'] ); ?>">
				<?php if ( $package['badge'] ) : ?><span class="bp-pv-package-tag"><?php echo esc_html( $package['badge'] ); ?></span><?php endif; ?>
				<?php if ( $package['image'] ) : ?>
					<?php echo wp_get_attachment_image( $package['image'], 'medium_large', false, array( 'class' => 'bp-pv-package-image', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
				<h3><?php echo esc_html( $package['title'] ); ?></h3>
				<?php if ( $package['duration'] ) : ?><h4><?php echo esc_html( $package['duration'] ); ?></h4><?php endif; ?>
				<p class="bp-pv-package-description"><?php echo esc_html( $package['description'] ); ?></p>
				<p class="bp-pv-price"><?php echo esc_html( bp_program_price_vnd( $package['price'] ) ); ?></p>
				<p class="bp-pv-price-note"><?php echo esc_html( $package['price_note'] ); ?></p>
				<?php echo bp_program_button_html( $package['booking_url'], $package['booking_label'], 'bp-pv-button' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $package['benefits'] ) : ?>
					<ul><?php echo bp_program_benefits_html( $package['benefits'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></ul>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>
	<?php if ( '' === bp_program_private_rate( $packages ) && ! array_filter( $packages, static fn( $package ) => $package['visible'] && $package['title'] ) ) : ?>
		<p class="bp-pv-package-footnote"><a href="#booking">Contact Coach Bo for available packages.</a></p>
	<?php endif; ?>
	<?php
	return ob_get_clean();
}
