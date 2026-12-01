<?php
$current_rating = $rating;
?>

<?php if ( ! empty( $current_rating ) && '0' !== $current_rating ) { ?>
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
