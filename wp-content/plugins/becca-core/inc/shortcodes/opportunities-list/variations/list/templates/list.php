<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<div class="qodef-m-items">
		<?php
		foreach ( $items as $item ) { ?>
            <div class="qodef-item-holder">
            <?php
			becca_core_template_part( 'shortcodes/opportunities-list', 'variations/list/templates/parts/item', '', array_merge( $params, array( 'item' => $item ) ) );
            becca_core_template_part( 'shortcodes/opportunities-list', 'variations/list/templates/parts/item-text', '', array_merge( $params, array( 'item' => $item ) ) );
            becca_core_template_part( 'shortcodes/opportunities-list', 'variations/list/templates/parts/button', '', array_merge( $params, array( 'item' => $item ) ) );
            ?>
            </div>
            <?php
		}
		?>
	</div>
</div>
