<?php

if ( ! function_exists( 'becca_core_filter_clients_list_image_only_no_hover' ) ) {
    /**
     * Function that add variation layout for this module
     *
     * @param array $variations
     *
     * @return array
     */
    function becca_core_filter_clients_list_image_only_no_hover( $variations ) {
        $variations['no-hover'] = esc_html__( 'No Hover', 'becca-core' );

        return $variations;
    }

    add_filter( 'becca_core_filter_clients_list_image_only_animation_options', 'becca_core_filter_clients_list_image_only_no_hover' );
}