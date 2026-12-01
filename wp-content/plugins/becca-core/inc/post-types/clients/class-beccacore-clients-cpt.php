<?php

if ( ! function_exists( 'becca_core_register_clients_for_meta_options' ) ) {
	/**
	 * Function that add custom post type into global meta box allowed items array for saving meta box options
	 *
	 * @param array $post_types
	 *
	 * @return array
	 */
	function becca_core_register_clients_for_meta_options( $post_types ) {
		$post_types[] = 'clients';

		return $post_types;
	}

	add_filter( 'qode_framework_filter_meta_box_save', 'becca_core_register_clients_for_meta_options' );
	add_filter( 'qode_framework_filter_meta_box_remove', 'becca_core_register_clients_for_meta_options' );
}

if ( ! function_exists( 'becca_core_add_clients_custom_post_type' ) ) {
	/**
	 * Function that adds clients custom post type
	 *
	 * @param array $cpts
	 *
	 * @return array
	 */
	function becca_core_add_clients_custom_post_type( $cpts ) {
		$cpts[] = 'BeccaCore_Clients_CPT';

		return $cpts;
	}

	add_filter( 'becca_core_filter_register_custom_post_types', 'becca_core_add_clients_custom_post_type' );
}

if ( class_exists( 'QodeFrameworkCustomPostType' ) ) {
	class BeccaCore_Clients_CPT extends QodeFrameworkCustomPostType {

		public function map_post_type() {
			$name = esc_html__( 'Clients', 'becca-core' );
			$this->set_base( 'clients' );
			$this->set_menu_position( 10 );
			$this->set_menu_icon( 'dashicons-groups' );
			$this->set_slug( 'clients' );
			$this->set_name( $name );
			$this->set_path( BECCA_CORE_CPT_PATH . '/clients' );
			$this->set_labels(
				array(
					'name'          => esc_html__( 'Becca Clients', 'becca-core' ),
					'singular_name' => esc_html__( 'Client', 'becca-core' ),
					'add_item'      => esc_html__( 'New Client', 'becca-core' ),
					'add_new_item'  => esc_html__( 'Add New Client', 'becca-core' ),
					'edit_item'     => esc_html__( 'Edit Client', 'becca-core' ),
				)
			);
			$this->set_public( false );
			$this->set_archive( false );
			$this->set_supports(
				array(
					'title',
					'thumbnail',
				)
			);
			$this->add_post_taxonomy(
				array(
					'base'          => 'clients-category',
					'slug'          => 'clients-category',
					'singular_name' => esc_html__( 'Category', 'becca-core' ),
					'plural_name'   => esc_html__( 'Categories', 'becca-core' ),
				)
			);
		}
	}
}
