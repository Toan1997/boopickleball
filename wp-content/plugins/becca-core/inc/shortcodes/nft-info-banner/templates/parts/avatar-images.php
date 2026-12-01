<?php if ( ! empty( $items ) ) { ?>
    <div class="qodef-e-avatar-image-holder">

        <?php foreach ( $items as $item ) { ?>
            <?php if ( ! empty( $item['author_image'] ) ) { ?>
                <div class="qodef-e-avatar-image">
                    <?php echo wp_get_attachment_image( $item['author_image'], 'full' ); ?>
                </div>
            <?php } ?>
        <?php } ?>

    </div>
<?php
}
?>
