<?php
/**
 * Styles, fonts and scripts.
 *
 * Performance notes:
 * - Two small stylesheets (design system, then breakpoints) — no frameworks.
 * - Locally hosted woff2 fonts with font-display: swap; the two critical faces
 *   are preloaded to avoid layout shift.
 * - navigation.js is deferred and only enqueued on the front end.
 * - The LCP hero image is rendered by the homepage template with
 *   loading="eager" fetchpriority="high" (never lazy loaded).
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end assets.
 */
function hollywoods_enqueue_assets() {
	if ( is_admin() ) {
		return;
	}

	wp_enqueue_style(
		'hollywoods-main',
		HOLLYWOODS_URL . 'assets/css/main.css',
		array(),
		HOLLYWOODS_VERSION
	);

	wp_enqueue_style(
		'hollywoods-responsive',
		HOLLYWOODS_URL . 'assets/css/responsive.css',
		array( 'hollywoods-main' ),
		HOLLYWOODS_VERSION
	);

	wp_enqueue_script(
		'hollywoods-navigation',
		HOLLYWOODS_URL . 'assets/js/navigation.js',
		array(),
		HOLLYWOODS_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hollywoods_enqueue_assets' );

/**
 * Preloads the two critical font files (regular + italic display face) so the
 * first paint does not wait on a CSS round trip.
 */
function hollywoods_preload_fonts() {
	if ( is_admin() ) {
		return;
	}
	$fonts = array(
		'assets/fonts/playfair-display-latin-wght-normal.woff2',
		'assets/fonts/inter-latin-wght-normal.woff2',
	);
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" as="font" type="font/woff2" href="%s" crossorigin>' . "\n",
			esc_url( HOLLYWOODS_URL . $font )
		);
	}
}
add_action( 'wp_head', 'hollywoods_preload_fonts', 1 );

/**
 * Preconnect is not needed (all assets are local); this filter exists so child
 * themes can extend resource hints without replacing wp_head.
 *
 * @param array  $urls          URLs to print.
 * @param string $relation_type Relation type.
 * @return array
 */
function hollywoods_resource_hints( $urls, $relation_type ) {
	return $urls;
}
add_filter( 'wp_resource_hints', 'hollywoods_resource_hints', 10, 2 );
