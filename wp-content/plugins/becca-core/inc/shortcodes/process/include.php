<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/process/class-beccacore-process-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/process/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
