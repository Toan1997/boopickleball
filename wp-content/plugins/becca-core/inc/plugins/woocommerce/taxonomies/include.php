<?php

foreach ( glob( BECCA_CORE_PLUGINS_PATH . '/woocommerce/taxonomies/*/helper.php' ) as $helper ) {
	include_once $helper;
}

foreach ( glob( BECCA_CORE_PLUGINS_PATH . '/woocommerce/taxonomies/*/register-taxonomy.php' ) as $taxonomy ) {
    include_once $taxonomy;
}