<?php
$contact_button_link = becca_core_get_post_value_through_levels( 'qodef_contact_button_link' );
?>
<div id="qodef-contact-button-holder">
	<div class="qodef-contact-button-inner">
		<?php
		$button_params = array(
			'link' => $contact_button_link,
			'text'          => esc_html__( 'Say Hi!', 'becca-core' ),
			'button_layout' => 'textual'
		);
		?>
        <div class="qodef-m-button">
            <p class="qodef-contact-button-icon">
                &#128522;
            </p>
            <?php echo BeccaCore_Button_Shortcode::call_shortcode( $button_params ); ?>
        </div>
	</div>
</div>