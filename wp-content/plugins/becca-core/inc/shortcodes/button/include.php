<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/button/class-beccacore-button-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/button/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
