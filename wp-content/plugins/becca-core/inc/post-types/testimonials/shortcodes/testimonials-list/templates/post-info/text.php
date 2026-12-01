<?php
$text_tag = isset( $text_tag ) && ! empty( $text_tag ) ? $text_tag : 'h3';
$text     = get_post_meta( get_the_ID(), 'qodef_testimonials_text', true );

if ( ! empty( $text ) ) { ?>
    <<?php echo esc_attr( $text_tag ); ?> itemprop="description" class="qodef-e-text">
        <?php echo esc_html( $text ); ?>
    </<?php echo esc_attr( $text_tag ); ?>>
<?php } ?>
