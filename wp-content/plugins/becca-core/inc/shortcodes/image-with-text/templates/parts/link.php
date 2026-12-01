<?php if ( 'open-popup' === $image_action ) { ?>
    <a  itemprop="url" class="qodef-m-image-with-text-link" target="<?php echo esc_attr( $link_target ); ?>" href="<?php echo esc_url( $link_url ); ?>"></a>
<?php } elseif ( 'custom-link' === $image_action && ! empty( $image_link ) ) {?>

<a itemprop="url" href="<?php echo esc_url( $image_link ); ?>" class="qodef-m-image-with-text-link"  target="<?php echo esc_attr( $image_target ); ?>"></a>
<?php } ?>