<?php
/**
 * The page shown when a URL does not match a post or page.
 *
 * @package simplejack
 */

get_header();
?>

<div class="container page-shell">
	<h1 class="page_title"><?php esc_html_e( 'Page not found', 'simplejack' ); ?></h1>
	<p class="page_subtitle"><?php esc_html_e( 'This page may have moved or been removed.', 'simplejack' ); ?></p>
	<div class="hero__cta">
		<a class="button button--primary" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"><?php esc_html_e( 'View the work', 'simplejack' ); ?></a>
		<a class="button button--secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go home', 'simplejack' ); ?></a>
	</div>
</div>

<?php get_footer(); ?>
