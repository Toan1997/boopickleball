<?php if ( ! empty( $button_params ) && ! empty( $button_params['link'] ) && class_exists( 'BeccaCore_Button_Shortcode' ) ) { ?>
    <div class="qodef-m-button clear">
        <?php echo BeccaCore_Button_Shortcode::call_shortcode( $button_params ); ?>
    </div>
<?php } ?>
