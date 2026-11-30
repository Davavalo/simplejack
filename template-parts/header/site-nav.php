<?php
/**
 * Displays the site navigation.
 *
 * @package simplejack
 */

if ( has_nav_menu( 'primary' ) ) {
	wp_nav_menu(
		array(
			'theme_location'      => 'primary',
			'container'           => 'nav',
			'container_id'        => 'site-navigation',
			'container_class'     => 'main-navigation',
			'container_aria_label' => __( 'Primary', 'simplejack' ),
			'menu_class'          => 'menu-wrapper',
			'fallback_cb'         => false,
		)
	);
	return;
}

$work_current = is_post_type_archive( 'project' );
?>
<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'simplejack' ); ?>">
	<ul class="menu-wrapper">
		<li>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"<?php echo $work_current ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Work', 'simplejack' ); ?></a>
		</li>
		<?php
		foreach ( array( 'about' => __( 'About', 'simplejack' ), 'contact' => __( 'Contact', 'simplejack' ) ) as $slug => $label ) :
			$page = simplejack_portfolio_page( $slug );
			if ( ! $page ) {
				continue;
			}
			?>
			<li>
				<a href="<?php echo esc_url( get_permalink( $page ) ); ?>"<?php echo is_page( $page->ID ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
