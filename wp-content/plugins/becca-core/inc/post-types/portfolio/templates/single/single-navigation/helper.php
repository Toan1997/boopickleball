<?php

if ( ! function_exists( 'becca_core_include_portfolio_single_post_navigation_template' ) ) {
	/**
	 * Function which includes additional module on single portfolio page
	 */
	function becca_core_include_portfolio_single_post_navigation_template() {
		becca_core_template_part( 'post-types/portfolio', 'templates/single/single-navigation/templates/single-navigation' );
	}

	add_action( 'becca_core_action_after_portfolio_single_item', 'becca_core_include_portfolio_single_post_navigation_template' );
}
