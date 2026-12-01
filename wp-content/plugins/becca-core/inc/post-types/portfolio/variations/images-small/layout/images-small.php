<?php
// Hook to include additional content before portfolio single item
do_action( 'becca_core_action_before_portfolio_single_item' );
?>
	<article <?php post_class( 'qodef-portfolio-single-item qodef-variations--small qodef-e' ); ?>>
		<div class="qodef-e-inner">
			<div class="qodef-e-content qodef-grid qodef-layout--template qodef-grid-template--8-4 <?php echo becca_core_get_grid_gutter_classes(); ?>">
				<div class="qodef-grid-inner">
                    <div class="qodef-grid-item qodef-col--content">
                        <div class="qodef-ps-image-holder">
                            <div class="qodef-media">
                                <?php becca_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/media' ); ?>
                            </div>
                        </div>
                    </div>
					<div class="qodef-grid-item qodef-col--sidebar">
                        <div class="qodef-ps-info-holder qodef-ps-info-sticky-holder">
                            <?php becca_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/title', 'small' ); ?>
                            <?php becca_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/content' ); ?>
                            <div class="qodef-portfolio-info">
                                <?php becca_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/categories' ); ?>
                                <?php becca_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/custom-fields' ); ?>
                                <?php becca_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/tags' ); ?>
                                <?php becca_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/social-share' ); ?>
                            </div>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</article>
<?php
// Hook to include additional content after portfolio single item
do_action( 'becca_core_action_after_portfolio_single_item' );
?>
