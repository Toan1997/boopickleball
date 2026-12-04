<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bp_contact_defaults() {
	return array(
		'whatsapp' => '84932553955',
		'facebook' => 'https://www.facebook.com/bo.ho.31542/',
		'email'    => '',
	);
}

function bp_contact_settings() {
	$settings = get_option( 'bp_contact_settings', false );
	return wp_parse_args( false === $settings ? bp_contact_legacy_settings() : $settings, bp_contact_defaults() );
}

function bp_find_legacy_connect_widget( array $elements ) {
	foreach ( $elements as $element ) {
		if ( 'boopickleball-content-connect' === ( $element['widgetType'] ?? '' ) ) {
			return $element['settings'] ?? array();
		}
		$settings = bp_find_legacy_connect_widget( $element['elements'] ?? array() );
		if ( $settings ) {
			return $settings;
		}
	}
	return array();
}

function bp_contact_legacy_settings() {
	static $settings;
	if ( null !== $settings ) {
		return $settings;
	}

	$settings = array();
	$page_id  = (int) get_option( 'page_on_front' );
	if ( ! $page_id ) {
		return $settings;
	}
	$elements = json_decode( get_post_meta( $page_id, '_elementor_data', true ), true );
	$legacy   = bp_find_legacy_connect_widget( is_array( $elements ) ? $elements : array() );
	$links    = array(
		'whatsapp' => array( 'card_1_button_1_url', 'card_3_button_1_url' ),
		'facebook' => array( 'card_3_button_2_url' ),
		'email'    => array( 'card_2_button_1_url' ),
	);

	foreach ( $links as $channel => $keys ) {
		foreach ( $keys as $key ) {
			$url   = $legacy[ $key ]['url'] ?? '';
			$parts = wp_parse_url( $url );
			if ( 'whatsapp' === $channel ) {
				$host = strtolower( $parts['host'] ?? '' );
				wp_parse_str( $parts['query'] ?? '', $query );
				$url = 'wa.me' === $host ? trim( $parts['path'] ?? '', '/' ) : '';
				if ( in_array( $host, array( 'api.whatsapp.com', 'web.whatsapp.com' ), true ) && '/send' === ( $parts['path'] ?? '' ) ) {
					$url = $query['phone'] ?? '';
				}
			} elseif ( 'email' === $channel ) {
				$url = 'mailto' === ( $parts['scheme'] ?? '' ) ? ( $parts['path'] ?? '' ) : '';
			}
			$value = bp_contact_normalize( $channel, $url );
			if ( $value ) {
				$settings[ $channel ] = $value;
				break;
			}
		}
	}
	return $settings;
}

function bp_contact_url( $channel, $query = array() ) {
	$settings = bp_contact_settings();
	$value    = $settings[ $channel ] ?? '';
	if ( '' === $value ) {
		return '';
	}

	switch ( $channel ) {
		case 'whatsapp':
			$url = 'https://wa.me/' . $value;
			return ! empty( $query['text'] ) && is_string( $query['text'] ) ? $url . '?text=' . rawurlencode( $query['text'] ) : $url;
		case 'email':
			$query = array_filter( array_intersect_key( $query, array( 'subject' => true, 'body' => true ) ), 'is_string' );
			return 'mailto:' . $value . ( $query ? '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ) : '' );
		case 'facebook':
			return $value;
	}

	return '';
}

function bp_contact_link_html( $channel, $label, $classes, $query = array() ) {
	$url = bp_contact_url( $channel, $query );
	if ( '' === $url || '' === $label ) {
		return '';
	}

	return sprintf(
		'<a class="%s" href="%s"%s>%s</a>',
		esc_attr( $classes ),
		esc_url( $url ),
		'email' === $channel ? '' : ' target="_blank" rel="noopener noreferrer"',
		esc_html( $label )
	);
}

add_shortcode(
	'boopickleball_contact',
	static function ( $attributes, $content = '' ) {
		$attributes = shortcode_atts( array( 'channel' => 'whatsapp', 'class' => 'bp-action bp-primary', 'message' => '' ), $attributes, 'boopickleball_contact' );
		return bp_contact_link_html( $attributes['channel'], trim( (string) $content ), $attributes['class'], array( 'text' => $attributes['message'] ) );
	}
);

function bp_legacy_contact_channel( array $parts, array $query ) {
	$host     = strtolower( $parts['host'] ?? '' );
	$path     = trim( $parts['path'] ?? '', '/' );
	$defaults = bp_contact_defaults();
	$phone    = $defaults['whatsapp'];
	$facebook = trim( wp_parse_url( $defaults['facebook'], PHP_URL_PATH ), '/' );

	if ( ( 'wa.me' === $host && $phone === $path ) || ( in_array( $host, array( 'api.whatsapp.com', 'web.whatsapp.com' ), true ) && 'send' === $path && $phone === ( $query['phone'] ?? '' ) ) ) {
		return 'whatsapp';
	}
	if ( in_array( $host, array( 'www.facebook.com', 'facebook.com', 'm.facebook.com' ), true ) && $facebook === $path ) {
		return 'facebook';
	}
	return '';
}

function bp_render_elementor_contact_links( $html, $widget ) {
	$page = boopickleball_current_page_id();
	$key  = $page ? get_post_meta( $page, '_boopickleball_page_key', true ) : '';
	$name = $widget->get_name();

	if ( 'intro' === $key && 'shortcode' === $name && str_contains( $html, '<div class="bp-detail-back">' ) ) {
		$link = bp_contact_link_html( 'whatsapp', 'Book via WhatsApp', 'bp-action bp-primary', array( 'text' => 'Hi Coach Bo, I’d like to ask about an introductory pickleball lesson.' ) );
		$html = str_replace( '<div class="bp-detail-back">', '<div class="bp-detail-back">' . $link, $html );
	}

	$is_camp_booking = 'camp' === $key && 'shortcode' === $name && str_contains( $html, 'bp-pill-cta' );
	$has_contact_link = str_contains( $html, 'data-bp-contact=' ) || ( $page && preg_match( '~(?:wa\.me|whatsapp\.com|facebook\.com)~i', $html ) );
	if ( ! $is_camp_booking && ! $has_contact_link ) {
		return $html;
	}

	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'A' ) ) {
		$channel = $tags->get_attribute( 'data-bp-contact' );
		$href    = $tags->get_attribute( 'href' );
		$parts   = is_string( $href ) ? wp_parse_url( $href ) : array();
		wp_parse_str( $parts['query'] ?? '', $query );

		if ( $is_camp_booking && $tags->has_class( 'bp-pill-cta' ) && 'contact' === ( $parts['fragment'] ?? '' ) && ( empty( $parts['host'] ) || $parts['host'] === wp_parse_url( home_url(), PHP_URL_HOST ) ) ) {
			$url = bp_contact_url( 'whatsapp', array( 'text' => 'Hi Coach Bo, I’d like to ask about the 3-day pickleball camp.' ) );
			if ( $url ) {
				$tags->set_attribute( 'href', $url );
				$tags->set_attribute( 'target', '_blank' );
				$tags->set_attribute( 'rel', 'noopener noreferrer' );
			}
			continue;
		}

		if ( ! is_string( $channel ) ) {
			$channel = $page ? bp_legacy_contact_channel( (array) $parts, $query ) : '';
		}
		if ( ! array_key_exists( $channel, bp_contact_defaults() ) ) {
			continue;
		}

		$message = $tags->get_attribute( 'data-bp-contact-message' );
		if ( is_string( $message ) && '' !== $message ) {
			$query['text'] = $message;
		}
		$url = bp_contact_url( $channel, $query );
		$tags->set_attribute( 'data-bp-contact', $channel );
		if ( '' === $url ) {
			$tags->remove_attribute( 'href' );
			$tags->set_attribute( 'hidden', true );
			continue;
		}

		$tags->set_attribute( 'href', $url );
		if ( 'email' !== $channel ) {
			$tags->set_attribute( 'target', '_blank' );
			$tags->set_attribute( 'rel', 'noopener noreferrer' );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'elementor/widget/render_content', 'bp_render_elementor_contact_links', 10, 2 );

function bp_contact_render_floating_links() {
	$whatsapp = bp_contact_url( 'whatsapp' );
	$facebook = bp_contact_url( 'facebook' );
	if ( ! $whatsapp && ! $facebook ) {
		return;
	}

	$whatsapp_icon = '<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M20.52 3.48A11.78 11.78 0 0 0 12.13 0C5.6 0 .28 5.3.28 11.83c0 2.08.55 4.1 1.59 5.88L0 24l6.46-1.69a11.82 11.82 0 0 0 5.66 1.44h.01c6.53 0 11.85-5.3 11.85-11.83 0-3.16-1.23-6.13-3.46-8.44ZM12.13 21.75c-1.77 0-3.51-.48-5.02-1.38l-.36-.22-3.83 1 1.02-3.73-.24-.38a9.82 9.82 0 0 1-1.51-5.21c0-5.43 4.43-9.85 9.88-9.85a9.8 9.8 0 0 1 6.99 2.9 9.77 9.77 0 0 1 2.89 6.96c0 5.43-4.43 9.85-9.88 9.85Zm5.42-7.38c-.3-.15-1.77-.87-2.05-.97-.28-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.78-1.67-2.08-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.8.37-.27.3-1.05 1.03-1.05 2.5 0 1.48 1.07 2.9 1.22 3.1.15.2 2.1 3.22 5.1 4.52.72.32 1.28.5 1.72.65.72.22 1.37.2 1.89.12.57-.08 1.75-.72 2-1.42.25-.7.25-1.3.17-1.42-.08-.12-.28-.2-.58-.35Z"/></svg>';
	$facebook_icon = '<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M13.6 21v-8.2h2.8l.4-3.2h-3.2V7.5c0-.9.3-1.6 1.6-1.6H17V3.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.5v3.2h2.8V21h3.3Z"/></svg>';
	?>
	<div class="bp-float-facebook<?php if ( ! $whatsapp || ! $facebook ) : ?> bp-float-single<?php endif; ?>">
		<span class="bp-float-facebook-label">Connect with Coach Bo</span>
		<?php if ( $whatsapp ) : ?>
			<a class="bp-float-whatsapp-icon" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Connect with Coach Bo on WhatsApp" title="WhatsApp"><?php echo $whatsapp_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
		<?php if ( $facebook ) : ?>
			<a class="bp-float-facebook-icon" id="bp-float-facebook-link" href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Connect with Coach Bo on Facebook" title="Facebook"><?php echo $facebook_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
		<?php if ( $whatsapp && $facebook ) : ?>
			<button class="bp-float-toggle" type="button" aria-label="Show Facebook link" aria-controls="bp-float-facebook-link" aria-expanded="false"><?php echo $facebook_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<?php endif; ?>
	</div>
	<?php
}

function bp_contact_normalize( $channel, $value ) {
	if ( ! is_string( $value ) ) {
		return null;
	}
	$value = trim( $value );
	if ( '' === $value ) {
		return '';
	}

	if ( 'whatsapp' === $channel ) {
		$number = preg_replace( '/[\s().-]+/', '', $value );
		if ( preg_match( '/^0\d{9}$/D', $number ) ) {
			$number = '84' . substr( $number, 1 );
		}
		return preg_match( '/^\+?([1-9]\d{7,14})$/D', $number, $matches ) ? $matches[1] : null;
	}
	if ( 'facebook' === $channel ) {
		$url   = esc_url_raw( $value, array( 'https' ) );
		$parts = wp_parse_url( $url );
		$host  = strtolower( $parts['host'] ?? '' );
		if ( 'https' === ( $parts['scheme'] ?? '' ) && in_array( $host, array( 'facebook.com', 'www.facebook.com', 'm.facebook.com', 'fb.com', 'www.fb.com' ), true ) && ! isset( $parts['user'] ) && ! isset( $parts['pass'] ) && '' !== trim( $parts['path'] ?? '', '/' ) ) {
			return $url;
		}
		return null;
	}
	return is_email( $value ) ? $value : null;
}

function bp_contact_sanitize_settings( $input ) {
	$previous = bp_contact_settings();
	$fields   = array_intersect_key( (array) $input, bp_contact_defaults() );
	$errors   = array(
		'whatsapp' => 'Enter a WhatsApp number with its country code, for example +84 912 345 678.',
		'facebook' => 'Enter the full HTTPS URL of your Facebook profile or page.',
		'email'    => 'Enter a valid business email address.',
	);

	foreach ( $fields as $channel => $value ) {
		$normalized = bp_contact_normalize( $channel, $value );
		if ( null === $normalized ) {
			add_settings_error( 'bp_contact_settings', 'bp_contact_' . $channel, $errors[ $channel ] );
		} else {
			$previous[ $channel ] = $normalized;
		}
	}

	return $previous;
}

function bp_register_contact_settings() {
	register_setting( 'bp_contact_settings', 'bp_contact_settings', array( 'type' => 'array', 'sanitize_callback' => 'bp_contact_sanitize_settings' ) );
	if ( current_user_can( 'manage_options' ) && false === get_option( 'bp_contact_settings', false ) && bp_contact_legacy_settings() ) {
		add_option( 'bp_contact_settings', bp_contact_settings() );
	}
}
add_action( 'admin_init', 'bp_register_contact_settings' );

add_action(
	'admin_menu',
	static function () {
		add_options_page( 'Boopickleball Contact', 'Boopickleball Contact', 'manage_options', 'bp-contact', 'bp_contact_settings_page' );
	}
);

function bp_contact_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = bp_contact_settings();
	$fields   = array(
		'whatsapp' => array( 'WhatsApp number', 'tel', 'Use the international number or a Vietnamese mobile number starting with 0.' ),
		'facebook' => array( 'Facebook URL', 'url', 'Use the full link to your Facebook profile or page.' ),
		'email'    => array( 'Business email', 'email', 'Used by the Send Email button in Let’s Connect.' ),
	);
	?>
	<div class="wrap">
		<h1>Boopickleball Contact</h1>
		<p>Manage the contact links used for bookings, Let’s Connect, and the floating social buttons. Leave a field empty to disable that contact link.</p>
		<form action="options.php" method="post">
			<?php settings_fields( 'bp_contact_settings' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( $fields as $channel => list( $label, $type, $description ) ) : ?>
					<tr>
						<th scope="row"><label for="bp-contact-<?php echo esc_attr( $channel ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<input class="regular-text" type="<?php echo esc_attr( $type ); ?>" name="bp_contact_settings[<?php echo esc_attr( $channel ); ?>]" id="bp-contact-<?php echo esc_attr( $channel ); ?>" value="<?php echo esc_attr( $settings[ $channel ] ); ?>" aria-describedby="bp-contact-<?php echo esc_attr( $channel ); ?>-description">
							<p class="description" id="bp-contact-<?php echo esc_attr( $channel ); ?>-description"><?php echo esc_html( $description ); ?></p>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
