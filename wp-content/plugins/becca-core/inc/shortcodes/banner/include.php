<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/banner/class-beccacore-banner-shortcode.php';

foreach ( glob( BECCA_CORE_INC_PATH . '/shortcodes/banner/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
