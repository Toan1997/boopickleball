<?php
$additional_info_enabled  = becca_get_post_value_through_levels( 'qodef_blog_list_enable_additional_info' ) !== 'no';
?>

<article <?php post_class( 'qodef-blog-item qodef-e' ); ?>>
	<div class="qodef-e-inner">
		<div class="qodef-e-content">
			<div class="qodef-e-top-holder">
				<div class="qodef-e-info">
					<?php
					// Include post category info
					becca_template_part( 'blog', 'templates/parts/post-info/categories' );
					?>
				</div>
			</div>
			<div class="qodef-e-text">
				<?php
				// Include post title
				becca_template_part( 'blog', 'templates/parts/post-info/title', '', array( 'title_tag' => 'h2' ) );

				// Hook to include additional content after blog single content
				do_action( 'becca_action_after_blog_single_content' );
				?>
			</div>
			<div class="qodef-e-bottom-holder">
				<div class="qodef-e-left">
					<?php
                    // Include post author info
                    becca_template_part( 'blog', 'templates/parts/post-info/author' );

                    // Include post comments info
                    becca_template_part( 'blog', 'templates/parts/post-info/date' );
					?>
				</div>
				<div class="qodef-e-right qodef-e-info">
					<?php
                    if ( $additional_info_enabled  && becca_is_installed( 'core' ) ) {

                        // Include post comments
                        becca_template_part('blog', 'templates/parts/post-info/comments');

                        // Include post read more
                        becca_template_part('blog', 'templates/parts/post-info/read-more');
                    }
					?>
				</div>
                <?php
                // Include post read more
                if ( $additional_info_enabled  && becca_is_installed( 'core' ) ) {
                    ?>
                    <div class="qodef-e-additiona-bottom-info">
                        <?php
                        // Include post read more
                        becca_template_part( 'blog', 'templates/parts/post-info/tags' );
                        ?>
                    </div>
                    <?php
                }
                ?>
			</div>
		</div>
        <?php
        // Include post media
        becca_template_part( 'blog', 'templates/parts/post-info/media' );
        ?>
	</div>
</article>
