<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<div class="qodef-grid-inner">
		<?php
		// Include global masonry template from theme
		becca_core_theme_template_part( 'masonry', 'templates/sizer-gutter', '', $params['behavior'] );

		// Include items
		becca_core_template_part( 'plugins/woocommerce/shortcodes/product-author-list', 'templates/loop', '', $params );
		?>
	</div>
</div>
