<li <?php wc_product_class( $item_classes ); ?>>
	<div class="qodef-e-inner">
		<?php if ( has_post_thumbnail() ) { ?>
			<div class="qodef-e-media">
				<?php becca_core_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/post-info/image', '', $params ); ?>
				<div class="qodef-e-media-inner">
					<div class="qodef-e-actions">
						<?php
						becca_core_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/post-info/add-to-cart' );

						// Hook to include additional content inside product list item image
						do_action( 'becca_core_action_shifting_product_list_item_additional_hover_content' );
						?>
					</div>
				</div>
				<?php becca_core_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/post-info/link' ); ?>
			</div>
		<?php } ?>
		<div class="qodef-e-content">
			<?php becca_core_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/post-info/title', '', $params ); ?>
			<?php becca_core_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/post-info/rating', '', $params ); ?>
			<?php becca_core_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/post-info/price', '', $params ); ?>
			<?php
			// Hook to include additional content inside product list item content
			do_action( 'becca_core_action_shifting_product_list_item_additional_content' );
			?>
		</div>
	</div>
</li>
