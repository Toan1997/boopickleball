<?php

include_once BECCA_CORE_PLUGINS_PATH . '/woocommerce/shortcodes/shifting-product-list/class-beccacore-shifting-product-list-shortcode.php';

foreach ( glob( BECCA_CORE_PLUGINS_PATH . '/woocommerce/shortcodes/shifting-product-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
