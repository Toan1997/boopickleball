<a itemprop="author" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="qodef-e-info-author">
    <span class="qodef-blog-author-label"><?php esc_html_e('by', '');?></span>
	<?php the_author_meta( 'display_name' ); ?>
</a>
