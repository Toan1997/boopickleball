<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_attr( $slider_attr, 'data-options' ); ?>>

    <div class="qodef-top-slider">
        <div class="qodef-m-swiper">
            <ul class="swiper-wrapper">
                <?php
                // Include items
                becca_core_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'templates/loop-top', '', $params );
                ?>
            </ul><!-- .swiper-wrapper -->
        </div><!-- .qodef-m-swiper -->
    </div>

    <div class="qodef-bottom-slider">
        <div class="qodef-m-swiper">
            <ul class="swiper-wrapper">
                <?php
                // Include items
                becca_core_template_part( 'post-types/testimonials/shortcodes/testimonials-preview-slider', 'templates/loop-bottom', '', $params );
                ?>
            </ul><!-- .swiper-wrapper -->
            <?php if ( 'no' !== $slider_navigation ) {
                $nav_next_classes = '';
                $nav_prev_classes = '';

                if ( isset( $unique ) && ! empty( $unique ) ) {
                    $nav_next_classes = 'swiper-button-outside swiper-button-next-' . esc_attr( $unique );
                    $nav_prev_classes = 'swiper-button-outside swiper-button-prev-' . esc_attr( $unique );
                }
                ?>
                <div class="swiper-button-prev <?php echo esc_attr( $nav_prev_classes ); ?>"><?php becca_core_render_svg_icon( 'slider-arrow-left' ); ?></div>
                <div class="swiper-button-next <?php echo esc_attr( $nav_next_classes ); ?>"><?php becca_core_render_svg_icon( 'slider-arrow-right' ); ?></div>
            <?php } ?>
        </div><!-- .qodef-m-swiper -->
    </div>

</div>
