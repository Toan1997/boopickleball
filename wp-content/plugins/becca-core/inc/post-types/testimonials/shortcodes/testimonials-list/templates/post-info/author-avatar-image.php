<?php
$item_id             = get_the_ID();
$author_avatar_image = get_post_meta( $item_id, 'qodef_author_avatar_image', true );

if ( ! empty( $author_avatar_image ) ) { ?>
    <span class="qodef-e-author-avatar-image">
        <?php echo wp_get_attachment_image( $author_avatar_image, 'full' ); ?>
	</span>
<?php } ?>
