<?php

include_once BECCA_CORE_INC_PATH . '/social-share/shortcodes/social-share/class-beccacore-social-share-shortcode.php';

foreach ( glob( BECCA_CORE_INC_PATH . '/social-share/shortcodes/social-share/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
