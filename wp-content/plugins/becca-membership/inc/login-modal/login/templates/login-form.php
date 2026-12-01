<form id="qodef-membership-login-modal-part" class="qodef-m" method="GET">
	<div class="qodef-m-fields">
        <?php
        $membership_login_intro_text = becca_core_get_option_value( 'admin', 'qodef_membership_login_intro_text' );
        $membership_login_intro_text = ! empty( $membership_login_intro_text ) ? ( esc_html( $membership_login_intro_text ) . ' %s.' ) : esc_html__( 'Eget misas proin sed libero enim sed faucibus', 'becca-membership' );
        ?>
        <label class="qodef-login-top-text"><?php echo esc_html( $membership_login_intro_text ); ?></label>
		<input type="text" class="qodef-m-user-name" name="user_name" placeholder="<?php esc_attr_e( 'User Name', 'becca-membership' ); ?>" value="" required pattern=".{3,}" autocomplete="username"/>
		<input type="password" class="qodef-m-user-password" name="user_password" placeholder="<?php esc_attr_e( 'Password', 'becca-membership' ); ?>" required autocomplete="current-password"/>
	</div>
	<div class="qodef-m-links">
		<div class="qodef-m-links-remember-me">
			<input type="checkbox" id="qodef-m-links-remember" class="qodef-m-links-remember" name="remember" value="forever"/>
			<label for="qodef-m-links-remember" class="qodef-m-links-remember-label"><?php esc_html_e( 'Remember me', 'becca-membership' ); ?></label>
		</div>
		<?php
		$reset_button_params = array(
			'custom_class'  => 'qodef-m-links-reset-password',
			'button_layout' => 'textual',
			'link'          => '#',
			'text'          => esc_html__( 'Forgot your password?', 'becca-membership' ),
		);

		echo BeccaCore_Button_Shortcode::call_shortcode( $reset_button_params );
		?>
	</div>
	<div class="qodef-m-action">
		<?php
		$login_button_params = array(
			'custom_class'            => 'qodef-m-action-button',
			'html_type'               => 'submit',
			'size'                    => 'full',
			'use_gradient_background' => 'yes',
			'text'                    => esc_html__( 'Login', 'becca-membership' ),
		);

		echo BeccaCore_Button_Shortcode::call_shortcode( $login_button_params );

		becca_membership_template_part( 'login-modal', 'templates/parts/spinner' );
		?>
	</div>
    <label class="qodef-m-login-text">
        <?php
        $membership_login_text = becca_core_get_option_value( 'admin', 'qodef_membership_login_text' );
        $membership_login_text = ! empty( $membership_login_text ) ? ( esc_html( $membership_login_text ) . ' %s.' ) : esc_html__( 'Don\'t have a Becca account yet? %s', 'becca-membership' );
        $membership_rigster_button_paramas = array(
            'custom_class'  => 'qodef-m-account qodef-m-links-register',
            'button_layout' => 'textual',
            'link'          => '#',
            'text'          => esc_html__( 'Sign up', 'becca-membership' ),
        );

        echo sprintf(
            $membership_login_text,
            BeccaCore_Button_Shortcode::call_shortcode( $membership_rigster_button_paramas )
        );
        ?>
    </label>
	<?php
	/**
	 * Hook to include additional form content
	 */
	do_action( 'becca_membership_action_login_form_template' );

	becca_membership_template_part( 'login-modal', 'templates/parts/response' );
	becca_membership_template_part( 'login-modal', 'templates/parts/hidden-fields', '', array( 'response_type' => 'login' ) );
	?>
</form>
