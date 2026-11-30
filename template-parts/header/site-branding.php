<?php
/**
 * Displays header site branding
 *
 * @package sj
 */

$site_title  = get_bloginfo( 'name' );
$description = get_bloginfo( 'description', 'display' );
?>


<div class="site-branding">
	<?php if ( has_custom_logo() ) : ?>
	<div class="site-logo"><?php the_custom_logo(); ?></div>
	<?php endif; ?>

	<?php if ( $site_title ) : ?>
		<?php if ( is_front_page() ) : ?>
			<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( $site_title ); ?></a></h1>
		<?php else : ?>
			<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( $site_title ); ?></a></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( $description ) : ?>
	<p class="site-description"><?php echo esc_html( $description ); ?></p>
	<?php endif; ?>

</div>
