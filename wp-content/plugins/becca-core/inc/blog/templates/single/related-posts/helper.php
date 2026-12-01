<?php

if ( ! function_exists( 'becca_core_include_blog_single_related_posts_template' ) ) {
	/**
	 * Function which includes additional module on single posts page
	 */
	function becca_core_include_blog_single_related_posts_template() {
		if ( is_single() ) {
			include_once BECCA_CORE_INC_PATH . '/blog/templates/single/related-posts/templates/related-posts.php';
		}
	}

	add_action( 'becca_related_after_blog_content', 'becca_core_include_blog_single_related_posts_template', 25 );  // permission 25 is set to define template position
}
