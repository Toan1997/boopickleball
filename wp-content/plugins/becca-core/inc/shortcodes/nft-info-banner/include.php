<?php

include_once BECCA_CORE_SHORTCODES_PATH . '/nft-info-banner/class-beccacore-nft-info-banner-shortcode.php';

foreach ( glob( BECCA_CORE_INC_PATH . '/shortcodes/nft-info-banner/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
