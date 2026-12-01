<?php

if ( ! function_exists( 'becca_core_register_portfolio_for_meta_options' ) ) {
	/**
	 * Function that add custom post type into global meta box allowed items array for saving meta box options
	 *
	 * @param array $post_types
	 *
	 * @return array
	 */
	function becca_core_register_portfolio_for_meta_options( $post_types ) {
		$post_types[] = 'portfolio-item';

		return $post_types;
	}

	add_filter( 'qode_framework_filter_meta_box_save', 'becca_core_register_portfolio_for_meta_options' );
	add_filter( 'qode_framework_filter_meta_box_remove', 'becca_core_register_portfolio_for_meta_options' );
}

if ( ! function_exists( 'becca_core_add_portfolio_custom_post_type' ) ) {
	/**
	 * Function that adds portfolio custom post type
	 *
	 * @param array $cpts
	 *
	 * @return array
	 */
	function becca_core_add_portfolio_custom_post_type( $cpts ) {
		$cpts[] = 'BeccaCore_Portfolio_CPT';

		return $cpts;
	}

	add_filter( 'becca_core_filter_register_custom_post_types', 'becca_core_add_portfolio_custom_post_type' );
}

if ( class_exists( 'QodeFrameworkCustomPostType' ) ) {
	class BeccaCore_Portfolio_CPT extends QodeFrameworkCustomPostType {

		public function map_post_type() {
			$name = esc_html__( 'Portfolio', 'becca-core' );
			$this->set_base( 'portfolio-item' );
			$this->set_menu_position( 10 );
			$this->set_menu_icon( 'dashicons-format-gallery' );
			$this->set_slug( 'portfolio-item' );
			$this->set_name( $name );
			$this->set_path( BECCA_CORE_CPT_PATH . '/portfolio' );
			$this->set_labels(
				array(
					'name'          => esc_html__( 'Becca Portfolio', 'becca-core' ),
					'singular_name' => esc_html__( 'Portfolio Item', 'becca-core' ),
					'add_item'      => esc_html__( 'New Portfolio Item', 'becca-core' ),
					'add_new_item'  => esc_html__( 'Add New Portfolio Item', 'becca-core' ),
					'edit_item'     => esc_html__( 'Edit Portfolio Item', 'becca-core' ),
				)
			);
			$this->add_post_taxonomy(
				array(
					'base'          => 'portfolio-category',
					'slug'          => 'portfolio-category',
					'singular_name' => esc_html__( 'Category', 'becca-core' ),
					'plural_name'   => esc_html__( 'Categories', 'becca-core' ),
				)
			);
			$this->add_post_taxonomy(
				array(
					'base'          => 'portfolio-tag',
					'slug'          => 'portfolio-tag',
					'singular_name' => esc_html__( 'Tag', 'becca-core' ),
					'plural_name'   => esc_html__( 'Tags', 'becca-core' ),
				)
			);
		}
	}
}
