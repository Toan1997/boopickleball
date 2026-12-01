<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
    <?php becca_core_template_part( 'shortcodes/advanced-toggle', 'templates/parts/title', '', $params ); ?>
	<?php becca_core_template_part( 'shortcodes/advanced-toggle', 'templates/parts/switcher', '', $params ); ?>
	<div class="qodef-m-content">
		<div class="qodef-m-first qodef-e-content-holder">
			<?php
            becca_core_template_part(
				'shortcodes/advanced-toggle',
				'templates/parts/content',
				'',
				array(
					'content' => $first_section,
				)
			);
			?>
		</div>
		<div class="qodef-m-second qodef-e-content-holder">
			<?php
            becca_core_template_part(
				'shortcodes/advanced-toggle',
				'templates/parts/content',
				'',
				array(
					'content' => $second_section,
				)
			);
			?>
		</div>
	</div>
</div>
