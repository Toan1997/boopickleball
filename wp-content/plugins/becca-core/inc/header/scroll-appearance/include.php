<?php

include_once BECCA_CORE_INC_PATH . '/header/scroll-appearance/helper.php';

foreach ( glob( BECCA_CORE_INC_PATH . '/header/scroll-appearance/dashboard/*/*.php' ) as $dashboard ) {
	include_once $dashboard;
}

foreach ( glob( BECCA_CORE_INC_PATH . '/header/scroll-appearance/*/include.php' ) as $appearance ) {
	include_once $appearance;
}
