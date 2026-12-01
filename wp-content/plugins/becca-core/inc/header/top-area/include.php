<?php

include_once BECCA_CORE_INC_PATH . '/header/top-area/class-beccacore-top-area.php';
include_once BECCA_CORE_INC_PATH . '/header/top-area/helper.php';

foreach ( glob( BECCA_CORE_INC_PATH . '/header/top-area/dashboard/*/*.php' ) as $dashboard ) {
	include_once $dashboard;
}
