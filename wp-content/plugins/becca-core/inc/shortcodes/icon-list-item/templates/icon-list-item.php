<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_style( $holder_styles ); ?>>
	<<?php echo esc_attr( $title_tag ); ?> class="qodef-e-title" <?php qode_framework_inline_style( $title_styles ); ?>>
		<?php if ( ! empty( $link ) ) : ?>
			<a itemprop="url" href="<?php echo esc_url( $link ); ?>" target="<?php echo esc_attr( $target ); ?>">
		<?php endif; ?>
                <?php
                    if ('no' === $hide_icon) {
                ?>
                <span class="qodef-list-item-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="7" viewBox="0 0 9 7"><defs><style>.list-item-svg-1{fill:#fff;}</style></defs><polygon class="list-item-svg-1" points="7.615 0 3.461 4.2 1.385 2.101 0 3.5 3.461 7 9 1.4 7.615 0"/></svg>
                </span>
                <?php
                    }
                ?>
			<span class="qodef-e-title-inner">
				<?php becca_core_template_part( 'shortcodes/icon-list-item', 'templates/parts/' . $icon_type, '', $params ); ?>
				<span class="qodef-e-title-text"><?php echo esc_html( $title ); ?></span>
			</span>
		<?php if ( ! empty( $link ) ) : ?>
			</a>
		<?php endif; ?>
	</<?php echo esc_attr( $title_tag ); ?>>
</div>
