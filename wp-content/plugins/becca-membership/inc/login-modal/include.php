<?php

include_once BECCA_MEMBERSHIP_LOGIN_MODAL_PATH . '/helper.php';

foreach ( glob( BECCA_MEMBERSHIP_LOGIN_MODAL_PATH . '/*/include.php' ) as $module ) {
	include_once $module;
}
