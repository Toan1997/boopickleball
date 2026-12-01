<?php if ( ! empty( $items ) ) { ?>
    <?php foreach ( $items as $item ) { ?>
        <?php if ( ! empty( $item['svg_icon'] ) ) { ?>
            <span class="qodef-icon-holder">
                <span class="qodef-m-svg" <?php echo qode_framework_get_inline_style( $this_shortcode->get_svg_styles( $item ) ); ?>>
                    <?php echo qode_framework_wp_kses_html( 'html', $item['svg_icon'] ); ?>
                </span>
            </span>
        <?php } ?>
    <?php } ?>
<?php
}
?>
