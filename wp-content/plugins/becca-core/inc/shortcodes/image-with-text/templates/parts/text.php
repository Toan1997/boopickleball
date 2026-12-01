<?php if ( ! empty( $description ) ) { ?>
	<p class="qodef-m-description" <?php qode_framework_inline_style( $text_styles ); ?>><?php echo wp_kses_post( $description ); ?></p>
<?php } ?>
