<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_style( $holder_styles ); ?>>
	<div class="qodef-grid-inner qodef-process-holder">
		<?php $i = 1; ?>
		<?php foreach ( $items as $item ) { ?>
			<div class="qodef-grid-item qodef-process-item-holder">
				<div class="qodef-process-item" <?php qode_framework_inline_style( $this_shortcode->get_box_styles( $item ) ); ?>>
					<?php if ( ! empty( $show_images ) && 'yes' === $show_images ) { ?>
						<div class="qodef-e-media">
                            <?php becca_core_template_part( 'shortcodes/process', 'templates/parts/image', '', $item ); ?>
						</div>
					<?php } ?>

                    <?php becca_core_template_part( 'shortcodes/process', 'templates/parts/label', '', $item ); ?>

					<div class="qodef-process-content">
						<?php becca_core_template_part( 'shortcodes/process', 'templates/parts/title', '', $item ); ?>
					</div>
					<div class="qodef-m-item-text">
						<?php becca_core_template_part( 'shortcodes/process', 'templates/parts/content', '', $item ); ?>
					</div>
				</div>
                <?php becca_core_template_part( 'shortcodes/process', 'templates/parts/link', '', $item ); ?>
			</div>
			<?php
			$i ++;
		}
		?>
	</div>
</div>
