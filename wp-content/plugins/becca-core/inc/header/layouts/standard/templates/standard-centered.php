<div class="qodef-header-wrapper">
	<div class="qodef-header-logo">
		<?php
		// Include logo
		becca_core_get_header_logo_image();
		?>
	</div>
	<?php
	// Include main navigation
	becca_core_template_part( 'header', 'templates/parts/navigation' );

	// Include widget area one
	becca_core_get_header_widget_area();
	?>
</div>
