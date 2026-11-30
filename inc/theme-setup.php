<?php
/**
 * Initialize the theme on activation.
 *
 * @package simplejack
 */

function simple_jack_initialize() {
	simple_jack_create_starter_content();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'simple_jack_initialize' );
