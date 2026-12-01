<div <?php qode_framework_class_attribute( $item_classes ); ?>>
	<div class="qodef-e-inner">
		<div class="qodef-e-content">
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/title', '', $params ); ?>
            <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/rating', '', $params ); ?>
			<?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/text', '', $params ); ?>
			<div class="qodef-e-author-holder">
                <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/author-avatar-image', '', $params ); ?>
                <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/author', '', $params ); ?>
            </div>
		</div>
	</div>
</div>
