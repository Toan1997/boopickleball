<?php if ( ! empty( $main_title ) ) { ?>
    <<?php echo esc_attr( $main_title_tag ); ?> class="qodef-m-title" <?php qode_framework_inline_style( $main_title_styles ); ?>>
        <?php echo qode_framework_wp_kses_html( 'content', $main_title ); ?>
    </<?php echo esc_attr( $main_title_tag ); ?>>
<?php } ?>
