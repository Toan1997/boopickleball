<?php if ( comments_open() ) { ?>
	<a itemprop="url" href="<?php comments_link(); ?>" class="qodef-e-info-comments-link">
		<?php comments_number( '0 ' . esc_html__( 'Comments', 'becca' ), '1 ' . esc_html__( 'Comment', 'becca' ), '% ' . esc_html__( 'Comments', 'becca' ) ); ?>
	</a>
<?php } ?>
