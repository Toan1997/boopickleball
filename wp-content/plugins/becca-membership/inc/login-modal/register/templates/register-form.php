<form id="qodef-membership-register-modal-part" class="qodef-m" method="POST">
	<div class="qodef-m-fields">
		<input type="text" class="qodef-m-user-name" name="user_name" placeholder="<?php esc_attr_e( 'User Name', 'becca-membership' ); ?>" value="" required pattern=".{3,}" autocomplete="username"/>
		<input type="email" class="qodef-m-user-email" name="user_email" placeholder="<?php esc_attr_e( 'Email', 'becca-membership' ); ?>" value="" required autocomplete="email"/>
		<input type="password" class="qodef-m-user-password" name="user_password" placeholder="<?php esc_attr_e( 'Password', 'becca-membership' ); ?>" required pattern=".{5,}" autocomplete="new-password"/>
		<input type="password" class="qodef-m-user-confirm-password" name="user_confirm_password" placeholder="<?php esc_attr_e( 'Repeat Password', 'becca-membership' ); ?>" required pattern=".{5,}" autocomplete="new-password"/>
		<label class="qodef-m-privacy-policy">
			<?php
			$privacy_policy_text          = becca_core_get_option_value( 'admin', 'qodef_membership_privacy_policy_text' );
			$privacy_policy_link          = becca_core_get_option_value( 'admin', 'qodef_membership_privacy_policy_link' );
			$privacy_policy_link_text     = becca_core_get_option_value( 'admin', 'qodef_membership_privacy_policy_link_text' );
            $register_form_shortcode_text = becca_core_get_option_value( 'admin', 'qodef_membership_register_form_shortcode_text' );

			$privacy_policy_text      = ! empty( $privacy_policy_text ) ? ( esc_html( $privacy_policy_text ) . ' %s.' ) : esc_html__( 'Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our %s.', 'becca-membership' );
			$privacy_policy_link      = ! empty( $privacy_policy_link ) ? esc_url( get_permalink( $privacy_policy_link ) ) : esc_url( home_url( '/?page_id=3' ) ); // page id 3 is default terms and condition WordPage page
			$privacy_policy_link_text = ! empty( $privacy_policy_link_text ) ? esc_html( $privacy_policy_link_text ) : esc_html__( 'privacy policy', 'becca-membership' );

			echo sprintf(
				$privacy_policy_text,
				'<a itemprop="url" class="qodef-m-privacy-policy-link" href="' . $privacy_policy_link . '" target="_blank">' . $privacy_policy_link_text . '</a>'
			);
			?>
		</label>
        <?php if ( ! empty( $register_form_shortcode_text ) ) { ?>
            <label class="qodef-m-register-info-text">
                <?php echo qode_framework_wp_kses_html( 'content', $register_form_shortcode_text ); ?>
            </label>
        <?php } ?>
	</div>

	<div class="qodef-m-action">
		<?php
		$register_button_params = array(
			'custom_class'            => 'qodef-m-action-button',
			'size'                    => 'full',
            'use_gradient_background' => 'yes',
			'html_type'               => 'submit',
			'text'                    => esc_html__( 'Sign up', 'becca-membership' ),
		);

		echo BeccaCore_Button_Shortcode::call_shortcode( $register_button_params );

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
	<?php becca_membership_template_part( 'login-modal', 'templates/parts/hidden-fields', '', array( 'response_type' => 'register' ) ); ?>
</form>
