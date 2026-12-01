<?php
/**
 * Vinyl Child theme functions.
 *
 * @package vinyl-child
 */

// Stop when this file is opened directly in the browser.
defined( 'ABSPATH' ) || exit;

/**
 * Load the stylesheet of the child theme.
 *
 * Storefront already loads the child stylesheet as "storefront-child-style".
 * I remove that one and load my own, so I control the handle,
 * the dependency and the version.
 */
function vinyl_child_enqueue_styles() {
	wp_dequeue_style( 'storefront-child-style' );

	wp_enqueue_style(
		'vinyl-child-style',
		get_stylesheet_uri(),
		array( 'storefront-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'vinyl_child_enqueue_styles', 40 );

/**
 * Show the top bar with the opening hours above the header.
 *
 * Loads template-parts/top-bar.php from the child theme.
 */
function vinyl_child_top_bar() {
	get_template_part( 'template-parts/top-bar' );
}
add_action( 'storefront_before_header', 'vinyl_child_top_bar' );