<?php

include_once BECCA_CORE_PLUGINS_PATH . '/woocommerce/shortcodes/product-list/class-beccacore-product-list-shortcode.php';

foreach ( glob( BECCA_CORE_PLUGINS_PATH . '/woocommerce/shortcodes/product-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
