<?php

if ( ! function_exists( 'becca_membership_include_reset_password_navigation_template' ) ) {
	/**
	 * Loads modal template
	 */
	function becca_membership_include_reset_password_navigation_template() {
		$params = array(
			'item_class' => 'qodef--reset-password',
			'item_label' => esc_attr__( 'Reset Password', 'becca-membership' ),
			'item_link'  => '#qodef-membership-reset-password-modal-part',
		);

		becca_membership_template_part( 'login-modal', 'templates/parts/navigation-item', '', $params );
	}

	add_action( 'becca_membership_action_login_modal_navigation_item', 'becca_membership_include_reset_password_navigation_template', 20 );
}

if ( ! function_exists( 'becca_membership_include_reset_password_template' ) ) {
	/**
	 * Loads modal template
	 */
	function becca_membership_include_reset_password_template() {
		becca_membership_template_part( 'login-modal/reset-password', 'templates/reset-password-form' );
	}

	add_action( 'becca_membership_action_login_modal_content', 'becca_membership_include_reset_password_template', 20 );
}

if ( ! function_exists( 'becca_membership_init_rest_api_reset_password' ) ) {
	/**
	 * Main login modal function that is triggered through reset password modal ajax
	 */
	function becca_membership_init_rest_api_reset_password( $options ) {

		if ( ! empty( $options ) ) {
			$credentials               = array();
			$credentials['user_login'] = $options['user_login'];

			if ( empty( $credentials['user_login'] ) || ( ! email_exists( $credentials['user_login'] ) && ! username_exists( $credentials['user_login'] ) ) ) {
				qode_framework_get_ajax_status( 'error', esc_html__( 'Please provide a valid user.', 'becca-membership' ) );
			}

			$_POST['user_login'] = $credentials['user_login'];

			if ( ! function_exists( 'retrieve_password' ) ) {
				ob_start();
				include_once( ABSPATH . 'wp-login.php' );
				ob_clean();
			}

			$result = retrieve_password();

			if ( true === $result ) {
				$redirect_uri = becca_membership_get_membership_redirect_url( isset( $options['redirect'] ) ? $options['redirect'] : '' );

				qode_framework_get_ajax_status( 'success', esc_html__( 'You have successfully reset a password, please check your email.', 'becca-membership' ), null, $redirect_uri );
			} else {
				qode_framework_get_ajax_status( 'error', esc_html__( 'Please provide a valid user.', 'becca-membership' ) );
			}
		} else {
			qode_framework_get_ajax_status( 'error', esc_html__( 'Options are invalid.', 'becca-membership' ) );
		}
	}
}
