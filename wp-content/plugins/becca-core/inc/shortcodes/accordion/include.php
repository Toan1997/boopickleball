<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/accordion/class-beccacore-accordion-shortcode.php';
include_once BECCA_CORE_SHORTCODES_PATH . '/accordion/class-beccacore-accordion-child-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/accordion/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
