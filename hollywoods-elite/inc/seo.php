<?php
/**
 * SEO layer: unique titles and descriptions, canonical URLs, robots directives,
 * Open Graph / Twitter cards and JSON-LD structured data.
 *
 * Everything here deactivates automatically when an established SEO plugin
 * (Yoast, Rank Math, All in One SEO, SEOPress, The SEO Framework…) is active,
 * so metadata is never duplicated.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detects an active SEO plugin (filterable for other plugins).
 *
 * @return bool
 */
function hollywoods_seo_plugin_active() {
	$active = class_exists( 'WPSEO_Options' )      // Yoast SEO.
		|| defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )           // Rank Math.
		|| defined( 'AIOSEO_VERSION' )              // All in One SEO.
		|| defined( 'SEOPRESS_VERSION' )            // SEOPress.
		|| defined( 'SLIM_SEO_VERSION' )            // Slim SEO.
		|| class_exists( 'TheSEOFramework\Loader' ); // The SEO Framework.

	/**
	 * Lets other plugins/themes report that an SEO plugin is handling metadata.
	 *
	 * @param bool $active Whether an SEO plugin is active.
	 */
	return (bool) apply_filters( 'hollywoods_seo_plugin_active', $active );
}

/**
 * Meta description for the current request (falls back sensibly).
 *
 * @return string Empty string when none should be printed.
 */
function hollywoods_meta_description() {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$seo     = (string) get_post_meta( $post_id, '_he_seo_desc', true );
		if ( '' !== $seo ) {
			return $seo;
		}
		$excerpt = get_the_excerpt( $post_id );
		if ( $excerpt ) {
			return wp_trim_words( wp_strip_all_tags( $excerpt ), 32, '…' );
		}
		$content = get_post_field( 'post_content', $post_id );
		if ( $content ) {
			return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $content ) ), 32, '…' );
		}
	}

	if ( is_post_type_archive( 'elite_profile' ) ) {
		return (string) hollywoods_mod( 'hollywoods_directory_intro' );
	}

	if ( is_tax( 'profile_category' ) ) {
		$term = get_queried_object();
		if ( $term && $term->description ) {
			return wp_trim_words( wp_strip_all_tags( $term->description ), 32, '…' );
		}
	}

	if ( is_home() || is_post_type_archive( 'post' ) ) {
		return __( 'Notes on discretion, etiquette and Los Angeles — the journal at Hollywood\'s Elite Escorts.', 'hollywoods-elite' );
	}

	return '';
}

/**
 * Overrides the document title with the SEO field when set (no plugin case).
 *
 * @param array $parts Title parts.
 * @return array
 */
function hollywoods_document_title_parts( $parts ) {
	if ( hollywoods_seo_plugin_active() || ! is_singular() ) {
		return $parts;
	}
	$seo_title = (string) get_post_meta( get_queried_object_id(), '_he_seo_title', true );
	if ( '' !== $seo_title ) {
		$parts['title'] = $seo_title;
	}
	return $parts;
}
add_filter( 'document_title_parts', 'hollywoods_document_title_parts' );

/**
 * Prints meta description and canonical URL (theme-side fallbacks).
 */
function hollywoods_seo_head_output() {
	if ( hollywoods_seo_plugin_active() || is_admin() ) {
		return;
	}

	$description = hollywoods_meta_description();
	if ( '' !== $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	$canonical = hollywoods_canonical_url();
	if ( $canonical ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
	}
}
add_action( 'wp_head', 'hollywoods_seo_head_output', 2 );

/**
 * Canonical URL for the current request.
 *
 * - Filtered directory requests canonicalise to the unfiltered archive base
 *   (faceted URLs stay out of the index as duplicates).
 * - Paged archives canonicalise to themselves.
 * - Core already handles singular pages, so those are skipped here.
 *
 * @return string Empty string when no canonical should be printed.
 */
function hollywoods_canonical_url() {
	if ( is_singular() || is_404() || is_search() || is_front_page() ) {
		return '';
	}

	if ( is_post_type_archive( 'elite_profile' ) || is_page_template( 'page-templates/template-profiles.php' ) ) {
		$base    = get_post_type_archive_link( 'elite_profile' );
		$paged   = (int) get_query_var( 'paged' );
		$request = hollywoods_directory_request();

		if ( ! empty( $request['is_filtered'] ) ) {
			return $base; // Facets consolidate to the clean archive URL.
		}
		if ( $paged > 1 ) {
			return add_query_arg( 'paged', $paged, $base );
		}
		return $base;
	}

	if ( is_post_type_archive( 'elite_location' ) ) {
		$base  = get_post_type_archive_link( 'elite_location' );
		$paged = (int) get_query_var( 'paged' );
		return $paged > 1 ? add_query_arg( 'paged', $paged, $base ) : $base;
	}

	if ( is_post_type_archive() || is_archive() || is_home() ) {
		return get_pagenum_link( 1 );
	}

	return '';
}

/**
 * Robots directives: filtered directory facets and search stay noindex,follow.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function hollywoods_robots_directives( $robots ) {
	if ( hollywoods_directory_noindex() ) {
		$robots['noindex']  = true;
		$robots['follow']   = true;
		unset( $robots['index'] );
	}
	return $robots;
}
add_filter( 'wp_robots', 'hollywoods_robots_directives' );

/**
 * Open Graph + Twitter card output (only when no SEO plugin owns metadata).
 */
function hollywoods_social_meta() {
	if ( hollywoods_seo_plugin_active() || is_admin() || is_search() || is_404() ) {
		return;
	}

	$is_post  = is_singular( 'post' );
	$title    = wp_get_document_title();
	$desc     = hollywoods_meta_description();
	$url      = hollywoods_canonical_url();
	if ( '' === $url ) {
		$url = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	}
	$image    = hollywoods_social_image();

	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( str_replace( '-', '_', get_bloginfo( 'language' ) ) ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $is_post ? 'article' : 'website' ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( '' !== $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}

	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( '' !== $desc ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $image ) {
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image ) );
	}
}
add_action( 'wp_head', 'hollywoods_social_meta', 3 );

/**
 * Best available social share image for the current request.
 *
 * @return string Absolute URL or empty.
 */
function hollywoods_social_image() {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( has_post_thumbnail( $post_id ) ) {
			$src = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'large' );
			if ( $src ) {
				return $src[0];
			}
		}
	}

	$custom = absint( hollywoods_mod( 'hollywoods_hero_image' ) );
	if ( $custom ) {
		$src = wp_get_attachment_image_src( $custom, 'large' );
		if ( $src ) {
			return $src[0];
		}
	}

	$default = HOLLYWOODS_DIR . 'assets/images/hero-la-night.jpg';
	if ( is_readable( $default ) ) {
		return HOLLYWOODS_URL . 'assets/images/hero-la-night.jpg';
	}
	return '';
}

/**
 * Prints a JSON-LD graph item.
 *
 * @param array $data Structured data.
 */
function hollywoods_print_json_ld( $data ) {
	if ( empty( $data ) ) {
		return;
	}
	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}

/**
 * Structured data for the current request.
 *
 * - BreadcrumbList: matches the visible breadcrumb navigation.
 * - FAQPage: FAQ template and locations with editor-managed questions
 *   (only when no plugin already emits schema).
 * - Article: single blog posts.
 * - WebSite + SearchAction: homepage only.
 *
 * Fake ratings/reviews are never generated.
 */
function hollywoods_structured_data() {
	if ( hollywoods_seo_plugin_active() || is_admin() || is_404() || is_search() ) {
		return;
	}

	// Breadcrumbs.
	$trail = hollywoods_breadcrumb_trail();
	if ( ! empty( $trail ) ) {
		$items = array();
		$total = count( $trail );
		foreach ( $trail as $index => $crumb ) {
			$item = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => wp_strip_all_tags( $crumb['label'] ),
			);
			if ( null !== $crumb['url'] ) {
				$item['item'] = $crumb['url'];
			}
			$items[] = $item;
		}
		hollywoods_print_json_ld(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $items,
			)
		);
	}

	// FAQPage.
	$faq_items = array();
	if ( is_page_template( 'page-templates/template-faq.php' ) ) {
		$faq_items = hollywoods_faq_items( get_queried_object_id() );
	} elseif ( is_singular( 'elite_location' ) ) {
		$faq_items = hollywoods_faq_items( get_queried_object_id() );
	}
	if ( ! empty( $faq_items ) ) {
		$main_entities = array();
		foreach ( $faq_items as $item ) {
			$main_entities[] = array(
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $item['a'],
				),
			);
		}
		hollywoods_print_json_ld(
			array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $main_entities,
			)
		);
	}

	// Article.
	if ( is_singular( 'post' ) ) {
		$post_id = get_queried_object_id();
		$data    = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'Article',
			'headline'         => wp_strip_all_tags( get_the_title( $post_id ) ),
			'datePublished'    => get_the_date( 'c', $post_id ),
			'dateModified'     => get_the_modified_date( 'c', $post_id ),
			'mainEntityOfPage' => get_permalink( $post_id ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ),
			),
			'publisher'        => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
		);
		if ( has_post_thumbnail( $post_id ) ) {
			$src = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'large' );
			if ( $src ) {
				$data['image'] = $src[0];
			}
		}
		hollywoods_print_json_ld( $data );
	}

	// WebSite with SearchAction (homepage only).
	if ( is_front_page() ) {
		hollywoods_print_json_ld(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'WebSite',
				'name'            => get_bloginfo( 'name' ),
				'url'             => home_url( '/' ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => home_url( '/?s={search_term_string}' ),
					'query-input' => 'required name=search_term_string',
				),
			)
		);
	}
}
add_action( 'wp_head', 'hollywoods_structured_data', 4 );
