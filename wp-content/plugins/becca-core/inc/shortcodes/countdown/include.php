<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/countdown/class-beccacore-countdown-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/countdown/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
