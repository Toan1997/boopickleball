<?php
$spinner_text  = becca_core_get_post_value_through_levels( 'qodef_page_spinner_text' );
$trail_color_1 = becca_core_get_post_value_through_levels( 'qodef_page_spinner_color' );
$trail_color_2 = becca_core_get_post_value_through_levels( 'qodef_page_spinner_color_2' );
$trail_color_3 = becca_core_get_post_value_through_levels( 'qodef_page_spinner_color_3' );
$trail_color_4 = becca_core_get_post_value_through_levels( 'qodef_page_spinner_color_4' );

$trail_params = array(
	'trail_color_1' => $trail_color_1,
	'trail_color_2' => $trail_color_2,
	'trail_color_3' => $trail_color_3,
	'trail_color_4' => $trail_color_4,
);

$spinner_bg_image       = becca_core_get_post_value_through_levels( 'qodef_spinner_background_image' );
$spinner_bg_image_url   = becca_core_get_list_shortcode_item_image_url( 'full', $spinner_bg_image );
$spinner_bg_image_style = ! empty( $spinner_bg_image_url ) ? 'background-image: url( ' . esc_url( $spinner_bg_image_url ) . ')' : '';
$spinner_text           = becca_core_get_post_value_through_levels( 'qodef_page_spinner_text' );
?>
<span class="qodef-m-spinner-bg-image" <?php qode_framework_inline_style( $spinner_bg_image_style ); ?>></span>
<?php echo BeccaCore_Cursor_Trail_Section_Shortcode::call_shortcode( $trail_params );?>
<span class="qodef-m-spinner-number">
    <span class="qodef-m-spinner-number-inner">
        <span class="qodef-m-spinner-number-label">00</span>
        <span class="qodef-m-spinner-number-mark">%</span>
    </span>
</span>


