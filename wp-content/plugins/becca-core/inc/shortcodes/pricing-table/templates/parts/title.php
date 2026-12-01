<?php if ( ! empty( $title ) ) { ?>
	<div class="qodef-m-title">
        <<?php echo esc_attr( $title_tag ); ?> class="qodef-e-title" <?php qode_framework_inline_style( $title_styles ); ?>>
            <?php echo qode_framework_wp_kses_html( 'content', $title ); ?>
        </<?php echo esc_attr( $title_tag ); ?>>
        <?php if ( ! empty( $title_image ) ) {
            echo wp_get_attachment_image( $title_image, 'full' );
        } ?>
	</div>
<?php } ?>
