<?php
/**
 * The Work archive.
 *
 * @package simplejack
 */

get_header();
?>

<section id="work" class="work-archive">
	<div class="container">
		<header class="work__header">
			<h1 class="page_title"><?php esc_html_e( 'Work', 'simplejack' ); ?></h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="work__list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/project/work-item' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="page_subtitle"><?php esc_html_e( 'No projects have been published yet.', 'simplejack' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
