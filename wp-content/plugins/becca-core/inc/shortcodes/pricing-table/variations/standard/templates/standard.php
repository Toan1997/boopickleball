<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<div class="qodef-m-inner" <?php qode_framework_inline_style( $holder_styles ); ?>>
		<div class="qodef-m-top-content">
            <?php becca_core_template_part( 'shortcodes/pricing-table', 'templates/parts/title', '', $params ); ?>
            <?php becca_core_template_part( 'shortcodes/pricing-table', 'templates/parts/featured-text', '', $params ); ?>
        </div>
		<?php becca_core_template_part( 'shortcodes/pricing-table', 'templates/parts/price', '', $params ); ?>
		<?php becca_core_template_part( 'shortcodes/pricing-table', 'templates/parts/features', '', $params ); ?>
        <div class="qodef-m-bottom-content">
            <?php becca_core_template_part( 'shortcodes/pricing-table', 'templates/parts/content', '', $params ); ?>
            <?php becca_core_template_part( 'shortcodes/pricing-table', 'templates/parts/button', '', $params ); ?>
        </div>
	</div>
</div>
