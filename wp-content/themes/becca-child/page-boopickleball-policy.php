<?php
/**
 * Template Name: Boopickleball Policy
 * Template Post Type: page
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<main class="bp-policy-page">
	<a class="bp-policy-home" href="<?php echo esc_url( home_url( '/' ) ); ?>">← Back to Boopickleball</a>
	<?php while ( have_posts() ) : the_post(); ?>
		<article>
			<h1><?php the_title(); ?></h1>
			<?php if ( 'publish' !== get_post_status() ) : ?>
				<p class="bp-policy-draft">Draft for review</p>
			<?php endif; ?>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
