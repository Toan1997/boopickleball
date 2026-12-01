<?php if ( ! empty ( $items ) ) { ?>
<div class="qodef-m-features-holder">
    <div class="qodef-m-features-list">
    <?php foreach ( $items as $item ) { ?>
        <?php if ( ! empty( $item['feature_title'] ) ) { ?>
            <?php
            $feature_classes = 'qodef-m-feature';
                if ( ! empty( $item['feature_disabled'] ) && 'yes' === $item['feature_disabled'] ) {
                    $feature_classes .= ' qodef--feature-disabled';
                }
            ?>
            <div <?php qode_framework_class_attribute( $feature_classes ); ?>>
                <?php if ( ! empty( $item['feature_check_mark'] ) && 'yes' === $item['feature_check_mark'] ) { ?>
                    <span class="qodef-m-feature-mark">
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="7" viewBox="0 0 9 7" fill="currentColor"><polygon points="7.615 0 3.461 4.2 1.385 2.101 0 3.5 3.461 7 9 1.4 7.615 0"/></svg>
                    </span>
                <?php } ?>
                <span class="qodef-m-feature-text"><?php echo esc_html( $item['feature_title'] ); ?></span>
            </div>
        <?php } ?>
    <?php } ?>
    </div>
</div>
<?php } ?>
