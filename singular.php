<?php
/**
 * The default single post and page template.
 *
 * @package simplejack
 */

get_header();
?>
<div class="container page-shell">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php the_title( '<h1 class="page_title">', '</h1>' ); ?>

			<div class="entry-content">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
		</article>

		<?php
		if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php get_footer(); ?>
