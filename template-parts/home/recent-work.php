<?php
/**
 * The recent work section for the homepage.
 *
 * @package simplejack
 */

$project_query = new WP_Query(
	array_merge(
		simplejack_project_sort_args(),
		array(
			'post_type'      => 'project',
			'posts_per_page' => 3,
			'no_found_rows'  => true,
		)
	)
);
?>

<section id="work">
	<div class="container">
	<header class="work__header">
		<h2 class="work__title">Recent Work</h2>
		<p class="work__subtitle">
		Here's what I've been working on lately.
		</p>
	</header>
	<?php
	if ( $project_query->have_posts() ) :
		while ( $project_query->have_posts() ) :
			$project_query->the_post();
			get_template_part( 'template-parts/project/work-item' );
		endwhile;
	else :
		esc_html_e( 'Sorry, no work found.', 'simplejack' );
	endif;

	wp_reset_postdata();
	?>
	</div>
</section>
