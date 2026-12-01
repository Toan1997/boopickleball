<?php
if ( becca_is_installed( 'core' ) ) {
    $error_items = becca_core_get_post_value_through_levels(  'qodef_404_info_items', true );
}
?>
<div id="qodef-404-page">
    <div class="qodef-404-content">
        <?php if ( ! empty( $title ) ): ?>
            <h1 class="qodef-404-title"><?php echo esc_html( $title ); ?></h1>
        <?php endif; ?>
        <p class="qodef-404-subtitle">
            <?php  esc_html_e( 'Ooops! Page not found', 'becca' ); ?>
            <span class="qodef-404-emoticon">&#128557;</span>
        </p>
        <?php if ( ! empty( $text ) ): ?>
            <p class="qodef-404-text"><?php echo esc_html( $text ); ?></p>
        <?php endif; ?>
        <?php
            if ( ! empty( $error_items ) ) {
            foreach ( $error_items as $item ) {
            $value  = $item['qodef_info_error_value'];
            $link   = $item['qodef_info_error_link'];
        ?>
        <div class="qodef-e qodef-404--info-items">
            <?php if ( ! empty( $link ) ) { ?>
            <a class="qodef-e-404-item qodef--link" href="<?php echo esc_url( $link ); ?>" target="_blank">
                <?php } else { ?>
                <span class="qodef-e-404-item">
			<?php } ?>
            <?php echo qode_framework_wp_kses_html( 'content', $value ); ?>
            <?php if ( empty( $link ) ) { ?>
				</span>
                <?php } else { ?>
            </a>
        <?php } ?>
        </div>
        <?php } ?>
        <?php } ?>


    </div>
    <?php if ( ! empty( $image ) ): ?>
        <div class="qodef-404-image">
            <img alt="<?php echo esc_attr__( 'Error page 404', 'becca' ) ?>" src="<?php echo esc_url( $image ); ?>">
        </div>
    <?php endif; ?>
</div>
