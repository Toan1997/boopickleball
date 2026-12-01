<?php if ( 'yes' === $cursor_trail_effect ) {
	$trail_params = array(
		'trail_color_1' => $trail_color_1,
		'trail_color_2' => $trail_color_2,
	);

	echo BeccaCore_Cursor_Trail_Section_Shortcode::call_shortcode( $trail_params );
}



