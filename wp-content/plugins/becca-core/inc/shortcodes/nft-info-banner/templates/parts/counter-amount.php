<?php

if ( class_exists('BeccaCore_Counter_Shortcode') ) {

    $counter_amount_params = array(
        'title'                    => '',
        'text'                     => '',
        'digit_decoration'         => 'no',
        'start_digit'              => $counter_amount_start_digit,
        'end_digit'                => $counter_amount_end_digit,
        'step_digit'               => $counter_amount_step_digit,
        'digit_label_before'       => $counter_amount_start_label,
        'digit_decimal_separators' => 'yes',
    );

    echo BeccaCore_Counter_Shortcode::call_shortcode( $counter_amount_params );
}