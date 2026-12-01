<div <?php qode_framework_class_attribute( $item_classes ); ?>>
    <div class="qodef-e-inner" <?php qode_framework_inline_style( $inner_styles ); ?>>
        <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/author-avatar-image', '', $params ); ?>
		<div class="qodef-e-content">
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/title', '', $params ); ?>
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/rating', '', $params ); ?>
			<?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/text', '', $params ); ?>
			<?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/author', '', $params ); ?>
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/author-logo-image', '', $params ); ?>
		</div>
	</div>
</div>
