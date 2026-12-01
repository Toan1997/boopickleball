<div class="qodef-m-item qodef-e">
	<?php if ( ! empty( $item['item_title'] ) ) { ?>
		<<?php echo esc_attr( $item['item_title_tag'] ); ?> class="qodef-e-title" <?php qode_framework_inline_style( $this_shortcode->get_title_styles( $item ) ); ?>>
		<?php
		    esc_html_e($item['item_title']);
		?>
		</<?php echo esc_attr( $item['item_title_tag'] ); ?>>
	<?php } ?>
</div>
