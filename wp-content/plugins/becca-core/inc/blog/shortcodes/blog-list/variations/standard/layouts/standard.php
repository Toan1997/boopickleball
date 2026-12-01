<article <?php post_class( $item_classes ); ?>>
	<div class="qodef-e-inner">
		<div class="qodef-e-content">
			<div class="qodef-e-top-holder">
				<div class="qodef-e-info">
					<?php
					// Include post category info
					becca_core_theme_template_part( 'blog', 'templates/parts/post-info/categories' );
					?>
				</div>
			</div>
			<div class="qodef-e-text">
				<?php
				// Include post title
				becca_core_template_part( 'blog/shortcodes/blog-list', 'templates/post-info/title', '', $params );

				// Hook to include additional content after blog single content
				do_action( 'becca_action_after_blog_single_content' );
				?>
			</div>
			<div class="qodef-e-bottom-holder">
                <?php
                // Include post author info
                becca_core_theme_template_part( 'blog', 'templates/parts/post-info/author' );

                // Include post date info
                becca_core_theme_template_part( 'blog', 'templates/parts/post-info/date' );
                ?>
			</div>
		</div>
        <?php
        // Include post media
        becca_core_template_part( 'blog/shortcodes/blog-list', 'templates/post-info/media', '', $params );
        ?>
	</div>
</article>
