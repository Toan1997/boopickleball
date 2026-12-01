<?php
$author     = get_post_meta( get_the_ID(), 'qodef_testimonials_author', true );
$author_job = get_post_meta( get_the_ID(), 'qodef_testimonials_author_job', true );

if ( ! empty( $author ) ) { ?>
	<h6 class="qodef-e-author">
		<span class="qodef-e-author-name">
            <?php echo esc_html( $author ); ?>
            <?php if ( ! empty( $author_job ) ) { ?>
                <span class="qodef-e-author-name-separator"><?php echo esc_html__( ',', 'becca-core' ); ?></span>
            <?php } ?>
        </span>
		<?php if ( ! empty( $author_job ) ) { ?>
			<span class="qodef-e-author-job"><?php echo esc_html( $author_job ); ?></span>
		<?php } ?>
	</h6>
<?php } ?>
