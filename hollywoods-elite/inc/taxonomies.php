<?php
/**
 * Taxonomies: profile categories ("collections").
 *
 * Location relationships are handled by the elite_location custom post type
 * (see inc/metadata.php) so every location keeps its own indexable page,
 * description and featured image — a taxonomy term could not carry that.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers profile taxonomies.
 */
function hollywoods_register_taxonomies() {
	register_taxonomy(
		'profile_category',
		array( 'elite_profile' ),
		array(
			'labels'            => array(
				'name'              => __( 'Profile Categories', 'hollywoods-elite' ),
				'singular_name'     => __( 'Profile Category', 'hollywoods-elite' ),
				'menu_name'         => __( 'Profile Categories', 'hollywoods-elite' ),
				'all_items'         => __( 'All Categories', 'hollywoods-elite' ),
				'edit_item'         => __( 'Edit Category', 'hollywoods-elite' ),
				'view_item'         => __( 'View Category', 'hollywoods-elite' ),
				'update_item'       => __( 'Update Category', 'hollywoods-elite' ),
				'add_new_item'      => __( 'Add New Category', 'hollywoods-elite' ),
				'new_item_name'     => __( 'New Category Name', 'hollywoods-elite' ),
				'search_items'      => __( 'Search Categories', 'hollywoods-elite' ),
				'not_found'         => __( 'No categories found.', 'hollywoods-elite' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'collection',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'hollywoods_register_taxonomies' );

/**
 * Adds the profile category column to the escorts list table.
 *
 * @param string[] $columns Table columns.
 * @return string[]
 */
function hollywoods_profile_admin_columns( $columns ) {
	$columns['he_locations'] = __( 'Locations', 'hollywoods-elite' );
	return $columns;
}
add_filter( 'manage_elite_profile_posts_columns', 'hollywoods_profile_admin_columns' );

/**
 * Renders the locations column value.
 *
 * @param string $column  Column name.
 * @param int    $post_id Post ID.
 */
function hollywoods_profile_admin_column_content( $column, $post_id ) {
	if ( 'he_locations' !== $column ) {
		return;
	}
	$locations = hollywoods_profile_locations( $post_id );
	if ( empty( $locations ) ) {
		echo '<span aria-hidden="true">&mdash;</span>';
		return;
	}
	$names = array();
	foreach ( $locations as $location ) {
		$names[] = sprintf(
			'<a href="%s">%s</a>',
			esc_url( get_edit_post_link( $location->ID ) ),
			esc_html( $location->post_title )
		);
	}
	echo wp_kses_post( implode( ', ', $names ) );
}
add_action( 'manage_elite_profile_posts_custom_column', 'hollywoods_profile_admin_column_content', 10, 2 );

/**
 * Makes locations sortable by menu order in admin.
 *
 * @param string[] $columns Table columns.
 * @return string[]
 */
function hollywoods_location_admin_columns( $columns ) {
	$columns['he_profile_count'] = __( 'Escorts', 'hollywoods-elite' );
	return $columns;
}
add_filter( 'manage_elite_location_posts_columns', 'hollywoods_location_admin_columns' );

/**
 * Renders the profile count column.
 *
 * @param string $column  Column name.
 * @param int    $post_id Post ID.
 */
function hollywoods_location_admin_column_content( $column, $post_id ) {
	if ( 'he_profile_count' !== $column ) {
		return;
	}
	echo esc_html( count( hollywoods_location_profile_ids( $post_id ) ) );
}
add_action( 'manage_elite_location_posts_custom_column', 'hollywoods_location_admin_column_content', 10, 2 );
