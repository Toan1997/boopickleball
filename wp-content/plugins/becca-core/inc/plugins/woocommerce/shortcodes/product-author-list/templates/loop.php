<?php

if ( ! empty( $taxonomy_items ) ) {
	foreach ( $taxonomy_items as $taxonomy_item ) {
		$params['author_slug']   = $taxonomy_item->slug;
		$params['author_name']   = $taxonomy_item->name;
		$params['author_id']     = $taxonomy_item->term_id;
		$params['image_dimension'] = $this_shortcode->get_image_dimension( $params );
		$params['item_classes']    = $this_shortcode->get_item_classes( $params );

		becca_core_list_sc_template_part( 'plugins/woocommerce/shortcodes/product-author-list', 'layouts/' . $layout, '', $params );
	}
} else {
	// Include global posts not found
	becca_core_theme_template_part( 'content', 'templates/parts/posts-not-found' );
}
