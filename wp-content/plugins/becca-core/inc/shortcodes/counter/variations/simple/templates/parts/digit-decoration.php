<?php if ( ! empty( $digit_decoration ) && 'yes' === $digit_decoration ) { ?>
    <div class="qodef-digit-decoration" <?php qode_framework_inline_style( $digit_decoration_styles ); ?>>
        <?php becca_render_svg_icon( 'decoration' ); ?>
    </div>
<?php } ?>
