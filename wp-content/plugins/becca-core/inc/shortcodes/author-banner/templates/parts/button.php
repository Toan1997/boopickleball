<?php if ( class_exists( 'BeccaCore_Button_Shortcode' ) && ! empty( $button_text ) ) { ?>
	<div class="qodef-m-button">
		<?php
            $button_params = array(
            'link'          => $button_link,
            'target'        => $button_link_target,
            'button_layout' => 'textual',
            'text'          => $button_text,
            );

            echo BeccaCore_Button_Shortcode::call_shortcode( $button_params );
        ?>
	</div>
<?php } ?>
