<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
    <div class="qodef-holder-inner">
        <?php becca_core_template_part( 'shortcodes/author-banner', 'templates/parts/image', '', $params ); ?>
        <div class="qodef-m-content">
            <div class="qodef-m-content-inner">
                <div class="qodef-m-author-holder">
                    <div class="qodef-m-text-content">
                        <?php becca_core_template_part( 'shortcodes/author-banner', 'templates/parts/title', '', $params ); ?>
                        <?php becca_core_template_part( 'shortcodes/author-banner', 'templates/parts/label', '', $params ); ?>
                    </div>
                </div>
                <div class="qodef-m-text-bottom">
                    <?php becca_core_template_part( 'shortcodes/author-banner', 'templates/parts/text', '', $params ); ?>
                    <?php becca_core_template_part( 'shortcodes/author-banner', 'templates/parts/button', '', $params ); ?>
                </div>
            </div>
        </div>
    </div>
</div>
