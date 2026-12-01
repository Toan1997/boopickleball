<form id="qodef-membership-reset-password-modal-part" class="qodef-m" method="POST">
	<div class="qodef-m-fields">
		<label class="qodef-reset-top-text"><?php esc_html_e( 'Forgot your password? Please enter your username or email address. You will receive a link to create a new password via email.', 'becca-membership' ); ?></label>
		<input type="text" class="qodef-m-user-login" name="user_login" placeholder="<?php esc_attr_e( 'User name or email', 'becca-membership' ); ?>" value="" required/>
	</div>
	<div class="qodef-m-action">
		<?php
		$reset_button_params = array(
			'custom_class'            => 'qodef-m-action-button',
			'html_type'               => 'submit',
            'size'                    => 'full',
            'use_gradient_background' => 'yes',
			'text'                    => esc_html__( 'Reset Password', 'becca-membership' ),
		);

		echo BeccaCore_Button_Shortcode::call_shortcode( $reset_button_params );

		becca_membership_template_part( 'login-modal', 'templates/parts/spinner' );
		?>
	</div>
    <label class="qodef-m-login-text">
        <?php
        $membership_login_text = becca_core_get_option_value( 'admin', 'qodef_membership_login_text' );
        $membership_login_text = esc_html__( 'Back to %s', 'becca-membership' );
        $membership_rigster_button_paramas = array(
            'custom_class'  => 'qodef-m-login qodef-m-links-login',
            'button_layout' => 'textual',
            'link'          => '#',
            'text'          => esc_html__( 'Login', 'becca-membership' ),
        );

        echo sprintf(
            $membership_login_text,
            BeccaCore_Button_Shortcode::call_shortcode( $membership_rigster_button_paramas )
        );
        ?>
    </label>
	<?php becca_membership_template_part( 'login-modal', 'templates/parts/response' ); ?>
	<?php becca_membership_template_part( 'login-modal', 'templates/parts/hidden-fields', '', array( 'response_type' => 'reset-password' ) ); ?>
</form>
