<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_program_catalog_fields( $key ) {
	$common = array(
		'title'       => array( 'Card title', 'text' ),
		'description' => array( 'Card description', 'textarea' ),
		'image'       => array( 'Card image', 'media' ),
		'visible'     => array( 'Show on homepage', 'checkbox' ),
		'order'       => array( 'Display order', 'number' ),
	);
	if ( 'package' === $key ) {
		$common['title'][0] = 'Package name';
		$common['visible'][0] = 'Show this package';
		return $common + array(
			'price'         => array( 'Price (VND)', 'number' ),
			'price_note'    => array( 'Alternate price or note', 'text' ),
			'duration'      => array( 'Lesson count or duration', 'text' ),
			'badge'         => array( 'Badge', 'text' ),
			'booking_label' => array( 'Booking button label', 'text' ),
			'booking_url'   => array( 'Booking link', 'url' ),
			'benefits'      => array( 'Benefits (one per line)', 'textarea' ),
		);
	}

	$fields = $common + array(
		'detail_title' => array( 'Detail page heading', 'text' ),
		'duration'     => array( 'Duration label', 'text' ),
		'unit'         => array( 'Homepage price unit', 'text' ),
		'card_label'   => array( 'Homepage button label', 'text' ),
		'card_url'     => array( 'Homepage link (blank uses the detail page)', 'url' ),
	);
	if ( 'private' === $key ) {
		return $fields;
	}
	if ( 'intro' === $key ) {
		$fields += array(
			'format'       => array( 'Lesson format', 'text' ),
			'detail_label' => array( 'Pricing card heading', 'text' ),
		);
	}
	return $fields + array(
		'price'         => array( 'Price (VND)', 'number' ),
		'detail_note'   => array( 'Detail page rate note', 'text' ),
		'booking_label' => array( 'Booking button label', 'text' ),
		'booking_url'   => array( 'Booking link', 'url' ),
		'benefits'      => array( 'Benefits (one per line)', 'textarea' ),
	);
}

function bp_program_catalog_sanitize_row( $input, $key ) {
	$row = array();
	foreach ( bp_program_catalog_fields( $key ) as $field => list( , $type ) ) {
		$value = isset( $input[ $field ] ) && is_scalar( $input[ $field ] ) ? (string) $input[ $field ] : '';
		switch ( $type ) {
			case 'number':
				$row[ $field ] = '' === $value ? '' : max( 0, (int) $value );
				break;
			case 'checkbox':
				$row[ $field ] = '1' === $value;
				break;
			case 'textarea':
				$row[ $field ] = sanitize_textarea_field( $value );
				break;
			case 'media':
				$id = absint( $value );
				$row[ $field ] = $id && wp_attachment_is_image( $id ) ? $id : 0;
				break;
			case 'url':
				$row[ $field ] = bp_program_action_url( $value );
				break;
			default:
				$row[ $field ] = sanitize_text_field( $value );
		}
	}
	$row['order'] = (int) $row['order'];
	return $row;
}

function bp_program_catalog_sanitize( $input ) {
	$previous = bp_program_catalog();
	$programs = array();
	foreach ( bp_program_types() as $key => $label ) {
		if ( ! is_array( $input['programs'][ $key ] ?? null ) ) {
			return $previous;
		}
		$row = bp_program_catalog_sanitize_row( $input['programs'][ $key ], $key );
		$row['title'] = $row['title'] ?: $label;
		$row['detail_title'] = $row['detail_title'] ?: $label;
		$programs[ $key ] = $row;
	}

	$packages = array();
	foreach ( (array) ( $input['packages'] ?? array() ) as $raw ) {
		if ( ! is_array( $raw ) ) {
			continue;
		}
		$row = bp_program_catalog_sanitize_row( $raw, 'package' );
		if ( '' === $row['title'] ) {
			continue;
		}
		$variant = $raw['variant'] ?? '';
		$row['variant'] = in_array( $variant, array( 'quick', 'popular', 'value' ), true ) ? $variant : 'quick';
		$packages[] = $row;
	}
	return array( 'programs' => $programs, 'packages' => $packages );
}

add_action(
	'admin_init',
	static function () {
		register_setting( 'bp_program_catalog', BP_PROGRAM_CATALOG_OPTION, array( 'type' => 'array', 'sanitize_callback' => 'bp_program_catalog_sanitize' ) );
	}
);

add_action(
	'admin_menu',
	static function () {
		$hook = add_options_page( 'Programs & Pricing', 'Programs & Pricing', 'manage_options', 'bp-programs', 'bp_program_catalog_settings_page' );
		if ( $hook ) {
			add_action(
				'load-' . $hook,
				static function () {
					if ( ! bp_program_catalog() ) {
						add_option( BP_PROGRAM_CATALOG_OPTION, bp_program_catalog_seed(), '', false );
					}
					wp_enqueue_media();
					$file = '/boopickleball-programs-admin.js';
					wp_enqueue_script( 'bp-programs-admin', get_stylesheet_directory_uri() . $file, array( 'media-views' ), (string) filemtime( get_stylesheet_directory() . $file ), true );
				}
			);
		}
	}
);

function bp_program_catalog_form_fields( $key, array $row, $prefix ) {
	foreach ( bp_program_catalog_fields( $key ) as $field => list( $label, $type ) ) :
		$name = $prefix . '[' . $field . ']';
		$id = sanitize_html_class( str_replace( '[', '-', $name ) );
		$value = $row[ $field ] ?? '';
		?>
		<tr>
			<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<?php if ( 'media' === $type ) : ?>
					<div data-bp-program-image>
						<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
						<p data-bp-program-image-preview>
							<?php echo wp_get_attachment_image( (int) $value, 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</p>
						<button type="button" class="button" id="<?php echo esc_attr( $id ); ?>" data-bp-program-image-select>Choose Image</button>
						<button type="button" class="button-link" data-bp-program-image-remove <?php echo $value ? '' : 'hidden'; ?>>Remove Image</button>
					</div>
				<?php elseif ( 'textarea' === $type ) : ?>
					<textarea class="large-text" rows="3" name="<?php echo esc_attr( $name ); ?>" id="<?php echo esc_attr( $id ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
				<?php elseif ( 'checkbox' === $type ) : ?>
					<input type="checkbox" name="<?php echo esc_attr( $name ); ?>" id="<?php echo esc_attr( $id ); ?>" value="1" <?php checked( (bool) $value ); ?>>
				<?php else : ?>
					<input class="regular-text" type="<?php echo 'number' === $type ? 'number' : 'text'; ?>" name="<?php echo esc_attr( $name ); ?>" id="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php echo 'number' === $type ? 'min="0" step="1"' : ''; ?> <?php echo 'title' === $field ? 'required' : ''; ?>>
				<?php endif; ?>
			</td>
		</tr>
		<?php
	endforeach;
}

function bp_program_catalog_package_fields( array $row, $index ) {
	$prefix = BP_PROGRAM_CATALOG_OPTION . '[packages][' . $index . ']';
	?>
	<details class="bp-program-admin-row" data-bp-package>
		<summary><strong data-bp-package-label><?php echo esc_html( $row['title'] ?? 'New Package' ); ?></strong></summary>
		<input type="hidden" name="<?php echo esc_attr( $prefix . '[variant]' ); ?>" value="<?php echo esc_attr( $row['variant'] ?? 'quick' ); ?>">
		<table class="form-table" role="presentation">
			<?php bp_program_catalog_form_fields( 'package', $row, $prefix ); ?>
		</table>
		<p><button type="button" class="button-link-delete" data-bp-remove-package>Remove Package</button></p>
	</details>
	<?php
}

function bp_program_catalog_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$catalog = bp_program_catalog();
	?>
	<div class="wrap">
		<h1>Programs &amp; Pricing</h1>
		<p>Manage the three programs and the Private Coaching packages. Changes apply to the homepage and the corresponding detail pages.</p>
		<?php settings_errors( 'bp_program_catalog' ); ?>
		<style>
			.bp-program-admin-row { background: #fff; border: 1px solid #c3c4c7; padding: 14px 18px; margin-bottom: 10px; max-width: 850px; }
			.bp-program-admin-row summary { cursor: pointer; }
			.bp-program-admin-row input.regular-text { max-width: 100%; }
			.bp-program-admin-row input[type=number] { width: 140px; }
			.bp-program-admin-row [data-bp-program-image-preview]:empty { display: none; }
		</style>
		<form action="options.php" method="post" id="bp-program-catalog-form">
			<?php settings_fields( 'bp_program_catalog' ); ?>
			<h2>Programs</h2>
			<?php foreach ( bp_program_types() as $key => $label ) : ?>
				<details class="bp-program-admin-row">
					<summary><strong><?php echo esc_html( $label ); ?></strong></summary>
					<?php if ( 'private' === $key ) : ?>
						<p class="description">The homepage shows the lowest price among visible packages below.</p>
					<?php endif; ?>
					<table class="form-table" role="presentation">
						<?php bp_program_catalog_form_fields( $key, $catalog['programs'][ $key ] ?? array(), BP_PROGRAM_CATALOG_OPTION . '[programs][' . $key . ']' ); ?>
					</table>
				</details>
			<?php endforeach; ?>

			<h2>Private Coaching Packages</h2>
			<p class="description">Use smaller display order numbers for packages or programs that should appear first. Links can be full URLs, site paths, or anchors such as <code>#booking</code>.</p>
			<div data-bp-packages>
				<?php foreach ( array_values( bp_program_sorted( $catalog['packages'] ?? array() ) ) as $index => $package ) : ?>
					<?php bp_program_catalog_package_fields( $package, $index ); ?>
				<?php endforeach; ?>
			</div>
			<template data-bp-package-template>
				<?php bp_program_catalog_package_fields( array( 'visible' => true, 'booking_label' => 'Book a Lesson', 'booking_url' => '#booking' ), '__PACKAGE__' ); ?>
			</template>
			<p><button type="button" class="button" data-bp-add-package>Add Package</button></p>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
