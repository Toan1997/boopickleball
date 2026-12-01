<?php

include_once BECCA_CORE_CPT_PATH . '/clients/shortcodes/clients-list/class-beccacore-clients-list-shortcode.php';

foreach ( glob( BECCA_CORE_CPT_PATH . '/clients/shortcodes/clients-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
