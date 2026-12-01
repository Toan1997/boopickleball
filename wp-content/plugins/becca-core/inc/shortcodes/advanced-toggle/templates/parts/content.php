<?php if ( ! empty( $content ) ) { ?>
	<div class="qodef-e-content">
		<?php echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $content ); ?>
	</div>
<?php } ?>
