<?php
if ( $query_result_two->have_posts() ) {
	while ( $query_result_two->have_posts() ) :
		$query_result_two->the_post();

		$params['image_dimension'] = $this_shortcode->get_list_item_image_dimension( $params );
		$params['item_classes']    = $this_shortcode->get_item_classes( $params );

		becca_core_list_sc_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'layouts/' . $layout, '', $params );
	endwhile; // End of the loop.
} else {
	// Include global posts not found
	becca_core_theme_template_part( 'content', 'templates/parts/posts-not-found' );
}

wp_reset_postdata();
