<?php
$rating         = 5;
$current_rating = get_post_meta( get_the_ID(), 'qodef_testimonials_rating', true );
?>

<?php if ( ! empty( $current_rating ) ) { ?>
    <div class="qodef-rating-holder">
        <?php
        for ( $i = 1; $i <= 5; $i ++ ) {
            if ( $i <= $current_rating ) {
                ?>
                <span class="qodef-e-current-rating">
            <?php } ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="11.1431" height="10.627" viewBox="0 0 11.1431 10.627" fill="none" stroke="none"><path d="M11.1431,4.1182a.4823.4823,0,0,1-.1738.3213L8.5386,6.8105l.5762,3.3477a1.1654,1.1654,0,0,1,.0059.1348.3926.3926,0,0,1-.07.2373.2359.2359,0,0,1-.2041.0967.5385.5385,0,0,1-.2676-.08l-3.0073-1.58-3.0063,1.58a.5681.5681,0,0,1-.2681.08.2439.2439,0,0,1-.2109-.0967.3926.3926,0,0,1-.07-.2373,1.1037,1.1037,0,0,1,.0132-.1348L2.605,6.8105.1675,4.4395A.5092.5092,0,0,1,0,4.1182Q0,3.8706.375,3.81l3.3618-.4888L5.2432.2744Q5.3706,0,5.5713,0t.3281.2744L7.4067,3.3213l3.3613.4888Q11.1431,3.87,11.1431,4.1182Z"/></svg>
            <?php if ( $i <= $current_rating ) { ?>
                </span>
            <?php } ?>
        <?php } ?>
    </div>
<?php } ?>