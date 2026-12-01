<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<div class="qodef-m-content" <?php qode_framework_inline_style( $content_styles ); ?>>
        <div class="qodef-m-content-top-inner">
            <?php becca_core_template_part( 'shortcodes/nft-info-banner', 'templates/parts/avatar-images', '', $params ); ?>
            <?php becca_core_template_part( 'shortcodes/nft-info-banner', 'templates/parts/counter-top', '', $params ); ?>
        </div>
        <div class="qodef-m-content-middle-inner">
            <?php becca_core_template_part( 'shortcodes/nft-info-banner', 'templates/parts/counter-amount', '', $params ); ?>
        </div>
        <div class="qodef-m-content-bottom-inner">
            <?php becca_core_template_part( 'shortcodes/nft-info-banner', 'templates/parts/counters-bottom', '', $params ); ?>
        </div>
        <div class="qodef-m-content-icons-inner">
            <?php becca_core_template_part( 'shortcodes/nft-info-banner', 'templates/parts/icons', '', $params ); ?>
		</div>
	</div>
</div>
