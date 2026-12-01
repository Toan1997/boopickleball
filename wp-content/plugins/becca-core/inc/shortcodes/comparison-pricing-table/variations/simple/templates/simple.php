<?php if ( is_array( $features ) && count( $features ) ) : ?>
	<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
		<div class="qodef-m-table qodef--features">
			<?php if ( ! empty( $title ) ) { ?>
				<div class="qodef-m-table-head">
					<h2 class="qodef-m-table-head-title"><?php echo esc_html( preg_replace( '#^<\/p>|<p>$#', '', $title ) ); ?></h2>
				</div>
			<?php } ?>
			<div class="qodef-m-content">
				<ul class="qodef-m-content-list qodef-e">
					<?php foreach ( $features as $feature ) : ?>
						<li class="qodef-e-item">
							<p class="qodef-e-item-title"><?php echo qode_framework_wp_kses_html( 'content', $feature ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
            <?php if ( ! empty( $footer_text ) ) { ?>
			<div class="qodef-m-footer">
                <p class="qodef-e-footer-text"><?php echo esc_html( $footer_text ); ?></p>
            </div>
            <?php } ?>
		</div>
		<?php foreach ( $items as $item ) { ?>
            <?php
            $table_classes = 'qodef-m-table';

                if ( ! empty( $item['item_featured_table'] ) && 'yes' === $item['item_featured_table'] && ! empty( $item['item_featured_text'] ) ) {
                    $table_classes .= ' qodef--featured-table';
                }
            ?>
			<div <?php qode_framework_class_attribute( $table_classes ); ?>>

                <?php if (strpos($table_classes, 'qodef--featured-table') !== false) { ?>
                    <div class="qodef-featured-table-pointer">
                        <img src="<?php echo esc_url( BECCA_CORE_SHORTCODES_URL_PATH . '/comparison-pricing-table/assets/img/arrow-featured-table-pointer.png' ); ?>" alt="<?php esc_attr_e( 'Arrow pointer', 'becca-core' ); ?>">
                    </div>
                <?php } ?>

                <div class="qodef-m-table-inner">
                    <?php if ( ! empty( $item['item_title'] ) || ! empty( $item['item_price'] ) ) { ?>
                        <div class="qodef-m-table-head">
                            <?php if ( ! empty( $item['item_featured_table'] ) && 'yes' === $item['item_featured_table'] && ! empty( $item['item_featured_text'] ) ) { ?>
                                <span class="qodef-ribbon"><?php echo esc_html( $item['item_featured_text'] ); ?></span>
                            <?php } ?>
                            <h5 class="qodef-m-table-head-title"><?php echo esc_html( $item['item_title'] ); ?></h5>
                            <span class="qodef-m-table-head-price">
                                <?php echo esc_html( $item['item_price'] ); ?>

                                <?php if ( ! empty( $item['item_price_period'] ) ) { ?>
                                    <span class="qodef-m-table-head-price-period-separator"><?php esc_html_e('/', 'becca-core'); ?></span>
                                    <span class="qodef-m-table-head-price-period"><?php echo esc_html( $item['item_price_period'] ); ?></span>
                                <?php } ?>
                            </span>
                        </div>
                    <?php } ?>
                    <div class="qodef-m-content">
                        <?php echo do_shortcode( preg_replace( '#^<\/p>|<p>$#', '', $item['content'] ) ); ?>
                    </div>
                    <?php if ( 'yes' === $item['show_button'] && class_exists( 'BeccaCore_Button_Shortcode' ) ) { ?>
                        <div class="qodef-m-footer">
                            <?php echo BeccaCore_Button_Shortcode::call_shortcode( $this_shortcode->get_button_params( $item ) ); ?>
                        </div>
                    <?php } ?>
			    </div>
            </div>
		<?php } ?>
	</div>
<?php endif; ?>
