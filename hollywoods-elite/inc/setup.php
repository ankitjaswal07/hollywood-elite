<?php
/**
 * Theme setup: supports, menus, image sizes, content width.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers theme supports and navigation menus.
 */
function hollywoods_setup() {
	load_theme_textdomain( 'hollywoods-elite', HOLLYWOODS_DIR . 'languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'hollywoods-elite' ),
			'footer'  => __( 'Footer Navigation', 'hollywoods-elite' ),
		)
	);

	// Consistent card and hero ratios keep layout shift out of the directory.
	add_image_size( 'he-card', 480, 640, true );      // 3:4 profile/location cards.
	add_image_size( 'he-portrait', 720, 960, true );  // Larger profile portrait.
	add_image_size( 'he-hero', 1600, 900, true );     // Homepage hero / wide media.
	add_image_size( 'he-location', 800, 520, true );  // Location cards.
	add_image_size( 'he-wide', 1200, 675, true );     // Editorial / article images.
	add_image_size( 'he-gallery', 900, 1200, true );  // Profile gallery portrait.

	$GLOBALS['content_width'] = apply_filters( 'hollywoods_content_width', 760 );
}
add_action( 'after_setup_theme', 'hollywoods_setup' );

/**
 * Registers the footer widget area (optional; the footer renders its own
 * columns when no widgets are present).
 */
function hollywoods_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer Widgets', 'hollywoods-elite' ),
			'id'            => 'footer-widgets',
			'description'   => __( 'Optional widgets shown above the footer columns.', 'hollywoods-elite' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'hollywoods_widgets_init' );

/**
 * Adds the body class for the current template (kept for child themes).
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function hollywoods_body_classes( $classes ) {
	if ( is_singular( 'elite_profile' ) ) {
		$classes[] = 'he-singular-profile';
	}
	if ( is_post_type_archive( 'elite_profile' ) ) {
		$classes[] = 'he-directory';
	}
	if ( is_front_page() ) {
		$classes[] = 'he-front';
	}
	return $classes;
}
add_filter( 'body_class', 'hollywoods_body_classes' );

/**
 * Uses the theme's own excerpt length and more string for cards.
 *
 * @param int    $length Excerpt length in words.
 * @param int    $post_id Post ID.
 * @return int
 */
function hollywoods_excerpt_length( $length, $post_id = 0 ) {
	if ( in_array( get_post_type( $post_id ), array( 'elite_profile', 'elite_location', 'post' ), true ) ) {
		return 28;
	}
	return $length;
}
add_filter( 'excerpt_length', 'hollywoods_excerpt_length', 20, 1 );

/**
 * Custom "read more" link text.
 *
 * @return string
 */
function hollywoods_excerpt_more() {
	return '&nbsp;&hellip;';
}
add_filter( 'excerpt_more', 'hollywoods_excerpt_more' );
