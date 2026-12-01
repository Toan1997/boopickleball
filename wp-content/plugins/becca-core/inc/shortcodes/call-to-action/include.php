<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/call-to-action/class-beccacore-call-to-action-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/call-to-action/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
