<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<div class="qodef-process-holder">
		<?php $i = 1; ?>
		<?php foreach ( $items as $item ) { ?>
		<div class="qodef-process-item-holder">
			<div class="qodef-process-item" <?php qode_framework_inline_style( $this_shortcode->get_box_styles( $item ) ); ?>>
				<?php if ( ! empty( $show_images ) && 'yes' === $show_images ) { ?>
                    <?php becca_core_template_part( 'shortcodes/process', 'templates/parts/image', '', $item ); ?>
				<?php } ?>

                <?php becca_core_template_part( 'shortcodes/process', 'templates/parts/label', '', $item ); ?>

				<div class="qodef-process-content">
					<?php becca_core_template_part( 'shortcodes/process', 'templates/parts/title', '', $item ); ?>
					<div class="qodef-m-item-text">
						<?php becca_core_template_part( 'shortcodes/process', 'templates/parts/content', '', $item ); ?>
					</div>
				</div>
			</div>
		</div>
			<?php
			$i ++;
		}
		?>
	</div>
</div>
