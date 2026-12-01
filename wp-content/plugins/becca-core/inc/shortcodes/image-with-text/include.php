<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/image-with-text/class-beccacore-image-with-text-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/image-with-text/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
