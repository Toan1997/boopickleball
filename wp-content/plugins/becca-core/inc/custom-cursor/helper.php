<?php
if ( ! function_exists( 'becca_core_add_custom_cursor_body_class' ) ) {
	/**
	 * Function that add additional class name into global class list for body tag
	 *
	 * @param array $classes
	 *
	 * @return array
	 */
	function becca_core_add_custom_cursor_body_class( $classes ) {
		$enable                = becca_core_get_post_value_through_levels( 'qodef_enable_custom_cursor' );
		$layout                = becca_core_get_post_value_through_levels( 'qodef_custom_cursor_layout' );
		$enabled_on_whole_page = becca_core_get_post_value_through_levels( 'qodef_enable_custom_cursor_on_whole_page' );
		$animated              = becca_core_get_post_value_through_levels( 'qodef_enable_custom_cursor_animation' );

		if ( 'yes' === $enable && '' !== $layout ) {
			$classes[] = 'qodef-custom-cursor-enabled';
			$classes[] = 'qodef-custom-cursor-' . $layout;

			if( 'yes' === $enabled_on_whole_page ){
				$classes[] = 'qodef--cursor--whole-page';
			}

			if( 'yes' === $animated ){
				$classes[] = 'qodef-custom-cursor--animated';
			}
		}

		return $classes;
	}

	add_filter( 'body_class', 'becca_core_add_custom_cursor_body_class' );
}

if ( ! function_exists( 'becca_core_load_custom_cursor_layout_template' ) ) {
	/**
	 * Loads custom cursor HTML
	 */
	function becca_core_load_custom_cursor_layout_template() {
		$enable = becca_core_get_post_value_through_levels( 'qodef_enable_custom_cursor' );
		$layout = becca_core_get_post_value_through_levels( 'qodef_custom_cursor_layout' );

		if ( 'yes' === $enable && '' !== $layout ) {
			becca_core_template_part( 'custom-cursor/layouts/' . $layout, 'templates/' . $layout );
		}
	}

	add_action( 'becca_action_before_wrapper_close_tag', 'becca_core_load_custom_cursor_layout_template' );
}

if ( ! function_exists( 'becca_core_set_page_custom_cursor_styles' ) ) {
	/**
	 * Function that generates module inline styles
	 *
	 * @param string $style
	 *
	 * @return string
	 */
	function becca_core_set_page_custom_cursor_styles( $style ) {
		$enable = becca_core_get_post_value_through_levels( 'qodef_enable_custom_cursor' );
		$layout = becca_core_get_post_value_through_levels( 'qodef_custom_cursor_layout' );

		if ( 'yes' === $enable && 'trail' === $layout ) {

			$custom_cursor_styles  = array();
			$custom_cursor_color_1 = becca_core_get_post_value_through_levels( 'qodef_custom_cursor_color_1' );
			$custom_cursor_color_2 = becca_core_get_post_value_through_levels( 'qodef_custom_cursor_color_2' );
			$custom_cursor_color_3 = becca_core_get_post_value_through_levels( 'qodef_custom_cursor_color_3' );
			$custom_cursor_color_4 = becca_core_get_post_value_through_levels( 'qodef_custom_cursor_color_4' );

			if ( ! empty( $custom_cursor_color_1 ) ) {
				$custom_cursor_styles['--qode-gradient-color-1'] = $custom_cursor_color_1;
			}

			if ( ! empty( $custom_cursor_color_2 ) ) {
				$custom_cursor_styles['--qode-gradient-color-2'] = $custom_cursor_color_2;
			}

			if ( ! empty( $custom_cursor_color_3 ) ) {
				$custom_cursor_styles['--qode-gradient-color-3'] = $custom_cursor_color_3;
			}

			if ( ! empty( $custom_cursor_color_4 ) ) {
				$custom_cursor_styles['--qode-gradient-color-4'] = $custom_cursor_color_4;
			}

			if ( ! empty( $custom_cursor_styles ) ) {
				$style .= qode_framework_dynamic_style( '#qodef-custom-cursor-holder', $custom_cursor_styles );
			}
		}

		return $style;
	}

	add_filter( 'becca_filter_add_inline_style', 'becca_core_set_page_custom_cursor_styles' );
}
