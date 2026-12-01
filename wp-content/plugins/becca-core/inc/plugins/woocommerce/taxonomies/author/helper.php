<?php

if ( ! function_exists( 'becca_core_woo_set_author_taxonomy_page_title_text' ) ) {
	/**
	 * Function that returns current page title text for WooCommerce pages
	 *
	 * @param string $title
	 *
	 * @return string
	 */
function becca_core_woo_set_author_taxonomy_page_title_text( $title ) {

	if ( is_tax( 'product_author' ) ) {
		$taxonomy_slug = 'product_author';
		$taxonomy      = get_term( get_queried_object_id(), $taxonomy_slug );

		if ( ! empty( $taxonomy ) ) {
			$title = esc_html( $taxonomy->name );
		}
	}

	return $title;
}

	add_filter( 'becca_filter_page_title_text', 'becca_core_woo_set_author_taxonomy_page_title_text' );
}

if ( ! function_exists( 'becca_core_woo_author_taxonomy_breadcrumbs_title' ) ) {
	/**
	 * Improve main breadcrumb template with additional cases
	 *
	 * @param string|html $wrap_child
	 * @param array       $settings
	 *
	 * @return string|html
	 */
	function becca_core_woo_author_taxonomy_breadcrumbs_title( $wrap_child, $settings ) {
		if ( is_tax( 'product_author' ) ) {
			$wrap_child  = '';
			$term_object = get_term( get_queried_object_id(), 'product_author' );

			if ( isset( $term_object->parent ) && 0 !== $term_object->parent ) {
				$parent      = get_term( $term_object->parent );
				$wrap_child .= sprintf( $settings['link'], get_term_link( $parent->term_id ), $parent->name ) . $settings['separator'];
			}

			$wrap_child .= sprintf( $settings['current_item'], single_cat_title( '', false ) );

		}

		return $wrap_child;
	}

	add_filter( 'becca_core_filter_breadcrumbs_content', 'becca_core_woo_author_taxonomy_breadcrumbs_title', 10, 2 );
}

if ( ! function_exists( 'becca_core_set_woo_autor_taxonomy_sidebar_layout' ) ) {
	/**
	 * Function that return sidebar layout
	 *
	 * @param string $layout
	 *
	 * @return string
	 */
	function becca_core_set_woo_autor_taxonomy_sidebar_layout( $layout ) {

		if ( is_tax( 'product_author' ) ) {
			$option = becca_get_post_value_through_levels( 'qodef_woo_product_list_sidebar_layout' );

			if ( isset( $option ) && ! empty( $option ) ) {
				$layout = $option;
			}
		}

		return $layout;
	}

	add_filter( 'becca_filter_sidebar_layout', 'becca_core_set_woo_autor_taxonomy_sidebar_layout' );
}

if ( ! function_exists( 'becca_core_set_woo_author_taxonomy_custom_sidebar_name' ) ) {
	/**
	 * Function that return sidebar name
	 *
	 * @param string $sidebar_name
	 *
	 * @return string
	 */
	function becca_core_set_woo_author_taxonomy_custom_sidebar_name( $sidebar_name ) {

		if ( is_tax( 'product_author' ) ) {
			$option = becca_get_post_value_through_levels( 'qodef_woo_product_list_custom_sidebar' );

			if ( isset( $option ) && ! empty( $option ) ) {
				$sidebar_name = $option;
			}
		}

		return $sidebar_name;
	}

	add_filter( 'becca_filter_sidebar_name', 'becca_core_set_woo_author_taxonomy_custom_sidebar_name' );
}
