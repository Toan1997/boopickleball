<?php
$social_share_enabled = 'yes' === becca_core_get_post_value_through_levels( 'qodef_portfolio_enable_social_share' );
$social_share_layout  = becca_core_get_post_value_through_levels( 'qodef_social_share_layout' );

if ( class_exists( 'BeccaCore_Social_Share_Shortcode' ) && $social_share_enabled ) { ?>
	<div class="qodef-e qodef-info--social-share">
		<?php
        $params = array();
        $params['layout'] = 'dropdown';
        $params['dropdown_behavior'] = 'left';
        $params['title'] = ' ';

		echo BeccaCore_Social_Share_Shortcode::call_shortcode( $params );
		?>
	</div>
<?php } ?>
