<?php
/**
 * The introductory section for the homepage.
 *
 * @package simplejack
 */

$home_id = (int) get_option( 'page_on_front' );
$contact = simplejack_portfolio_page( 'contact' );
$details = array();
$title   = '';
$intro   = '';

if ( is_page() && $home_id === get_the_ID() ) {
	$role    = get_post_meta( $home_id, 'current_role', true );
	$job     = get_post_meta( $home_id, 'current_job', true );
	$place   = get_post_meta( $home_id, 'current_location', true );
	$details = array_filter( array( $role, $job, $place ) );
	$title   = get_post_meta( $home_id, 'hero_title', true );
	$intro   = get_post_meta( $home_id, 'hero_description', true );
}
?>

<section id="hero">
	<div class="container">
		<?php if ( $details ) : ?>
			<p class="hero__subtitle"><?php echo esc_html( implode( ' · ', $details ) ); ?></p>
		<?php endif; ?>

		<h1 class="hero__title"><?php echo esc_html( $title ? $title : __( 'Graphic design and art direction.', 'simplejack' ) ); ?></h1>

		<?php if ( is_page() && '' !== trim( get_the_content() ) ) : ?>
			<div class="hero__description entry-content">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
		<?php else : ?>
			<p class="hero__description">
				<?php echo esc_html( $intro ? $intro : __( 'Visual identities, editorial design, and campaigns for print and digital.', 'simplejack' ) ); ?>
			</p>
		<?php endif; ?>

		<div class="hero__cta">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" class="button button--primary">
				<?php esc_html_e( 'View the work', 'simplejack' ); ?> <span aria-hidden="true">&rarr;</span>
			</a>
			<?php if ( $contact ) : ?>
				<a href="<?php echo esc_url( get_permalink( $contact ) ); ?>" class="button button--secondary"><?php esc_html_e( 'Get in touch', 'simplejack' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
