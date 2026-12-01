<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/opportunities-list/class-beccacore-opportunities-list-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/opportunities-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
