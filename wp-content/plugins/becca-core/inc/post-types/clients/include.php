<?php

include_once BECCA_CORE_CPT_PATH . '/clients/helper.php';

foreach ( glob( BECCA_CORE_CPT_PATH . '/clients/dashboard/meta-box/*.php' ) as $module ) {
	include_once $module;
}
