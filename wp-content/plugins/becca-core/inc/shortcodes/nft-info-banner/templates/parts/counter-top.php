<?php

if ( class_exists('BeccaCore_Counter_Shortcode') ) {

    $counter_params = array(
        'title'                    => '',
        'text'                     => '',
        'digit_decoration'         => 'no',
        'start_digit'              => $counter_top_start_digit,
        'end_digit'                => $counter_top_end_digit,
        'step_digit'               => $counter_top_step_digit,
        'digit_label'              => $counter_top_end_label,
        'digit_decimal_separators' => 'no',
    );

    echo BeccaCore_Counter_Shortcode::call_shortcode( $counter_params );
}