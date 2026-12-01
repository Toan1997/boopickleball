<?php

if ( is_user_logged_in() ) {
	becca_membership_template_part( 'widgets/login-opener', 'templates/logged-in-content' );
} else {
	becca_membership_template_part( 'widgets/login-opener', 'templates/logged-out-content' );
}
