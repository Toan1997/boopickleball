<?php

if ( ! function_exists( 'qode_register_author_woocommerce_taxonomy' ) ) {
    /**
     * Function for registering Author taxonomy for WooCommerce Product
     */
    function qode_register_author_woocommerce_taxonomy() {

        register_taxonomy(
            'product_author',
            apply_filters( 'woocommerce_taxonomy_objects_product_author', array( 'product' ) ),
            apply_filters(
                'woocommerce_taxonomy_args_product_author',
                array(
                    'hierarchical'          => true,
                    'update_count_callback' => '_wc_term_recount',
                    'label'                 => __( 'Authors', 'becca-core' ),
                    'labels'                => array(
                        'name'              => __( 'Product Author', 'becca-core' ),
                        'singular_name'     => __( 'Author', 'becca-core' ),
                        'menu_name'         => _x( 'Authors', 'Admin menu name', 'becca-core' ),
                        'search_items'      => __( 'Search Authors', 'becca-core' ),
                        'all_items'         => __( 'All Authors', 'becca-core' ),
                        'parent_item'       => __( 'Parent Author', 'becca-core' ),
                        'parent_item_colon' => __( 'Parent Author:', 'becca-core' ),
                        'edit_item'         => __( 'Edit Author', 'becca-core' ),
                        'update_item'       => __( 'Update Author', 'becca-core' ),
                        'add_new_item'      => __( 'Add new Author', 'becca-core' ),
                        'new_item_name'     => __( 'New Author name', 'becca-core' ),
                        'not_found'         => __( 'No Authors found', 'becca-core' ),
                    ),
                    'show_ui'               => true,
                    'query_var'             => true,
                    'capabilities'          => array(
                        'manage_terms' => 'manage_product_terms',
                        'edit_terms'   => 'edit_product_terms',
                        'delete_terms' => 'delete_product_terms',
                        'assign_terms' => 'assign_product_terms',
                    ),
                    'rewrite'               => array(
                        'slug'         => 'product-author',
                        'with_front'   => false,
                        'hierarchical' => true,
                    ),
                )
            )
        );
    }

    add_action( 'init', 'qode_register_author_woocommerce_taxonomy' );
}

if ( ! function_exists( 'becca_core_add_author_taxonomy_options' ) ) {
    /**
     * Function that add general taxonomy options for this module
     */
    function becca_core_add_author_taxonomy_options() {
        $qode_framework = qode_framework_get_framework_root();

        $page = $qode_framework->add_options_page(
            array(
                'scope' => array( 'product_author' ),
                'type'  => 'taxonomy',
                'slug'  => 'product-author',
            )
        );

        if ( $page ) {
            $page->add_field_element(
                array(
                    'field_type' => 'text',
                    'name'       => 'qodef_product_author_nickname',
                    'title'      => esc_html__( 'Author Nickname', 'becca-core' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type' => 'image',
                    'name'       => 'qodef_product_author_featured_image',
                    'title'      => esc_html__( 'Author Featured Image', 'becca-core' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type' => 'image',
                    'name'       => 'qodef_product_author_avatar_image',
                    'title'      => esc_html__( 'Author Avatar Image', 'becca-core' ),
                )
            );

            $page->add_field_element(
                array(
                    'field_type'    => 'select',
                    'name'          => 'qodef_product_author_badge',
                    'title'         => esc_html__( 'Author Badge', 'becca-core' ),
                    'options'       => array(
                        ''         => esc_html__( 'None', 'becca-core' ),
                        'trending' => esc_html__( 'Trending', 'becca-core' ),
                    ),
                    'default_value' => '',
                )
            );

            $page->add_field_element(
                array(
                    'field_type'  => 'select',
                    'name'        => 'qodef_product_author_masonry_size',
                    'title'       => esc_html__( 'Image Size', 'becca-core' ),
                    'description' => esc_html__( 'Choose image size for list shortcode item if masonry layout > fixed image size is selected in product author list shortcode', 'becca-core' ),
                    'options'     => becca_core_get_select_type_options_pool( 'masonry_image_dimension' ),
                )
            );
        }
    }

    add_action( 'becca_core_action_register_cpt_tax_fields', 'becca_core_add_author_taxonomy_options' );
}