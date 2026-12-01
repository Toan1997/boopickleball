<?php

include_once BECCA_CORE_PLUGINS_PATH . '/woocommerce/shortcodes/product-author-list/class-beccacore-product-author-list-shortcode.php';

foreach ( glob( BECCA_CORE_PLUGINS_PATH . '/woocommerce/shortcodes/product-author-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
