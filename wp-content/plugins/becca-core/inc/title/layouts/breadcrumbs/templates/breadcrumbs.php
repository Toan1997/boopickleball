<?php
// Load title image template
becca_core_get_page_title_image();
?>
<div class="qodef-m-content <?php echo esc_attr( becca_core_get_page_title_content_classes() ); ?>">
	<?php
	// Load breadcrumbs template
	becca_core_breadcrumbs();
	?>
</div>
