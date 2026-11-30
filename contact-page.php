<?php
/**
 * Template Name: Contact Page
 *
 * @package simplejack
 */

get_header();

while ( have_posts() ) :
	the_post();
	$content = get_the_content();
	?>

	<article class="container page-shell" id="contact">
		<?php the_title( '<h1 class="page_title">', '</h1>' ); ?>

		<div class="entry-content">
			<?php if ( post_password_required() || '' !== trim( $content ) ) : ?>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Tell me a little about your project.', 'simplejack' ); ?></p>
			<?php endif; ?>

			<?php if ( ! post_password_required() && ! has_shortcode( $content, 'simplejack_contact_form' ) ) : ?>
				<?php echo do_shortcode( '[simplejack_contact_form]' ); ?>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
