<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_style( $content_styles ); ?>>
	<?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/image', '', $params ); ?>
	<div class="qodef-m-content">
		<div class="qodef-m-content-inner">
			<?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/subtitle', '', $params ); ?>
			<?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/title', '', $params ); ?>
			<?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/text', '', $params ); ?>
            <?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/button', '', $params ); ?>
		</div>
	</div>
	<?php becca_core_template_part( 'shortcodes/banner', 'templates/parts/link', '', $params ); ?>
</div>
