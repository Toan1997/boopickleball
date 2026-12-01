<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/counter/class-beccacore-counter-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/counter/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
