<?php if ( ! empty( $content ) ) { ?>
	<div class="qodef-m-content">
        <?php if ( ! empty( $small_image ) ) { ?>
        <div class="qodef-m-image">
            <?php echo wp_get_attachment_image( $small_image, 'full' ); ?>
        </div>
        <?php } ?>
        <div class="qodef-m-content-inner">
            <?php echo '<' . esc_attr( $content_tag ); ?> class="qodef-e-text" <?php qode_framework_inline_style( $content_styles ); ?>>
                <?php echo esc_html( $content ); ?>
            <?php echo '</' . esc_attr( $content_tag ); ?>>
        </div>
    </div>
<?php } ?>
