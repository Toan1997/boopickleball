<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
    <div class="qodef-e-inner">
        <?php
        if ( count( $image_params ) ) {
            becca_core_template_part( 'shortcodes/image-with-text', 'templates/parts/image', '', $params );
        }
        ?>
        <div class="qodef-m-content">
            <?php becca_core_template_part( 'shortcodes/image-with-text', 'templates/parts/title', '', $params ); ?>
            <?php becca_core_template_part( 'shortcodes/image-with-text', 'templates/parts/text', '', $params ); ?>
            <?php becca_core_template_part( 'shortcodes/image-with-text', 'templates/parts/button', '', $params ); ?>
        </div>
    </div>
    <?php becca_core_template_part( 'shortcodes/image-with-text', 'templates/parts/link', '', $params ); ?>
</div>
