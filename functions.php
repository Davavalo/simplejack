<?php
/**
 * Simple Jack theme functions and definitions.
 *
 * @package sj
 */

// Exit if accessed directly to prevent malicious execution.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue theme stylesheets.
 *
 * @return void
 */
function simplejack_scripts() {
	$styles = array(
		'resets'     => '/assets/css/resets.css',
		'globals'    => '/assets/css/globals.css',
		'components' => '/assets/css/components.css',
		'pages'      => '/assets/css/pages.css',
	);

	$dependencies = array();
	foreach ( $styles as $name => $path ) {
		$handle = 'simplejack-' . $name;
		wp_enqueue_style( $handle, get_theme_file_uri( $path ), $dependencies, filemtime( get_theme_file_path( $path ) ) );
		$dependencies = array( $handle );
	}

	wp_enqueue_style( 'simplejack-style', get_stylesheet_uri(), $dependencies, wp_get_theme()->get( 'Version' ) );

	if ( is_singular( 'project' ) ) {
		wp_enqueue_script(
			'simplejack-project-lightbox',
			get_theme_file_uri( '/assets/js/project-lightbox.js' ),
			array(),
			filemtime( get_theme_file_path( '/assets/js/project-lightbox.js' ) ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'simplejack_scripts' );

if ( ! function_exists( 'simplejack_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @return void
	 */
	function simplejack_setup() {
		/**
		 * Let WordPress manage the document title.
		 *
		 * This theme does not use a hard-coded <title> tag in the document head.
		 * WordPress will provide it for us.
		 */
		add_theme_support( 'title-tag' );

		// Add post-formats support.
		add_theme_support(
			'post-formats',
			array(
				'link',
				'aside',
				'gallery',
				'image',
				'quote',
				'status',
				'video',
				'audio',
				'chat',
			)
		);

		// Add support for post thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );

		// Register the default menu locations.
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary menu', 'simplejack' ),
				'footer'  => esc_html__( 'Footer menu', 'simplejack' ),
			)
		);

		/**
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);

		/**
		 * Add support for core custom logo.
		 */
		add_theme_support(
			'custom-logo',
			array(
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Remove the feed icon link from the legacy RSS widget.
		add_filter( 'rss_widget_feed_link', '__return_empty_string' );
	}
}
add_action( 'after_setup_theme', 'simplejack_setup' );

/**
 * Update menu link attributes and resolve legacy Work URLs.
 *
 * Use the `link_class` argument with wp_nav_menu().
 *
 * @param array    $atts  The HTML attributes applied to the menu item's anchor element.
 * @param WP_Post  $item  The current menu item object.
 * @param stdClass $args  An object of wp_nav_menu() arguments.
 * @return array
 */
function simplejack_menu_link_class( $atts, $item, $args ) {
	if (
		'primary' === $args->theme_location
		&& 'custom' === $item->type
		&& untrailingslashit( $item->url ) === home_url( '/work' )
	) {
		$atts['href'] = get_post_type_archive_link( 'project' );
		if ( is_post_type_archive( 'project' ) ) {
			$atts['aria-current'] = 'page';
		}
	}

	if ( ! empty( $args->link_class ) ) {
		$atts['class'] = trim(
			( $atts['class'] ?? '' ) . ' ' . $args->link_class
		);
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'simplejack_menu_link_class', 10, 3 );

// Load the contact form.
require_once get_template_directory() . '/template-parts/contact/contact-form.php';

// Load the project editor and starter pages.
require_once get_template_directory() . '/inc/register-acf-custom-post.php';
require_once get_template_directory() . '/inc/portfolio-fields.php';
require_once get_template_directory() . '/inc/project-galleries.php';
require_once get_template_directory() . '/inc/starter-content.php';
require_once get_template_directory() . '/inc/theme-setup.php';


/**
 * Look up the published About or Contact page for portfolio links.
 *
 * @param string $slug The page slug.
 * @return WP_Post|null Published page if present.
 */
function simplejack_portfolio_page( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return $page;
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Match the portfolio page template.
			'meta_value'     => $slug . '-page.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Match the portfolio page template.
		)
	);

	return $pages[0] ?? null;
}
