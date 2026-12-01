<?php if ( 'no' !== $slider_pagination ) { ?>
    <div class="qodef-bottom-info">
	    <div class="swiper-pagination"></div>

        <?php
        if ( ! empty( $featured_image_left_pagination_button_text ) && ! empty( $featured_image_left_pagination_button_link ) && class_exists( 'BeccaCore_Button_Shortcode' ) ) {
            $button_params = array(
                'button_layout' => 'textual',
                'link'          => $featured_image_left_pagination_button_link,
                'text'          => $featured_image_left_pagination_button_text,
            );
        ?>
            <div class="qodef-m-button">
                <?php echo BeccaCore_Button_Shortcode::call_shortcode( $button_params ); ?>
            </div>
        <?php } ?>
    </div>
<?php } ?>
