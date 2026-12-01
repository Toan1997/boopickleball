<?php if ( ! empty( $link_url ) && ! empty( $link_target ) ) { ?>
	<a itemprop="url" href="<?php echo esc_url( $link_url ); ?>" class="qodef-m-process-link" target="<?php echo esc_attr( $link_target ); ?>"></a>
<?php } ?>
