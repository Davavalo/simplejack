<?php
/**
 * Starter pages for a fresh WordPress install.
 *
 * @package simplejack
 */

/**
 * Create the pages used by the portfolio navigation on a fresh site.
 */
function simple_jack_create_starter_content() {
	$setup = get_option( 'simple_jack_initialized' );

	if ( ( 'pending' !== $setup && ( $setup || ! get_option( 'fresh_site' ) ) ) || get_option( 'page_on_front' ) ) {
		return;
	}

	update_option( 'simple_jack_initialized', 'pending' );

	$home_id = 0;
	$pages   = array(
		'home'    => array( __( 'Home', 'simplejack' ), 'default' ),
		'about'   => array( __( 'About', 'simplejack' ), 'about-page.php' ),
		'contact' => array( __( 'Contact', 'simplejack' ), 'contact-page.php' ),
	);

	foreach ( $pages as $slug => list( $title, $template ) ) {
		$page = get_page_by_path( $slug );
		$id   = $page ? $page->ID : wp_insert_post(
			array(
				'post_title'    => $title,
				'post_name'     => $slug,
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'page_template' => $template,
			),
			true
		);

		if ( is_wp_error( $id ) ) {
			return;
		}

		if ( 'home' === $slug && 'publish' === get_post_status( $id ) ) {
			$home_id = $id;
		}
	}

	if ( $home_id ) {
		update_option( 'page_on_front', $home_id );
		update_option( 'show_on_front', 'page' );
	}

	update_option( 'simple_jack_initialized', true );
}
