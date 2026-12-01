<div id="qodef-membership-login-modal">
	<div class="qodef-membership-login-modal-overlay"></div>
	<div class="qodef-membership-login-modal-content">
		<div class="qodef-membership-login-modal-content-inner">
	        <?php
	        $membership_decoration_images = becca_core_get_option_value( 'admin', 'qodef_membership_decoration_images' );
	        $qodef_decoration_image_one   = becca_core_get_option_value( 'admin', 'qodef_decoration_image_one' );
	        $qodef_decoration_image_two   = becca_core_get_option_value( 'admin', 'qodef_decoration_image_two' );
	        $qodef_decoration_image_three = becca_core_get_option_value( 'admin', 'qodef_decoration_image_three' );

	        if ( ! empty( $membership_decoration_images ) && 'yes' === $membership_decoration_images ) {

	            if ( ! empty( $qodef_decoration_image_one ) ) {
	                echo wp_get_attachment_image($qodef_decoration_image_one, 'full', false, array( 'class'    => 'qodef-decoration-image qodef-one' ) );
	            }

	            if ( ! empty( $qodef_decoration_image_two ) ) {
	                echo wp_get_attachment_image($qodef_decoration_image_two, 'full', false, array( 'class'    => 'qodef-decoration-image qodef-two' ) );
	            }

	            if ( ! empty( $qodef_decoration_image_three ) ) {
	                echo wp_get_attachment_image($qodef_decoration_image_three, 'full', false, array( 'class'    => 'qodef-decoration-image qodef-three' ) );
	            }
	        }
	        ?>
			<ul class="qodef-membership-login-modal-navigation qodef-m">
				<?php
				/**
				 * Hook to include additional navigation items inside modal
				 *
				 * @hooked becca_membership_include_login_navigation_item - 10
				 * @hooked becca_membership_include_register_navigation_item - 15
				 * @hooked becca_membership_include_reset_password_navigation_item- 20
				 */

				if ( isset( $is_widget ) && 'yes' === $is_widget ) {
	                // login navigation
	                $params1 = array(
	                    'item_class' => 'qodef--login',
	                    'item_label' => $login_heading,
	                    'item_link'  => '#qodef-membership-login-modal-part',
	                );
	                $params_login = array_merge( $params, $params1 );

	                becca_membership_template_part( 'login-modal', 'templates/parts/navigation-item', '', $params_login );

	                // register navigation
	                $params2 = array(
	                    'item_class' => 'qodef--register',
	                    'item_label' => $register_heading,
	                    'item_link'  => '#qodef-membership-register-modal-part',
	                );
	                $params_register = array_merge( $params, $params2 );

	                becca_membership_template_part( 'login-modal', 'templates/parts/navigation-item', '', $params_register );

	                // reset pass navigation
	                $params3 = array(
	                    'item_class' => 'qodef--reset-password',
	                    'item_label' => esc_attr__( 'Reset Password', 'becca-membership' ),
	                    'item_link'  => '#qodef-membership-reset-password-modal-part',
	                );
	                $params_reset = array_merge( $params, $params3 );

	                becca_membership_template_part( 'login-modal', 'templates/parts/navigation-item', '', $params_reset );
	            } else {
	                do_action( 'becca_membership_action_login_modal_navigation_item' );
	            }
				?>
			</ul>
			<?php
			/**
			 * Hook to include additional content inside modal
			 *
			 * @hooked becca_membership_include_login_template - 10
			 * @hooked becca_membership_include_register_template - 15
			 * @hooked becca_membership_include_reset_password_template - 20
			 */
			do_action( 'becca_membership_action_login_modal_content' );
			?>
		</div>
		<span class="qodef-membership-login-modal-close-icon">
			<?php echo becca_core_get_svg_icon( 'closes-side-area' );?>
		</span>
	</div>
</div>
