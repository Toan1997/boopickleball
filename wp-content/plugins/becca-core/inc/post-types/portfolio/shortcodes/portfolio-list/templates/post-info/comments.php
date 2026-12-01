<?php if ( comments_open() ) { ?>
	<a itemprop="url" href="<?php comments_link(); ?>" class="qodef-e-info-comments-link">
		<?php comments_number( '0 ' . esc_html__( 'Comments', 'becca-core' ), '1 ' . esc_html__( 'Comment', 'becca-core' ), '% ' . esc_html__( 'Comments', 'becca-core' ) ); ?>
	</a><div class="qodef-info-separator-end"></div>
<?php } ?>
