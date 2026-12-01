<li <?php wc_product_class( $item_classes ); ?>>
	<div class="qodef-e-inner">
		<?php if ( has_post_thumbnail() ) { ?>
			<div class="qodef-e-media-image">
				<?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/mark' ); ?>
				<?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/image', '', $params ); ?>
				<div class="qodef-e-media-image-inner">
					<?php
					becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/add-to-cart' );

					// Hook to include additional content inside product list item image
					do_action( 'becca_core_action_testimonials_preview_slider_item_additional_image_content' );
					?>
				</div>
				<?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/link' ); ?>
			</div>
		<?php } ?>
		<div class="qodef-e-content">
			<?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/title', '', $params ); ?>
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'post-info/text', '', $params ); ?>
			<?php
			// Hook to include additional content inside product list item content
			do_action( 'becca_core_action_testimonials_preview_slider_item_additional_content' );
			?>
		</div>
	</div>
</li>
