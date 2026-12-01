<?php
    $button_link = get_post_meta( get_the_ID(), 'qodef_author_button_link', true );
    $button_text = get_post_meta( get_the_ID(), 'qodef_author_button_text', true );

    $button_params = array(
        'button_layout' => 'textual',
        'link'          => $button_link,
        'text'          => $button_text,
    );

if ( ! empty( $button_params['text'] ) && ! empty( $button_params['link'] ) && class_exists( 'BeccaCore_Button_Shortcode' ) ) { ?>
    <div class="qodef-m-button">
        <?php echo BeccaCore_Button_Shortcode::call_shortcode( $button_params ); ?>
    </div>
<?php } ?>
