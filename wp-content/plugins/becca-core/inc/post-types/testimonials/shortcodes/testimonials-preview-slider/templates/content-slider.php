<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_attr( $slider_attr, 'data-options' ); ?>>
	<ul class="swiper-wrapper">
		<?php
		// Include items
        becca_core_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'templates/loop', '', $params );
		?>
	</ul>
	<?php becca_core_template_part( 'content', 'templates/swiper-nav', '', $params ); ?>
	<?php becca_core_template_part( 'content', 'templates/swiper-pag', '', $params ); ?>
</div>
