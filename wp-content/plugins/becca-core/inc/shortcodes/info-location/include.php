<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/info-location/class-beccacore-info-location-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/info-location/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
