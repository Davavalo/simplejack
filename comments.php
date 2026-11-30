<?php
/**
 * Comments for default posts and pages.
 *
 * @package simplejack
 */
?>
<section class="entry-content comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php esc_html_e( 'Comments', 'simplejack' ); ?></h2>
		<ol class="comment-list">
			<?php wp_list_comments(); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
