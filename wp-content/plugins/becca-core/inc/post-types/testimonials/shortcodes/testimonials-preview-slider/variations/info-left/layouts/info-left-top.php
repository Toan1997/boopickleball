<li <?php wc_product_class( $item_classes ); ?>>
	<div class="qodef-e-inner">
        <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/image', '', $params ); ?>
		<div class="qodef-e-content">
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/rating', '', $params ); ?>
			<?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/title', '', $params ); ?>
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/text', '', $params ); ?>
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/button', '', $params ); ?>
			<?php
			// Hook to include additional content inside product list item content
			do_action( 'becca_core_action_testimonials_preview_slider_item_additional_content' );
			?>
		</div>
	</div>
</li>
