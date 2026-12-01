<?php

include_once BECCA_CORE_CPT_PATH . '/portfolio/shortcodes/portfolio-list/helper.php';
include_once BECCA_CORE_CPT_PATH . '/portfolio/shortcodes/portfolio-list/class-beccacore-portfolio-list-shortcode.php';

foreach ( glob( BECCA_CORE_CPT_PATH . '/portfolio/shortcodes/portfolio-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
