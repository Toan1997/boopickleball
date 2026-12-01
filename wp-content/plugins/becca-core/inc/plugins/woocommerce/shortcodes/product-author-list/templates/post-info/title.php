<?php
$title_tag = isset( $title_tag ) && ! empty( $title_tag ) ? $title_tag : 'h2';
?>
<?php if ( ! empty( $hide_title ) && 'no' === $hide_title ) { ?>
    <<?php echo esc_attr( $title_tag ); ?> class="qode-author-name" <?php qode_framework_inline_style( $this_shortcode->get_title_styles( $params ) ); ?>>
        <?php echo esc_html( $author_name ); ?>
    </<?php echo esc_attr( $title_tag ); ?>>
<?php } ?>
