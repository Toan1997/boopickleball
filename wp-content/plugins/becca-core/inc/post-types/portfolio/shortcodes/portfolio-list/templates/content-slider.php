<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_attr( $slider_attr, 'data-options' ); ?>>
    <?php
    // include top info
    becca_core_template_part( 'post-types/portfolio/shortcodes/portfolio-list', 'templates/top-info', '', $params );
    ?>
	<div class="swiper-wrapper">
		<?php
		// Include items
		becca_core_template_part( 'post-types/portfolio/shortcodes/portfolio-list', 'templates/loop', '', $params );
		?>
	</div>
	<?php becca_core_template_part( 'content', 'templates/swiper-nav', '', $params ); ?>
	<?php becca_core_template_part( 'content', 'templates/swiper-pag', '', $params ); ?>
</div>
<?php becca_core_template_part( 'post-types/portfolio/shortcodes/portfolio-list', 'templates/post-info/cursor-holder', '', $params )?>
