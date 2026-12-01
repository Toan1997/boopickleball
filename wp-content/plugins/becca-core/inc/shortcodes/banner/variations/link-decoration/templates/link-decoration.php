<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_style( $content_styles ); ?>>
	<?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/image', '', $params ); ?>
	<div class="qodef-m-content">
		<div class="qodef-m-content-inner">
            <div class="qodef-title-holder">
                <?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/subtitle', '', $params ); ?>
                <?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/title', '', $params ); ?>
                <?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/button', '', $params ); ?>
            </div>
            <div class="qodef-banner-description">
                <?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/text', '', $params ); ?>
            </div>
        </div>
	</div>
	<span class="qodef-banner-decoration-1 qodef-parallax-item"></span>
	<span class="qodef-banner-decoration-2 qodef-parallax-item"></span>
	<?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/link', '', $params ); ?>
</div>
