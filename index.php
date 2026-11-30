<?php
/**
 * Default listing for posts, search results, and archives.
 *
 * @package simplejack
 */

get_header();
?>
<div class="container page-shell">
	<?php if ( is_search() ) : ?>
		<h1 class="page_title">
			<?php
			/* translators: %s: search query. */
			printf( esc_html__( 'Search results for “%s”', 'simplejack' ), esc_html( get_search_query( false ) ) );
			?>
		</h1>
	<?php elseif ( is_archive() ) : ?>
		<?php the_archive_title( '<h1 class="page_title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="entry-content">', '</div>' ); ?>
	<?php else : ?>
		<h1 class="page_title"><?php esc_html_e( 'Posts', 'simplejack' ); ?></h1>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="entry-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class(); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="page_subtitle"><?php esc_html_e( 'Nothing found.', 'simplejack' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
