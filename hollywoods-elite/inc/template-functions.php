<?php
/**
 * Shared helpers used by every template: queries, breadcrumbs, images,
 * menus, notices and card data.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ==========================================================================
   Options / contact
   ========================================================================== */

/**
 * Theme mod with default fallback.
 *
 * @param string $key     Mod key.
 * @param mixed  $default Optional explicit default.
 * @return mixed
 */
function hollywoods_mod( $key, $default = null ) {
	if ( null === $default ) {
		$defaults = hollywoods_default_mods();
		$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	}
	return get_theme_mod( $key, $default );
}

/**
 * Contact block as a normalised array.
 *
 * @return array
 */
function hollywoods_contact() {
	return array(
		'phone'         => (string) hollywoods_mod( 'hollywoods_phone' ),
		'phone_display' => (string) hollywoods_mod( 'hollywoods_phone_display' ),
		'email'         => (string) hollywoods_mod( 'hollywoods_email' ),
		'hours'         => (string) hollywoods_mod( 'hollywoods_hours' ),
		'response_note' => (string) hollywoods_mod( 'hollywoods_response_note' ),
		'notify_email'  => (string) hollywoods_mod( 'hollywoods_notify_email' ),
	);
}

/**
 * URL of the contact page (located by its template), or the homepage anchor.
 *
 * @return string
 */
function hollywoods_contact_url() {
	$page_id = hollywoods_page_id_by_template( 'page-templates/template-contact.php' );
	if ( $page_id ) {
		return get_permalink( $page_id );
	}
	return home_url( '/#he-contact' );
}

/**
 * Finds a page by its assigned page template.
 *
 * @param string $template Template file, e.g. page-templates/template-faq.php.
 * @return int Page ID or 0.
 */
function hollywoods_page_id_by_template( $template ) {
	$pages = get_pages(
		array(
			'post_status' => 'publish',
			'number'      => 100,
		)
	);
	foreach ( (array) $pages as $page ) {
		if ( $template === get_page_template_slug( $page->ID ) ) {
			return (int) $page->ID;
		}
	}
	return 0;
}

/**
 * Primary header call-to-action URL (Customizer override or contact page).
 *
 * @return string
 */
function hollywoods_cta_url() {
	$custom = (string) hollywoods_mod( 'hollywoods_hero_cta_url' );
	return $custom ? $custom : hollywoods_contact_url();
}

/* ==========================================================================
   Directory queries
   ========================================================================== */

/**
 * Validates the directory request ($_GET) once per request.
 *
 * Recognised parameters: s, location (slug), category (slug), orderby
 * (featured|newest|name|rate). Anything active beyond the default state marks
 * the request as "filtered" so inc/seo.php can add noindex,follow.
 *
 * @return array
 */
function hollywoods_directory_request() {
	static $request = null;
	if ( null !== $request ) {
		return $request;
	}

	$request = array(
		's'             => '',
		'location'      => 0,
		'location_slug' => '',
		'category'      => '',
		'orderby'       => 'featured',
		'is_filtered'   => false,
	);

	if ( isset( $_GET['s'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$search = sanitize_text_field( wp_unslash( $_GET['s'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $search ) {
			$request['s']          = $search;
			$request['is_filtered'] = true;
		}
	}

	if ( isset( $_GET['location'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$slug = sanitize_title( wp_unslash( $_GET['location'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $slug ) {
			$found = get_posts(
				array(
					'post_type'      => 'elite_location',
					'name'           => $slug,
					'post_status'    => 'publish',
					'posts_per_page' => 1,
					'fields'         => 'ids',
				)
			);
			if ( $found ) {
				$request['location']      = (int) $found[0];
				$request['location_slug'] = $slug;
				$request['is_filtered']   = true;
			}
		}
	}

	if ( isset( $_GET['category'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$slug = sanitize_title( wp_unslash( $_GET['category'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $slug && term_exists( $slug, 'profile_category' ) ) {
			$request['category']    = $slug;
			$request['is_filtered'] = true;
		}
	}

	if ( isset( $_GET['orderby'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$orderby = sanitize_key( wp_unslash( $_GET['orderby'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( in_array( $orderby, array( 'featured', 'newest', 'name', 'rate' ), true ) ) {
			$request['orderby'] = $orderby;
			if ( 'featured' !== $orderby ) {
				$request['is_filtered'] = true;
			}
		}
	}

	return $request;
}

/**
 * True when the current request carries directory filters that should stay out
 * of the search index (facet duplication).
 *
 * @return bool
 */
function hollywoods_directory_noindex() {
	if ( ! ( is_post_type_archive( 'elite_profile' ) || is_page_template( 'page-templates/template-profiles.php' ) ) ) {
		return false;
	}
	$request = hollywoods_directory_request();
	return ! empty( $request['is_filtered'] );
}

/**
 * Builds the directory WP_Query from validated arguments.
 *
 * @param array $args s, location (ID), category (slug), orderby, paged,
 *                    per_page, featured, post__in, ignore (post ID to exclude).
 * @return WP_Query
 */
function hollywoods_profile_query( $args = array() ) {
	$defaults = array(
		's'          => '',
		'location'   => 0,
		'category'   => '',
		'orderby'    => 'featured',
		'paged'      => 1,
		'per_page'   => 12,
		'featured'   => false,
		'post__in'   => array(),
		'ignore'     => 0,
	);
	$a = wp_parse_args( $args, $defaults );

	$query = array(
		'post_type'      => 'elite_profile',
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, min( 48, (int) $a['per_page'] ) ),
		'paged'          => max( 1, (int) $a['paged'] ),
		'tax_query'      => array(),
	);

	if ( '' !== $a['s'] ) {
		$query['s'] = sanitize_text_field( $a['s'] );
	}

	if ( ! empty( $a['category'] ) ) {
		$query['tax_query'][] = array(
			'taxonomy'         => 'profile_category',
			'field'            => 'slug',
			'terms'            => sanitize_title( $a['category'] ),
			'include_children' => false,
		);
	}

	// Location filter uses the reverse index (fast post__in, no meta scanning).
	$location_ids = array();
	if ( ! empty( $a['location'] ) ) {
		$location_ids = hollywoods_location_profile_ids( (int) $a['location'] );
		if ( empty( $location_ids ) ) {
			$query['post__in'] = array( 0 );
		}
	}

	$intersect = array();
	if ( ! empty( $a['post__in'] ) ) {
		$intersect = array_map( 'intval', (array) $a['post__in'] );
	}
	if ( ! empty( $location_ids ) ) {
		$intersect = empty( $intersect ) ? $location_ids : array_intersect( $intersect, $location_ids );
	}
	if ( ! empty( $intersect ) || ! empty( $a['post__in'] ) || ! empty( $location_ids ) ) {
		$query['post__in'] = empty( $intersect ) ? array( 0 ) : array_values( $intersect );
	}

	if ( ! empty( $a['ignore'] ) ) {
		$query['post__not_in'] = array( (int) $a['ignore'] );
	}

	if ( ! empty( $a['featured'] ) ) {
		$query['meta_key'] = '_he_featured';
		$query['meta_query'] = array(
			array(
				'key'   => '_he_featured',
				'value' => '1',
			),
		);
	}

	switch ( $a['orderby'] ) {
		case 'newest':
			$query['orderby'] = 'date';
			$query['order']   = 'DESC';
			break;
		case 'name':
			$query['orderby'] = 'title';
			$query['order']   = 'ASC';
			break;
		case 'rate':
			$query['meta_key'] = '_he_rate';
			$query['orderby']  = 'meta_value_num';
			$query['order']    = 'ASC';
			break;
		default:
			// Featured first, then most recently published.
			$query['meta_key'] = '_he_featured';
			$query['orderby']  = array(
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
			);
			$query['order']    = 'DESC';
	}

	// Empty taxonomy arrays break some WP versions; drop them.
	if ( empty( $query['tax_query'] ) ) {
		unset( $query['tax_query'] );
	}

	return new WP_Query( $query );
}

/**
 * Featured profiles for the homepage, backfilled with the newest profiles so
 * the spotlight never renders empty.
 *
 * @param int $limit Maximum profiles.
 * @return WP_Post[]
 */
function hollywoods_featured_profiles( $limit = 6 ) {
	$limit = max( 1, (int) $limit );
	$query = hollywoods_profile_query(
		array(
			'featured'  => true,
			'per_page'  => $limit,
			'orderby'   => 'newest',
		)
	);
	$profiles = $query->posts;

	if ( count( $profiles ) < $limit ) {
		$exclude    = wp_list_pluck( $profiles, 'ID' );
		$filler     = hollywoods_profile_query(
			array(
				'per_page' => $limit - count( $profiles ),
				'orderby'  => 'newest',
				'post__in' => array(),
			)
		);
		foreach ( $filler->posts as $post ) {
			if ( ! in_array( (int) $post->ID, $exclude, true ) ) {
				$profiles[] = $post;
			}
			if ( count( $profiles ) >= $limit ) {
				break;
			}
		}
	}

	return $profiles;
}

/**
 * Related profiles: shared locations first, then shared categories, then the
 * newest profiles.
 *
 * @param int $post_id Profile ID.
 * @param int $limit   Maximum results.
 * @return WP_Post[]
 */
function hollywoods_related_profiles( $post_id, $limit = 3 ) {
	$post_id = (int) $post_id;
	$limit   = max( 1, (int) $limit );

	$location_ids = hollywoods_profile_location_ids( $post_id );
	if ( ! empty( $location_ids ) ) {
		// Use the maintained reverse index: exact co-located set, no meta scans.
		$co_located = array();
		foreach ( $location_ids as $location_id ) {
			$co_located = array_merge( $co_located, hollywoods_location_profile_ids( $location_id ) );
		}
		$co_located = array_values( array_diff( array_unique( $co_located ), array( $post_id ) ) );

		if ( ! empty( $co_located ) ) {
			$related = hollywoods_profile_query(
				array(
					'post__in' => $co_located,
					'orderby'  => 'featured',
					'per_page' => $limit,
				)
			);
			if ( $related->have_posts() ) {
				return $related->posts;
			}
		}
	}

	$terms = wp_get_object_terms( $post_id, 'profile_category', array( 'fields' => 'ids' ) );
	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$related = new WP_Query(
			array(
				'post_type'      => 'elite_profile',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'post__not_in'   => array( $post_id ),
				'tax_query'      => array(
					array(
						'taxonomy' => 'profile_category',
						'field'    => 'term_id',
						'terms'    => $terms,
					),
				),
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
		if ( $related->have_posts() ) {
			return $related->posts;
		}
	}

	$recent = hollywoods_profile_query(
		array(
			'per_page' => $limit,
			'orderby'  => 'newest',
			'ignore'   => $post_id,
		)
	);
	return array_slice( $recent->posts, 0, $limit );
}

/**
 * Related articles by shared category.
 *
 * @param int $post_id Post ID.
 * @param int $limit   Maximum results.
 * @return WP_Post[]
 */
function hollywoods_related_posts( $post_id, $limit = 3 ) {
	$categories = wp_get_post_categories( (int) $post_id );
	$args       = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, (int) $limit ),
		'post__not_in'        => array( (int) $post_id ),
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);
	if ( ! empty( $categories ) ) {
		$args['category__in'] = $categories;
	}
	$query = new WP_Query( $args );
	return $query->have_posts() ? $query->posts : array();
}

/* ==========================================================================
   Breadcrumbs
   ========================================================================== */

/**
 * Breadcrumb trail for the current request.
 *
 * @return array[] Each item: array( 'label' => string, 'url' => string|null ).
 */
function hollywoods_breadcrumb_trail() {
	$trail = array( array(
		'label' => __( 'Home', 'hollywoods-elite' ),
		'url'   => home_url( '/' ),
	) );

	if ( is_front_page() ) {
		return array();
	}

	if ( is_post_type_archive( 'elite_profile' ) ) {
		$trail[] = array(
			'label' => __( 'Escorts', 'hollywoods-elite' ),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_singular( 'elite_profile' ) ) {
		$trail[] = array(
			'label' => __( 'Escorts', 'hollywoods-elite' ),
			'url'   => get_post_type_archive_link( 'elite_profile' ),
		);
		$trail[] = array(
			'label' => get_the_title(),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_post_type_archive( 'elite_location' ) ) {
		$trail[] = array(
			'label' => __( 'Locations', 'hollywoods-elite' ),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_singular( 'elite_location' ) ) {
		$trail[] = array(
			'label' => __( 'Locations', 'hollywoods-elite' ),
			'url'   => get_post_type_archive_link( 'elite_location' ),
		);
		$trail[] = array(
			'label' => get_the_title(),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_singular( 'post' ) ) {
		$trail[] = array(
			'label' => __( 'Journal', 'hollywoods-elite' ),
			'url'   => get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : get_post_type_archive_link( 'post' ),
		);
		$category = get_the_category();
		if ( ! empty( $category ) ) {
			$trail[] = array(
				'label' => $category[0]->name,
				'url'   => get_category_link( $category[0] ),
			);
		}
		$trail[] = array(
			'label' => get_the_title(),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_home() || is_post_type_archive( 'post' ) ) {
		$trail[] = array(
			'label' => __( 'Journal', 'hollywoods-elite' ),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_search() ) {
		$trail[] = array(
			'label' => __( 'Search', 'hollywoods-elite' ),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_404() ) {
		$trail[] = array(
			'label' => __( 'Page not found', 'hollywoods-elite' ),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_page() ) {
		$ancestors = get_post_ancestors( get_the_ID() );
		foreach ( array_reverse( $ancestors ) as $ancestor_id ) {
			$trail[] = array(
				'label' => get_the_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$trail[] = array(
			'label' => get_the_title(),
			'url'   => null,
		);
		return $trail;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		$trail[] = array(
			'label' => $term->name,
			'url'   => null,
		);
		return $trail;
	}

	if ( is_archive() ) {
		$trail[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => null,
		);
		return $trail;
	}

	return $trail;
}

/* ==========================================================================
   Images
   ========================================================================== */

/**
 * Default `sizes` attribute per generated image size (keeps layout shift low
 * and downloads minimal).
 *
 * @param string $size Image size name.
 * @return string
 */
function hollywoods_default_sizes( $size ) {
	$map = array(
		'he-card'     => '(max-width: 560px) 44vw, (max-width: 900px) 32vw, 300px',
		'he-portrait' => '(max-width: 760px) 92vw, 480px',
		'he-hero'     => '100vw',
		'he-location' => '(max-width: 560px) 92vw, (max-width: 900px) 45vw, 380px',
		'he-wide'     => '(max-width: 760px) 92vw, 760px',
		'he-gallery'  => '(max-width: 760px) 92vw, 420px',
		'thumbnail'   => '80px',
		'medium'      => '(max-width: 760px) 92vw, 300px',
		'large'       => '(max-width: 760px) 92vw, 800px',
	);
	return isset( $map[ $size ] ) ? $map[ $size ] : '100vw';
}

/**
 * Prints a post thumbnail with width/height, srcset/sizes, lazy loading and
 * optional eager + high priority (LCP) attributes.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 * @param array  $attr    Extra attributes (alt, class, fetchpriority, loading...).
 */
function hollywoods_img( $post_id, $size = 'he-card', $attr = array() ) {
	$post_id = (int) $post_id;
	if ( ! has_post_thumbnail( $post_id ) ) {
		return;
	}
	$defaults = array(
		'sizes'          => hollywoods_default_sizes( $size ),
		'loading'        => 'lazy',
		'decoding'       => 'async',
		'alt'            => trim( wp_strip_all_tags( get_the_title( $post_id ) ) ),
	);
	$attr = array_merge( $defaults, $attr );
	echo get_the_post_thumbnail( $post_id, $size, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- generated by WordPress.
}

/* ==========================================================================
   Menus, logo, social
   ========================================================================== */

/**
 * Fallback primary menu (list of top-level pages) when no menu is assigned.
 */
function hollywoods_fallback_menu() {
	$items = wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
		)
	);
	if ( ! $items ) {
		return;
	}
	echo '<ul id="primary-menu" class="nav-menu">' . $items . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-generated list.
}

/**
 * Site logo or typographic wordmark fallback.
 *
 * @param bool $footer Whether this is the footer instance.
 */
function hollywoods_logo( $footer = false ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$tag = $footer ? 'span' : 'span';
	printf(
		'<a class="he-wordmark%s" href="%s" rel="home"><span class="he-wordmark-kicker">%s</span><span class="he-wordmark-main">%s<em>%s</em></span></a>',
		$footer ? ' he-wordmark--footer' : '',
		esc_url( home_url( '/' ) ),
		esc_html__( "HOLLYWOOD'S", 'hollywoods-elite' ),
		esc_html__( 'Elite ', 'hollywoods-elite' ),
		esc_html__( 'Escorts', 'hollywoods-elite' )
	);
}

/**
 * Configured social links (only rendered when a URL is set).
 *
 * @return array[] Each: array( 'label', 'url', 'icon' ).
 */
function hollywoods_social_links() {
	$sources = array(
		'instagram' => array(
			'label' => __( 'Instagram', 'hollywoods-elite' ),
			'icon'  => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor"/>',
		),
		'x'         => array(
			'label' => __( 'X', 'hollywoods-elite' ),
			'icon'  => '<path d="M4 4l6.6 8.6L4.3 20h2.2l5.2-5.9L16.6 20H20l-6.9-9L19.4 4h-2.2l-4.8 5.5L7.6 4H4z" fill="currentColor"/>',
		),
		'facebook'  => array(
			'label' => __( 'Facebook', 'hollywoods-elite' ),
			'icon'  => '<path d="M13.6 21v-7.4h2.5l.4-2.9h-2.9V8.9c0-.8.2-1.4 1.4-1.4h1.6V4.9c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.3H8v2.9h2.4V21h3.2z" fill="currentColor"/>',
		),
		'telegram'  => array(
			'label' => __( 'Telegram', 'hollywoods-elite' ),
			'icon'  => '<path d="M20.7 4.3 3.9 10.7c-1.1.4-1.1 1.1-.2 1.4l4.3 1.3 1.6 5c.2.6.4.8 1 .8.5 0 .7-.2 1-.5l2.1-2 4.4 3.2c.8.5 1.4.2 1.6-.7l2.9-13.6c.3-1.2-.5-1.7-1.4-1.3zM8.6 13.2l8.7-5.5c.4-.2.8-.1.5.2l-7.5 6.8-.3 3.1-1.4-4.6z" fill="currentColor"/>',
		),
	);

	$links = array();
	foreach ( $sources as $key => $source ) {
		$url = (string) hollywoods_mod( 'hollywoods_social_' . $key );
		if ( '' !== $url ) {
			$links[] = array(
				'label' => $source['label'],
				'url'   => $url,
				'icon'  => $source['icon'],
			);
		}
	}
	return $links;
}

/**
 * Prints configured social links as an accessible list.
 */
function hollywoods_social_icons() {
	$links = hollywoods_social_links();
	if ( empty( $links ) ) {
		return;
	}
	echo '<ul class="he-social">';
	foreach ( $links as $link ) {
		printf(
			'<li><a href="%s" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">%s</svg><span class="screen-reader-text">%s</span></a></li>',
			esc_url( $link['url'] ),
			$link['icon'], // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG path data.
			esc_html( sprintf( __( '%s (opens in a new tab)', 'hollywoods-elite' ), $link['label'] ) )
		);
	}
	echo '</ul>';
}

/* ==========================================================================
   Notices, form helpers, headings
   ========================================================================== */

/**
 * Status notices after the contact form redirect (sanitised, escaped).
 */
function hollywoods_status_notice() {
	if ( empty( $_GET['he_status'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$status = sanitize_key( wp_unslash( $_GET['he_status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$map    = array(
		'sent'  => array(
			'type' => 'success',
			'text' => __( 'Thank you — your enquiry has been sent. Our concierge will reply shortly.', 'hollywoods-elite' ),
		),
		'error' => array(
			'type' => 'error',
			'text' => __( 'Sorry, your enquiry could not be sent. Please check the form and try again.', 'hollywoods-elite' ),
		),
		'rate'  => array(
			'type' => 'error',
			'text' => __( 'Too many enquiries from your connection. Please wait a few minutes and try again.', 'hollywoods-elite' ),
		),
		'hp'    => array(
			'type' => 'error',
			'text' => __( 'Sorry, your enquiry could not be sent. Please check the form and try again.', 'hollywoods-elite' ),
		),
		'consent' => array(
			'type' => 'error',
			'text' => __( 'Please accept the privacy notice before sending your enquiry.', 'hollywoods-elite' ),
		),
	);
	if ( ! isset( $map[ $status ] ) ) {
		return;
	}
	printf(
		'<div class="he-notice he-notice--%1$s" role="%2$s"><p>%3$s</p></div>',
		esc_attr( $map[ $status ]['type'] ),
		'error' === $map[ $status ]['type'] ? 'alert' : 'status',
		esc_html( $map[ $status ]['text'] )
	);
}

/**
 * Renders the contact form.
 *
 * @param array $args compact (bool) — shows a reduced field set on the homepage.
 */
function hollywoods_render_contact_form( $args = array() ) {
	$args   = wp_parse_args(
		$args,
		array(
			'compact' => false,
		)
	);
	get_template_part( 'template-parts/contact-form', null, $args );
}

/**
 * Select options for locations.
 *
 * @return array[] Each: array( 'id', 'title' ).
 */
function hollywoods_location_options() {
	$locations = get_posts(
		array(
			'post_type'      => 'elite_location',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	$options = array();
	foreach ( $locations as $location ) {
		$options[] = array(
			'id'    => $location->ID,
			'title' => $location->post_title,
		);
	}
	return $options;
}

/**
 * Standard section heading markup.
 *
 * @param string $kicker  Small eyebrow text.
 * @param string $title   Heading (may contain <em> for the accent).
 * @param string $text    Optional intro paragraph.
 * @param string $align   'center' or 'left'.
 * @param string $id      Optional heading id (for aria-labelledby).
 */
function hollywoods_section_head( $kicker, $title, $text = '', $align = 'center', $id = '' ) {
	echo '<header class="he-section-head he-section-head--' . esc_attr( $align ) . '">';
	if ( '' !== $kicker ) {
		echo '<p class="he-kicker">' . esc_html( $kicker ) . '</p>';
	}
	printf(
		'<h2 class="he-section-title"%s>%s</h2>',
		'' !== $id ? ' id="' . esc_attr( $id ) . '"' : '',
		wp_kses_post( $title )
	);
	if ( '' !== $text ) {
		echo '<p class="he-section-intro">' . esc_html( $text ) . '</p>';
	}
	echo '</header>';
}

/**
 * First published page using a given template, with a slug fallback.
 *
 * @param string $template Template path.
 * @param string $slug     Page slug fallback.
 * @return int
 */
function hollywoods_page_id( $template, $slug ) {
	$id = hollywoods_page_id_by_template( $template );
	if ( $id ) {
		return $id;
	}
	$page = get_page_by_path( $slug );
	return $page ? (int) $page->ID : 0;
}
