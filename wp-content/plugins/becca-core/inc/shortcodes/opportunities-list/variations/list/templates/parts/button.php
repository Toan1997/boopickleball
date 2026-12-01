<?php
$button_params['button_link'] = $item['item_link'];
$button_params['button_target'] = $item['item_link_target'];
$button_params['text'] = '';
$button_params['hide_button_text'] = 'yes';
$button_params['button_layout'] = 'textual';


if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'BeccaCore_Button_Shortcode' ) ) { ?>
    <div class="qodef-m-button">
        <?php echo BeccaCore_Button_Shortcode::call_shortcode( $button_params ); ?>
    </div>
<?php } ?>
