<?php
/**
 * Registered post meta, sanitization/authorization callbacks, data helpers and
 * the profile ↔ location relationship index.
 *
 * Relationship model:
 * - Profiles store their location IDs in `_he_location_ids` (single, indexed
 *   array meta) — edited from the profile's meta box.
 * - Each location keeps a reverse index of profile IDs in `_he_profile_ids`,
 *   synchronised on every profile save/delete so location pages can run a
 *   cheap `post__in` query instead of scanning serialized meta.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Authorization callback for every registered meta key.
 *
 * @param bool   $allowed  Whether the user is allowed to edit.
 * @param string $meta_key Meta key.
 * @param int    $post_id  Post ID.
 * @return bool
 */
function hollywoods_meta_auth( $allowed, $meta_key, $post_id ) {
	return current_user_can( 'edit_post', (int) $post_id );
}

/**
 * Sanitizer for arrays of integers (locations, gallery).
 *
 * @param mixed $value Raw value.
 * @return int[]
 */
function hollywoods_sanitize_id_array( $value ) {
	if ( ! is_array( $value ) ) {
		return array();
	}
	$ids = array();
	foreach ( $value as $id ) {
		$id = absint( $id );
		if ( $id ) {
			$ids[] = $id;
		}
	}
	return array_values( array_unique( $ids ) );
}

/**
 * Sanitizer for FAQ rows.
 *
 * @param mixed $value Raw value.
 * @return array[]
 */
function hollywoods_sanitize_faq_array( $value ) {
	if ( ! is_array( $value ) ) {
		return array();
	}
	$items = array();
	foreach ( array_slice( $value, 0, 50 ) as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$q = isset( $row['q'] ) ? sanitize_text_field( $row['q'] ) : '';
		$a = isset( $row['a'] ) ? sanitize_textarea_field( $row['a'] ) : '';
		if ( '' !== $q && '' !== $a ) {
			$items[] = array(
				'q' => $q,
				'a' => $a,
			);
		}
	}
	return $items;
}

/**
 * Registers all post meta with type, sanitization, authorization and REST
 * settings.
 */
function hollywoods_register_meta() {
	$profile_meta = array(
		'_he_age'          => array( 'type' => 'integer' ),
		'_he_height'       => array( 'type' => 'string' ),
		'_he_eyes'         => array( 'type' => 'string' ),
		'_he_hair'         => array( 'type' => 'string' ),
		'_he_nationality'  => array( 'type' => 'string' ),
		'_he_languages'    => array( 'type' => 'string' ),
		'_he_rate'         => array( 'type' => 'integer' ),
		'_he_featured'     => array( 'type' => 'string' ),
		'_he_inquiry_url'  => array( 'type' => 'string' ),
		'_he_seo_title'    => array( 'type' => 'string' ),
		'_he_seo_desc'     => array( 'type' => 'string' ),
		'_he_location_ids' => array(
			'type'    => 'array',
			'items'   => array( 'type' => 'integer' ),
			'single'  => true,
		),
	);

	foreach ( $profile_meta as $key => $args ) {
		$integer = 'integer' === $args['type'];
		$array   = 'array' === $args['type'];
		register_post_meta(
			'elite_profile',
			$key,
			array(
				'type'              => $args['type'],
				'single'            => isset( $args['single'] ) ? $args['single'] : true,
				'show_in_rest'      => true,
				'schema'            => $array ? $args : null,
				'sanitize_callback' => $array ? 'hollywoods_sanitize_id_array' : ( $integer ? 'absint' : 'sanitize_text_field' ),
				'auth_callback'     => 'hollywoods_meta_auth',
			)
		);
	}

	// Gallery sanitizer allows only attachment IDs.
	register_post_meta(
		'elite_profile',
		'_he_gallery',
		array(
			'type'              => 'array',
			'single'            => true,
			'show_in_rest'      => true,
			'schema'            => array(
				'type'  => 'array',
				'items' => array( 'type' => 'integer' ),
			),
			'sanitize_callback' => 'hollywoods_sanitize_id_array',
			'auth_callback'     => 'hollywoods_meta_auth',
		)
	);

	register_post_meta(
		'elite_location',
		'_he_region',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => 'hollywoods_meta_auth',
		)
	);

	register_post_meta(
		'elite_location',
		'_he_profile_ids',
		array(
			'type'              => 'array',
			'single'            => true,
			'show_in_rest'      => false,
			'sanitize_callback' => 'hollywoods_sanitize_id_array',
			'auth_callback'     => 'hollywoods_meta_auth',
		)
	);

	foreach ( array( 'elite_location', 'page' ) as $type ) {
		register_post_meta(
			$type,
			'_he_faq_items',
			array(
				'type'              => 'array',
				'single'            => true,
				'show_in_rest'      => true,
				'schema'            => array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'q' => array( 'type' => 'string' ),
							'a' => array( 'type' => 'string' ),
						),
					),
				),
				'sanitize_callback' => 'hollywoods_sanitize_faq_array',
				'auth_callback'     => 'hollywoods_meta_auth',
			)
		);
	}

	foreach ( array( 'page', 'post', 'elite_profile', 'elite_location' ) as $type ) {
		register_post_meta(
			$type,
			'_he_seo_title',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => 'hollywoods_meta_auth',
			)
		);
		register_post_meta(
			$type,
			'_he_seo_desc',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_textarea_field',
				'auth_callback'     => 'hollywoods_meta_auth',
			)
		);
	}
}
add_action( 'init', 'hollywoods_register_meta', 5 );

/* ==========================================================================
   Helpers
   ========================================================================== */

/**
 * Normalised profile data for templates, cards and schema.
 *
 * @param int $post_id Profile ID.
 * @return array
 */
function hollywoods_profile_data( $post_id ) {
	$post_id = (int) $post_id;
	$default = array(
		'age'          => 0,
		'height'       => '',
		'eyes'         => '',
		'hair'         => '',
		'nationality'  => '',
		'languages'    => '',
		'rate'         => 0,
		'featured'     => false,
		'inquiry_url'  => '',
		'location_ids' => array(),
		'gallery'      => array(),
	);

	foreach ( $default as $key => $fallback ) {
		$value      = get_post_meta( $post_id, '_he_' . $key, true );
		$default[ $key ] = ( '' === $value || null === $value ) ? $fallback : $value;
	}

	$default['age']         = (int) $default['age'];
	$default['rate']        = (int) $default['rate'];
	$default['featured']    = '1' === $default['featured'];
	$default['location_ids'] = array_map( 'intval', (array) $default['location_ids'] );
	$default['gallery']     = array_map( 'intval', (array) $default['gallery'] );

	return $default;
}

/**
 * Locations assigned to a profile.
 *
 * @param int $post_id Profile ID.
 * @return WP_Post[]
 */
function hollywoods_profile_locations( $post_id ) {
	$ids = hollywoods_profile_location_ids( $post_id );
	if ( empty( $ids ) ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'   => 'elite_location',
			'post_status' => 'publish',
			'post__in'    => $ids,
			'orderby'     => 'menu_order title',
			'order'       => 'ASC',
			'numberposts' => -1,
		)
	);
	return $posts ? $posts : array();
}

/**
 * Location IDs assigned to a profile.
 *
 * @param int $post_id Profile ID.
 * @return int[]
 */
function hollywoods_profile_location_ids( $post_id ) {
	$ids = get_post_meta( (int) $post_id, '_he_location_ids', true );
	return is_array( $ids ) ? array_map( 'intval', $ids ) : array();
}

/**
 * Reverse index: profile IDs assigned to a location.
 *
 * @param int $location_id Location ID.
 * @return int[]
 */
function hollywoods_location_profile_ids( $location_id ) {
	$ids = get_post_meta( (int) $location_id, '_he_profile_ids', true );
	return is_array( $ids ) ? array_map( 'intval', $ids ) : array();
}

/**
 * Synchronises the reverse index after a profile's locations change.
 *
 * @param int   $profile_id   Profile ID.
 * @param int[] $location_ids New location IDs.
 */
function hollywoods_sync_profile_locations( $profile_id, $location_ids ) {
	$profile_id = (int) $profile_id;
	$old_ids    = hollywoods_profile_location_ids( $profile_id );
	$new_ids    = array_map( 'intval', (array) $location_ids );

	foreach ( array_diff( $old_ids, $new_ids ) as $removed ) {
		$indexed       = hollywoods_location_profile_ids( $removed );
		$indexed       = array_values( array_diff( $indexed, array( $profile_id ) ) );
		update_post_meta( $removed, '_he_profile_ids', $indexed );
	}

	foreach ( array_diff( $new_ids, $old_ids ) as $added ) {
		if ( 'elite_location' !== get_post_type( $added ) ) {
			continue;
		}
		$indexed = hollywoods_location_profile_ids( $added );
		$indexed[] = $profile_id;
		update_post_meta( $added, '_he_profile_ids', array_values( array_unique( $indexed ) ) );
	}

	update_post_meta( $profile_id, '_he_location_ids', $new_ids );
}

/**
 * Gallery attachment IDs (validated).
 *
 * @param int $post_id Profile ID.
 * @return int[]
 */
function hollywoods_gallery_ids( $post_id ) {
	$ids = get_post_meta( (int) $post_id, '_he_gallery', true );
	if ( ! is_array( $ids ) ) {
		return array();
	}
	$valid = array();
	foreach ( $ids as $id ) {
		$id = absint( $id );
		if ( $id && 'attachment' === get_post_type( $id ) && wp_attachment_is_image( $id ) ) {
			$valid[] = $id;
		}
	}
	return $valid;
}

/**
 * FAQ rows for a post.
 *
 * @param int $post_id Post ID.
 * @return array[] Each item: array( 'q' => string, 'a' => string ).
 */
function hollywoods_faq_items( $post_id ) {
	$items = get_post_meta( (int) $post_id, '_he_faq_items', true );
	return is_array( $items ) ? $items : array();
}

/**
 * Published profile count for a location (per-request cached).
 *
 * @param int $location_id Location ID.
 * @return int
 */
function hollywoods_location_profile_count( $location_id ) {
	static $cache = array();
	$location_id = (int) $location_id;
	if ( isset( $cache[ $location_id ] ) ) {
		return $cache[ $location_id ];
	}
	$ids = hollywoods_location_profile_ids( $location_id );
	if ( empty( $ids ) ) {
		return $cache[ $location_id ] = 0;
	}
	$published = get_posts(
		array(
			'post_type'      => 'elite_profile',
			'post_status'    => 'publish',
			'post__in'       => $ids,
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	return $cache[ $location_id ] = count( $published );
}
