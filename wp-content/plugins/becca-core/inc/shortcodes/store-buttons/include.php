<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/store-buttons/class-beccacore-store-buttons-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/store-buttons/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
