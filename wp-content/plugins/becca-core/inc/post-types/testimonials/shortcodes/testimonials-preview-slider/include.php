<?php

include_once BECCA_CORE_CPT_PATH . '/testimonials/shortcodes/testimonials-preview-slider/class-beccacore-testimonials-preview-slider-shortcode.php';

foreach ( glob( BECCA_CORE_CPT_PATH . '/testimonials/shortcodes/testimonials-preview-slider/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
