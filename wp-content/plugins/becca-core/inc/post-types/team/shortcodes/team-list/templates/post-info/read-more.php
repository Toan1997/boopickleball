<?php if ( ! post_password_required() && class_exists( 'BeccaCore_Button_Shortcode' ) ) { ?>
	<div class="qodef-e-read-more">
		<?php
		$button_params = array(
			'link' => get_the_permalink(),
			'text' => esc_html__( 'Read More', 'becca-core' ),
		);

		echo BeccaCore_Button_Shortcode::call_shortcode( $button_params );
		?>
	</div>
<?php } ?>
