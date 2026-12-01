<?php

include_once BECCA_CORE_CPT_PATH . '/testimonials/shortcodes/testimonials-list/class-beccacore-testimonials-list-shortcode.php';

foreach ( glob( BECCA_CORE_CPT_PATH . '/testimonials/shortcodes/testimonials-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
