<?php
// Hook to include additional content before page content holder
do_action( 'becca_action_before_page_content_holder' );
?>
<main id="qodef-page-content" class="qodef-grid qodef-layout--template <?php echo esc_attr( becca_get_page_grid_sidebar_classes() ); ?> <?php echo esc_attr( becca_get_grid_gutter_classes() ); ?>" role="main">
	<div class="qodef-grid-inner">
		<?php
		// Include search template
		echo apply_filters( 'becca_filter_search_archive_template', becca_get_template_part( 'search', 'templates/search' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		// Include page content sidebar
		becca_template_part( 'sidebar', 'templates/sidebar' );
		?>
	</div>
</main>
<?php
// Hook to include additional content after main page content holder
do_action( 'becca_action_after_page_content_holder' );
?>
