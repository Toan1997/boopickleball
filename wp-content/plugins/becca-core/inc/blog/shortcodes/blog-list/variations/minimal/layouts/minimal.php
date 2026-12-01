<article <?php post_class( $item_classes ); ?>>
	<div class="qodef-e-inner">
		<div class="qodef-e-content">
			<div class="qodef-e-text">
				<?php
				// Include post title
				becca_core_template_part( 'blog/shortcodes/blog-list', 'templates/post-info/title', '', $params );
				?>
			</div>
			<div class="qodef-e-bottom-holder">
                <?php
                // Include post category info
                becca_core_theme_template_part( 'blog', 'templates/parts/post-info/author' );

                // Include post category info
                becca_core_theme_template_part( 'blog', 'templates/parts/post-info/date' );
                ?>
			</div>
		</div>
	</div>
</article>
