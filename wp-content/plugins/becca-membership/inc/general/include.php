<?php

foreach ( glob( BECCA_MEMBERSHIP_INC_PATH . '/general/dashboard/admin/*.php' ) as $module ) {
	include_once $module;
}

require_once BECCA_MEMBERSHIP_INC_PATH . '/general/class-beccamembership-page-templates.php';
include_once BECCA_MEMBERSHIP_INC_PATH . '/general/helper.php';
