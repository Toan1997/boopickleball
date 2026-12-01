<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/single-image/class-beccacore-single-image-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/single-image/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
