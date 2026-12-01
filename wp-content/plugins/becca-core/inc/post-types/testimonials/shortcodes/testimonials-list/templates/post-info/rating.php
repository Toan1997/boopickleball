<?php
$rating         = 5;
$current_rating = get_post_meta( get_the_ID(), 'qodef_testimonials_rating', true );
?>

<?php if ( ! empty( $show_rating ) && 'yes' === $show_rating ) { ?>
    <span class="qodef-e-rating-holder">
        <?php for ($i = 1; $i <= 5; $i++) {
            if ($i <= $current_rating) { ?>
                <span class="qodef-e-rating qodef-current">
            <?php } else { ?>
                <span class="qodef-e-rating">
            <?php } ?>
            <?php becca_core_render_svg_icon( 'testimonials-rating', 'qodef-m-testimonial-rating' ); ?>
            <?php if ($i <= $current_rating) { ?>
                </span>
            <?php } else { ?>
                </span>
            <?php } ?>
        <?php } ?>
    </span>
<?php } ?>
