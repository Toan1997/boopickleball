<?php
$item_id      = get_the_ID();
$author_image = get_post_meta( $item_id, 'qodef_author_logo_image', true );

if ( ! empty( $author_image ) ) { ?>
    <span class="qodef-e-author-image">
        <?php echo wp_get_attachment_image( $author_image, 'full' ); ?>
	</span>
<?php } ?>
