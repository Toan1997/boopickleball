<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_style( $holder_styles ); ?>>
	<div class="qodef-m-inner">
        <?php
            if ( 'no' === $hide_icon){
        ?>
        <p class="qodef-decoration-icon-holder">
            <span class="qodef-decoration-icon-inner">&#128075;</span>
        </p>
        <?php
            }
        ?>
		<?php becca_core_template_part( 'shortcodes/call-to-action', 'templates/parts/content', '', $params ); ?>
		<?php becca_core_template_part( 'shortcodes/call-to-action', 'templates/parts/button', '', $params ); ?>
	</div>
</div>
