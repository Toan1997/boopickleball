<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/comparison-pricing-table/class-beccacore-comparison-pricing-table-shortcode.php';

foreach ( glob( BECCA_CORE_SHORTCODES_PATH . '/comparison-pricing-table/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
