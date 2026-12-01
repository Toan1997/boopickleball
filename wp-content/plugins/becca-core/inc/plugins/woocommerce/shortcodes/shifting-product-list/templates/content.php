<div <?php qode_framework_class_attribute( $holder_outer_classes ); ?>>
    <div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_attr( $data_attr, 'data-options' ); ?>>
        <?php
        // Include global filter from theme
        becca_core_theme_template_part( 'filter', 'templates/filter', '', $params );
        ?>
        <ul class="qodef-grid-inner">
            <?php
            // Include global masonry template from theme
            becca_core_theme_template_part( 'masonry', 'templates/sizer-gutter', '', $params['behavior'] );

            // Include items
            becca_core_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/loop', '', $params );
            ?>
        </ul>
        <?php
        // Include global pagination from theme
        becca_core_theme_template_part( 'pagination', 'templates/pagination', $params['pagination_type'], $params );
        ?>
    </div>

    <div <?php qode_framework_class_attribute( $holder_classes_two ); ?> <?php qode_framework_inline_attr( $data_attr_two, 'data-options' ); ?>>
        <?php
        // Include global filter from theme
        becca_core_theme_template_part( 'filter', 'templates/filter', '', $params );
        ?>
        <ul class="qodef-grid-inner">
            <?php
            // Include global masonry template from theme
            becca_core_theme_template_part( 'masonry', 'templates/sizer-gutter', '', $params['behavior'] );

            // Include items
            becca_core_template_part( 'plugins/woocommerce/shortcodes/shifting-product-list', 'templates/loop-two', '', $params );
            ?>
        </ul>
        <?php
        // Include global pagination from theme
        becca_core_theme_template_part( 'pagination', 'templates/pagination', $params['pagination_type'], $params );
        ?>
    </div>
</div>
