<?php
$taxonomy_image_meta = get_term_meta( $author_id, 'qodef_product_author_avatar_image', true );
$taxonomy_image      = ! empty( $taxonomy_image_meta ) ? $taxonomy_image_meta : '';

if ( ! empty( $taxonomy_image ) ) { ?>
    <?php
        $image_dimension     = isset( $image_dimension ) && ! empty( $image_dimension ) ? esc_attr( $image_dimension['size'] ) : 'full';
        $custom_image_width  = isset( $custom_image_width ) && '' !== $custom_image_width ? intval( $custom_image_width ) : 0;
        $custom_image_height = isset( $custom_image_height ) && '' !== $custom_image_height ? intval( $custom_image_height ) : 0;
	?>
    <div class="qodef-avatar-image-holder">
        <?php echo becca_core_get_list_shortcode_item_image( $image_dimension, $taxonomy_image, $custom_image_width, $custom_image_height ); ?>

        <?php
            // author badge
            becca_core_template_part( 'plugins/woocommerce/shortcodes/product-author-list', 'templates/post-info/author-badge', '', $params );
        ?>
    </div>
<?php } ?>
