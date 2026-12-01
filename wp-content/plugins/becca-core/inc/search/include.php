<?php

include_once BECCA_CORE_INC_PATH . '/search/class-beccacore-search.php';
include_once BECCA_CORE_INC_PATH . '/search/helper.php';
include_once BECCA_CORE_INC_PATH . '/search/dashboard/admin/search-options.php';

foreach ( glob( BECCA_CORE_INC_PATH . '/search/layouts/*/include.php' ) as $layout ) {
	include_once $layout;
}
