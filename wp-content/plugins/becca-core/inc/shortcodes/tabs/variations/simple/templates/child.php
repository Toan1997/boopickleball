<div class="qodef-tabs-content" id="qodef-tab-<?php echo sanitize_title( $tab_title ); ?>">
    <?php

    if ( empty( $content ) && qode_framework_is_installed('elementor')) {
        $content = Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $predefined_elementor_template );
    }

    echo do_shortcode( $content );

    if ( ! empty( $tab_button_text ) && ! empty( $tab_button_link ) && class_exists( 'BeccaCore_Button_Shortcode' ) ) {

        $button_params = array(
            'button_layout' => 'textual',
            'link'          => $tab_button_link,
            'text'          => $tab_button_text,
            'target'        => $tab_button_target,
        );

        echo BeccaCore_Button_Shortcode::call_shortcode($button_params);
    }

    ?>
</div>
