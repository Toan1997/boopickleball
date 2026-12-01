<?php

include_once BECCA_CORE_INC_PATH . '/blog/shortcodes/blog-list/class-beccacore-blog-list-shortcode.php';

foreach ( glob( BECCA_CORE_INC_PATH . '/blog/shortcodes/blog-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
