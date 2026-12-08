<?php
/**
 * Hollywood's Elite Escorts — theme bootstrap.
 *
 * Loads the theme modules. No business logic lives here; each concern is
 * handled by a file in /inc so the theme stays easy to maintain.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HOLLYWOODS_VERSION', '1.0.0' );
define( 'HOLLYWOODS_DIR', trailingslashit( get_template_directory() ) );
define( 'HOLLYWOODS_URL', trailingslashit( get_template_directory_uri() ) );

/*
 * Theme modules, in dependency order.
 * - setup: theme supports, menus, image sizes.
 * - post-types / taxonomies / metadata: content model.
 * - template-functions: shared helpers used by every template.
 * - customizer: global branding + contact settings.
 * - security: form processing, rate limiting, security headers.
 * - seo: titles, descriptions, canonical, robots, Open Graph, JSON-LD.
 * - homepage: the front page sections (shared with the Homepage template).
 * - demo-import: one-click full content import (Appearance → Hollywood Setup).
 * - enqueue: styles, fonts and scripts.
 */
$hollywoods_includes = array(
	'/inc/setup.php',
	'/inc/post-types.php',
	'/inc/taxonomies.php',
	'/inc/metadata.php',
	'/inc/template-functions.php',
	'/inc/customizer.php',
	'/inc/security.php',
	'/inc/seo.php',
	'/inc/homepage.php',
	'/inc/demo-import.php',
	'/inc/enqueue.php',
);

foreach ( $hollywoods_includes as $hollywoods_file ) {
	$hollywoods_path = HOLLYWOODS_DIR . ltrim( $hollywoods_file, '/' );
	if ( is_readable( $hollywoods_path ) ) {
		require_once $hollywoods_path;
	}
}
