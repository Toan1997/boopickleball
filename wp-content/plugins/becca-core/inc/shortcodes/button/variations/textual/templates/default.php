<a <?php qode_framework_class_attribute( $holder_classes ); ?> href="<?php echo esc_url( $link ); ?>" target="<?php echo esc_attr( $target ); ?>" <?php qode_framework_inline_attrs( $data_attrs ); ?> <?php qode_framework_inline_style( $styles ); ?>>
    <?php if ( ! empty( $hide_button_text ) && 'no' === $hide_button_text ) { ?>
	    <span class="qodef-m-text"><?php echo esc_html( $text ); ?></span>
    <?php } ?>
    <?php becca_core_render_svg_icon( 'button-arrow' ); ?>
</a>
