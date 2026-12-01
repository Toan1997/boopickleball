<div class="qodef-e-media">
	<?php
	switch ( get_post_format() ) {
		case 'gallery':
			becca_template_part( 'blog', 'templates/parts/post-format/gallery' );
			break;
		case 'video':
			becca_template_part( 'blog', 'templates/parts/post-format/video' );
			break;
		case 'audio':
			becca_template_part( 'blog', 'templates/parts/post-format/audio' );
			break;
		default:
			becca_template_part( 'blog', 'templates/parts/post-info/image' );
			break;
	}
	?>
</div>
