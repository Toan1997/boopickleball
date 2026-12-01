<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/tabs/class-beccacore-tab-shortcode.php';
include_once BECCA_CORE_SHORTCODES_PATH . '/tabs/class-beccacore-tab-child-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/tabs/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
