<?php
/**
 * The project post type archive page template.
 *
 * @package sj
 */

get_header();
?>

<section id="work">
	<div class="container">
	<header class="work__header">
		<h1 class="work__title">All Work</h1>
		<p class="work__subtitle">
		A collection of all my work.
		</p>
	</header>
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/project/work-item' );
		endwhile;
		the_posts_pagination();
	else :
		esc_html_e( 'Sorry, no work found.', 'simplejack' );
	endif;

	?>
	</div>
</section>

<?php get_footer(); ?>
