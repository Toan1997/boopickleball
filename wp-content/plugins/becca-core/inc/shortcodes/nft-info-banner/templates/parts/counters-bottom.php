<?php

if ( class_exists('BeccaCore_Counter_Shortcode') && ! empty( $counter_one_bottom_end_digit ) ) {

    $counter_one_bottom_params = array(
        'title'                    => '',
        'text'                     => '',
        'digit_decoration'         => 'no',
        'start_digit'              => $counter_one_bottom_start_digit,
        'end_digit'                => $counter_one_bottom_end_digit,
        'step_digit'               => $counter_one_bottom_step_digit,
        'digit_label_before'       => $counter_one_bottom_start_label,
        'digit_label'              => $counter_one_bottom_end_label,
        'digit_decimal_separators' => 'yes',
    );
?>
    <div class="qodef-counter-bottom qodef-one">
        <?php echo BeccaCore_Counter_Shortcode::call_shortcode( $counter_one_bottom_params ); ?>
    </div>
<?php } ?>

<?php

if ( class_exists('BeccaCore_Counter_Shortcode') && ! empty( $counter_two_bottom_end_digit ) ) {

    $counter_two_bottom_params = array(
        'title'                    => '',
        'text'                     => '',
        'digit_decoration'         => 'no',
        'start_digit'              => $counter_two_bottom_start_digit,
        'end_digit'                => $counter_two_bottom_end_digit,
        'step_digit'               => $counter_two_bottom_step_digit,
        'digit_label_before'       => $counter_two_bottom_start_label,
        'digit_label'              => $counter_two_bottom_end_label,
        'digit_decimal_separators' => 'yes',
    );
    ?>
    <div class="qodef-counter-bottom qodef-two">
        <?php echo BeccaCore_Counter_Shortcode::call_shortcode( $counter_two_bottom_params ); ?>
    </div>
<?php } ?>