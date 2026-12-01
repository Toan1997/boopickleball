<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_attr( $slider_attr, 'data-options' ); ?>>
    <?php becca_core_list_sc_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'post-info/static-title', '', $params ); ?>
	<div class="swiper-wrapper">
		<?php
		// Include items
		becca_core_template_part( 'post-types/testimonials/shortcodes/testimonials-list', 'templates/loop', '', $params );
		?>
	</div>
    <?php
    if ( ! empty( $layout ) && 'featured-image-left' === $layout ) {
        becca_core_template_part('post-types/testimonials/shortcodes/testimonials-list', 'templates/post-info/swiper-pag', '', $params);
    } else {
        becca_core_template_part('content', 'templates/swiper-pag', '', $params);
    }
    ?>
</div>
<?php becca_core_template_part( 'content', 'templates/swiper-nav', '', $params ); ?>
