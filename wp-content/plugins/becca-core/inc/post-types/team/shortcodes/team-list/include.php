<?php

include_once BECCA_CORE_CPT_PATH . '/team/shortcodes/team-list/class-beccacore-team-list-shortcode.php';

foreach ( glob( BECCA_CORE_CPT_PATH . '/team/shortcodes/team-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
