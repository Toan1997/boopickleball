<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/info-section/class-beccacore-info-section-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/info-section/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
