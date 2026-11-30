<?php
/**
 * Selected work on the homepage.
 *
 * @package simplejack
 */

$projects = new WP_Query(
	array_merge(
		simplejack_project_sort_args(),
		array(
			'post_type'      => 'project',
			'posts_per_page' => 3,
			'no_found_rows'  => true,
		)
	)
);

if ( ! $projects->have_posts() ) {
	return;
}
?>

<section id="work" class="home-work">
	<div class="container">
		<header class="work__header">
			<h2 class="work__title"><?php esc_html_e( 'Selected work', 'simplejack' ); ?></h2>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"><?php esc_html_e( 'All work', 'simplejack' ); ?> <span aria-hidden="true">&rarr;</span></a>
		</header>

		<div class="work__list">
			<?php
			while ( $projects->have_posts() ) :
				$projects->the_post();
				get_template_part( 'template-parts/project/work-item', null, array( 'is_home_section' => true ) );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
