<div <?php wc_product_class( $item_classes ); ?>>
	<div class="qodef-e-inner">
        <div class="qodef-e-media">
            <?php becca_core_template_part( 'plugins/woocommerce/shortcodes/product-author-list', 'templates/post-info/image', '', $params ); ?>
            <?php becca_core_template_part( 'plugins/woocommerce/shortcodes/product-author-list', 'templates/post-info/avatar-image', '', $params ); ?>
        </div>
        <div class="qodef-e-content">
            <?php becca_core_template_part( 'plugins/woocommerce/shortcodes/product-author-list', 'templates/post-info/title', '', $params ); ?>
            <?php becca_core_template_part( 'plugins/woocommerce/shortcodes/product-author-list', 'templates/post-info/nickname', '', $params ); ?>
        </div>
		<div class="qodef-e-gradient"></div>
        <a href="<?php echo get_term_link( $author_slug, 'product_author' ); ?>"></a>
	</div>
</div>
