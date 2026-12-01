<?php if ( becca_is_footer_logo_area_enabled() ) { ?>
    <div id="qodef-page-footer-logo-area">
        <div id="qodef-page-footer-logo-area-inner" class="<?php echo esc_attr( becca_get_footer_logo_area_classes() ); ?>">
            <div class="<?php echo esc_attr( becca_get_footer_logo_area_columns_classes() ); ?>">
                <div class="qodef-grid-inner">
                    <?php for ( $i = 1; $i <= intval( becca_get_page_footer_sidebars_config_by_key( 'footer_logo_sidebars_number' ) ); $i ++ ) { ?>
                        <div class="qodef-grid-item">
                            <?php becca_get_footer_widget_area( 'logo', $i ); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
