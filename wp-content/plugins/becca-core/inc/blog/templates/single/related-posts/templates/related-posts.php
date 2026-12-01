<?php
$post_id       = get_the_ID();
$is_enabled    = becca_core_get_post_value_through_levels( 'qodef_blog_single_enable_related_posts' );
$related_posts = becca_core_get_custom_post_type_related_posts( $post_id, becca_core_get_blog_single_post_taxonomies( $post_id ) );

if ( 'yes' === $is_enabled && ! empty( $related_posts ) && class_exists( 'BeccaCore_Blog_List_Shortcode' ) ) { ?>
	<div id="qodef-related-posts">
        <h3 class="qodef-e-related-title">
            <?php esc_html_e('Related Articles', 'becca-core');?>
        </h3>
		<?php
		$params = apply_filters(
			'becca_core_filter_blog_single_related_posts_params',
			array(
                'custom_class'      => 'qodef--no-bottom-space',
                'layout'            => 'classic',
                'columns'           => '4',
                'posts_per_page'    => 4,
                'additional_params' => 'id',
                'post_ids'          => $related_posts['items'],
                'title_tag'         => 'h5',
                'excerpt_length'    => '0',
			)
		);

		echo BeccaCore_Blog_List_Shortcode::call_shortcode( $params );
		?>
	</div>
<?php } ?>
