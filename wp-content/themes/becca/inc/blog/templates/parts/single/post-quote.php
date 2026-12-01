<article <?php post_class( 'qodef-blog-item qodef-e' ); ?>>
	<div class="qodef-e-inner">
        <div class="qodef-e-top-holder">
            <?php
            // Include post category info
            becca_template_part( 'blog', 'templates/parts/post-info/categories' );

            // Include post title
            becca_template_part( 'blog', 'templates/parts/post-info/title' );

            // Include post author info
            becca_template_part( 'blog', 'templates/parts/post-info/author' );

            // Include post date info
            becca_template_part( 'blog', 'templates/parts/post-info/date' );
            ?>
        </div>
		<?php
		// Include post format part
		becca_template_part( 'blog', 'templates/parts/post-format/quote' );
		?>
		<div class="qodef-e-content">
            <div class="qodef-e-text">
                <?php

                // Include post content
                the_content();

                // Hook to include additional content after blog single content
                do_action( 'becca_action_after_blog_single_content' );
                ?>
            </div>
            <div class="qodef-e-bottom-holder">
                <div class="qodef-e-left qodef-e-info">
                    <?php
                    // Include post tags info
                    becca_template_part( 'blog', 'templates/parts/post-info/tags' );
                    ?>
                </div>
                <div class="qodef-e-right qodef-e-info">
                    <?php
                    // Include post comments info
                    becca_template_part( 'blog', 'templates/parts/post-info/social-share' );
                    ?>
                </div>
            </div>
		</div>
	</div>
</article>
