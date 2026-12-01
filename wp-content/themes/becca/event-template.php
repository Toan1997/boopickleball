<?php
/*
Template Name: Timetable Event
*/
get_header();

// Include event content template
if ( becca_is_installed( 'core' ) ) {
	becca_core_template_part( 'plugins/timetable', 'templates/content' );
}

get_footer();
