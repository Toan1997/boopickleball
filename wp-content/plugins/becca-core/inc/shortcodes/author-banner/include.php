<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/author-banner/class-beccacore-author-banner-shortcode.php';

foreach ( glob( BECCA_CORE_INC_PATH . '/shortcodes/author-banner/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
