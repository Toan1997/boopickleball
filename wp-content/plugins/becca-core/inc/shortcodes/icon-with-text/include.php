<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/icon-with-text/class-beccacore-icon-with-text-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/icon-with-text/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
