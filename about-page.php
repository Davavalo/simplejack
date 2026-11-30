<?php
/**
 * Template Name: About Page
 *
 * @package simplejack
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();
	$contact = simplejack_portfolio_page( 'contact' );
	$role    = get_post_meta( $post_id, 'about_role', true );
	$bio     = get_post_meta( $post_id, 'about_bio', true );
	$resume  = wp_get_attachment_url( (int) get_post_meta( $post_id, 'about_resume', true ) );
	$skills  = array();

	// Read existing ACF repeater rows even when the plugin is inactive.
	$skill_count = (int) get_post_meta( $post_id, 'relevant_skills', true );
	foreach ( get_post_meta( $post_id ) as $key => $values ) {
		if ( preg_match( '/^relevant_skills_(\d+)_skill$/D', $key, $match ) && (int) $match[1] < $skill_count && ! empty( $values[0] ) ) {
			$skills[ (int) $match[1] ] = $values[0];
		}
	}
	ksort( $skills );
	?>

	<article class="container page-shell" id="about">
		<?php the_title( '<h1 class="page_title">', '</h1>' ); ?>

		<?php if ( post_password_required() ) : ?>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php else : ?>
			<?php if ( $role ) : ?>
				<p class="page_subtitle"><?php echo esc_html( $role ); ?></p>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				if ( '' !== trim( get_the_content() ) ) {
					the_content();
					wp_link_pages();
				} elseif ( $bio ) {
					echo wp_kses_post( wpautop( $bio ) );
				} else {
					?>
					<p><?php esc_html_e( 'I work across visual identity, editorial design, and campaigns, building systems that carry from the first sketch to the finished piece.', 'simplejack' ); ?></p>
					<?php
				}
				?>
			</div>

			<?php if ( $skills ) : ?>
				<div class="skills">
					<h2 class="skills__title"><?php esc_html_e( 'Skills', 'simplejack' ); ?></h2>
					<ul class="skills__list">
						<?php foreach ( $skills as $skill ) : ?>
							<li class="skills__item"><?php echo esc_html( $skill ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( $contact || $resume ) : ?>
				<div class="hero__cta">
					<?php if ( $contact ) : ?>
						<a href="<?php echo esc_url( get_permalink( $contact ) ); ?>" class="button button--primary"><?php esc_html_e( 'Get in touch', 'simplejack' ); ?></a>
					<?php endif; ?>
					<?php if ( $resume ) : ?>
						<a href="<?php echo esc_url( $resume ); ?>" class="button button--secondary"><?php esc_html_e( 'View résumé', 'simplejack' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
