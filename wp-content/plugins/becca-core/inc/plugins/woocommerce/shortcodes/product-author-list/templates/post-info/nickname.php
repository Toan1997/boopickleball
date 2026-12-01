<?php
$nickname_tag           = isset( $nickname_tag ) && ! empty( $nickname_tag ) ? $nickname_tag : 'span';
$taxonomy_nickname_meta = get_term_meta( $author_id, 'qodef_product_author_nickname', true );
$taxonomy_nickname      = ! empty( $taxonomy_nickname_meta ) ? $taxonomy_nickname_meta : '';

if ( ! empty( $taxonomy_nickname ) ) { ?>
    <<?php echo esc_attr( $nickname_tag ); ?> class="qode-author-nickname">
		<a href="<?php echo get_term_link( $author_slug, 'product_author' ); ?>">
	        <?php echo esc_html( $taxonomy_nickname ); ?>
		</a>
    </<?php echo esc_attr( $nickname_tag ); ?>>
<?php } ?>
