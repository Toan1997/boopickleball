<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/cursor-trail-section/class-beccacore-cursor-trail-section-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/cursor-trail-section/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
