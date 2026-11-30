<?php
/**
 * The front page template.
 *
 * @package simplejack
 */

get_header();

if ( is_page() && have_posts() ) {
	the_post();
}

if ( is_page() && post_password_required() ) {
	?>
	<div class="container page-shell">
		<?php the_title( '<h1 class="page_title">', '</h1>' ); ?>
		<?php the_content(); ?>
	</div>
	<?php
} else {
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/recent-work' );
}

get_footer();
