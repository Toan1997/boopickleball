<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/custom-font/class-beccacore-custom-font-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/custom-font/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
