<?php
/**
 * Custom post types: elite_profile, elite_location, elite_testimonial,
 * plus their admin meta boxes and save handlers.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the theme's content types.
 */
function hollywoods_register_post_types() {

	register_post_type(
		'elite_profile',
		array(
			'labels'        => array(
				'name'               => __( 'Escorts', 'hollywoods-elite' ),
				'singular_name'      => __( 'Escort', 'hollywoods-elite' ),
				'menu_name'          => __( 'Escorts', 'hollywoods-elite' ),
				'add_new'            => __( 'Add New', 'hollywoods-elite' ),
				'add_new_item'       => __( 'Add New Escort', 'hollywoods-elite' ),
				'edit_item'          => __( 'Edit Escort', 'hollywoods-elite' ),
				'new_item'           => __( 'New Escort', 'hollywoods-elite' ),
				'view_item'          => __( 'View Escort', 'hollywoods-elite' ),
				'search_items'       => __( 'Search Escorts', 'hollywoods-elite' ),
				'not_found'          => __( 'No escorts found.', 'hollywoods-elite' ),
				'not_found_in_trash' => __( 'No escorts found in Trash.', 'hollywoods-elite' ),
				'all_items'          => __( 'All Escorts', 'hollywoods-elite' ),
			),
			'public'        => true,
			'has_archive'   => 'escorts',
			'rewrite'       => array(
				'slug'       => 'escorts',
				'with_front' => false,
			),
			'menu_position' => 5,
			'menu_icon'     => 'dashicons-universal-access-alt',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'elite_location',
		array(
			'labels'        => array(
				'name'               => __( 'Locations', 'hollywoods-elite' ),
				'singular_name'      => __( 'Location', 'hollywoods-elite' ),
				'menu_name'          => __( 'Locations', 'hollywoods-elite' ),
				'add_new'            => __( 'Add New', 'hollywoods-elite' ),
				'add_new_item'       => __( 'Add New Location', 'hollywoods-elite' ),
				'edit_item'          => __( 'Edit Location', 'hollywoods-elite' ),
				'new_item'           => __( 'New Location', 'hollywoods-elite' ),
				'view_item'          => __( 'View Location', 'hollywoods-elite' ),
				'search_items'       => __( 'Search Locations', 'hollywoods-elite' ),
				'not_found'          => __( 'No locations found.', 'hollywoods-elite' ),
				'all_items'          => __( 'All Locations', 'hollywoods-elite' ),
			),
			'public'        => true,
			'has_archive'   => 'locations',
			'rewrite'       => array(
				'slug'       => 'locations',
				'with_front' => false,
			),
			'menu_position' => 6,
			'menu_icon'     => 'dashicons-location-alt',
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ),
			'show_in_rest'  => true,
		)
	);

	// Testimonials are intentionally not public: they are curated in admin and
	// printed on the homepage only when real, verified reviews exist.
	register_post_type(
		'elite_testimonial',
		array(
			'labels'                => array(
				'name'          => __( 'Testimonials', 'hollywoods-elite' ),
				'singular_name' => __( 'Testimonial', 'hollywoods-elite' ),
				'menu_name'     => __( 'Testimonials', 'hollywoods-elite' ),
				'add_new_item'  => __( 'Add New Testimonial', 'hollywoods-elite' ),
				'edit_item'     => __( 'Edit Testimonial', 'hollywoods-elite' ),
				'all_items'     => __( 'All Testimonials', 'hollywoods-elite' ),
			),
			'public'                => false,
			'show_ui'               => true,
			'show_in_menu'          => true,
			'show_in_rest'          => true,
			'exclude_from_search'   => true,
			'publicly_queryable'    => false,
			'has_archive'           => false,
			'rewrite'               => false,
			'menu_position'         => 7,
			'menu_icon'             => 'dashicons-format-quote',
			'supports'              => array( 'title', 'editor', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'hollywoods_register_post_types' );

/* ==========================================================================
   Meta boxes
   ========================================================================== */

/**
 * Registers all meta boxes.
 */
function hollywoods_add_meta_boxes() {
	add_meta_box(
		'he_profile_details',
		__( 'Profile Details', 'hollywoods-elite' ),
		'hollywoods_profile_details_box',
		'elite_profile',
		'normal',
		'high'
	);

	add_meta_box(
		'he_profile_gallery',
		__( 'Gallery Images', 'hollywoods-elite' ),
		'hollywoods_profile_gallery_box',
		'elite_profile',
		'normal',
		'default'
	);

	add_meta_box(
		'he_location_info',
		__( 'Location Information', 'hollywoods-elite' ),
		'hollywoods_location_info_box',
		'elite_location',
		'normal',
		'high'
	);

	add_meta_box(
		'he_faq_items',
		__( 'FAQ Items', 'hollywoods-elite' ),
		'hollywoods_faq_items_box',
		array( 'elite_location', 'page' ),
		'normal',
		'default'
	);

	// SEO fields only when no established SEO plugin manages them.
	if ( ! function_exists( 'hollywoods_seo_plugin_active' ) || ! hollywoods_seo_plugin_active() ) {
		add_meta_box(
			'he_seo_fields',
			__( 'Search Meta (no SEO plugin detected)', 'hollywoods-elite' ),
			'hollywoods_seo_fields_box',
			array( 'elite_profile', 'elite_location', 'page', 'post' ),
			'normal',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'hollywoods_add_meta_boxes' );

/**
 * Profile details fields.
 *
 * @param WP_Post $post Current post.
 */
function hollywoods_profile_details_box( $post ) {
	wp_nonce_field( 'he_save_profile', 'he_profile_nonce' );
	$d = hollywoods_profile_data( $post->ID );
	$locations = get_posts(
		array(
			'post_type'      => 'elite_location',
			'posts_per_page' => 100,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	?>
	<p class="description" style="margin-top:0">
		<?php esc_html_e( 'All fields are optional except the profile name, portrait and age. Visitors see the short introduction (excerpt) on cards and in search results.', 'hollywoods-elite' ); ?>
	</p>
	<div class="he-fields-grid">
		<p>
			<label for="he_age"><strong><?php esc_html_e( 'Age', 'hollywoods-elite' ); ?></strong> <span aria-hidden="true">*</span></label><br>
			<input type="number" min="18" max="99" id="he_age" name="he_age" value="<?php echo esc_attr( $d['age'] ); ?>" class="small-text" required>
		</p>
		<p>
			<label for="he_height"><strong><?php esc_html_e( 'Height', 'hollywoods-elite' ); ?></strong></label><br>
			<input type="text" id="he_height" name="he_height" value="<?php echo esc_attr( $d['height'] ); ?>" placeholder="5&#39;7&quot; / 170 cm" class="regular-text">
		</p>
		<p>
			<label for="he_eyes"><strong><?php esc_html_e( 'Eyes', 'hollywoods-elite' ); ?></strong></label><br>
			<input type="text" id="he_eyes" name="he_eyes" value="<?php echo esc_attr( $d['eyes'] ); ?>" class="regular-text">
		</p>
		<p>
			<label for="he_hair"><strong><?php esc_html_e( 'Hair', 'hollywoods-elite' ); ?></strong></label><br>
			<input type="text" id="he_hair" name="he_hair" value="<?php echo esc_attr( $d['hair'] ); ?>" class="regular-text">
		</p>
		<p>
			<label for="he_nationality"><strong><?php esc_html_e( 'Nationality', 'hollywoods-elite' ); ?></strong></label><br>
			<input type="text" id="he_nationality" name="he_nationality" value="<?php echo esc_attr( $d['nationality'] ); ?>" class="regular-text">
		</p>
		<p>
			<label for="he_languages"><strong><?php esc_html_e( 'Languages', 'hollywoods-elite' ); ?></strong></label><br>
			<input type="text" id="he_languages" name="he_languages" value="<?php echo esc_attr( $d['languages'] ); ?>" placeholder="<?php esc_attr_e( 'English, French', 'hollywoods-elite' ); ?>" class="regular-text">
		</p>
		<p>
			<label for="he_rate"><strong><?php esc_html_e( 'From rate (USD / hour)', 'hollywoods-elite' ); ?></strong></label><br>
			<input type="number" min="0" step="50" id="he_rate" name="he_rate" value="<?php echo esc_attr( $d['rate'] ); ?>" class="small-text">
		</p>
		<p>
			<label for="he_inquiry_url"><strong><?php esc_html_e( 'Inquiry URL (optional)', 'hollywoods-elite' ); ?></strong></label><br>
			<input type="url" id="he_inquiry_url" name="he_inquiry_url" value="<?php echo esc_attr( $d['inquiry_url'] ); ?>" placeholder="https://" class="regular-text">
		</p>
	</div>
	<p>
		<label>
			<input type="checkbox" name="he_featured" value="1" <?php checked( $d['featured'] ); ?>>
			<strong><?php esc_html_e( 'Featured profile (shown in homepage spotlight)', 'hollywoods-elite' ); ?></strong>
		</label>
	</p>
	<fieldset style="border:1px solid #dcdcde;padding:12px;margin-top:8px;">
		<legend><strong><?php esc_html_e( 'Associated Locations', 'hollywoods-elite' ); ?></strong></legend>
		<?php if ( empty( $locations ) ) : ?>
			<p class="description"><?php esc_html_e( 'No locations exist yet. Create them under Locations → Add New.', 'hollywoods-elite' ); ?></p>
		<?php else : ?>
			<div class="he-checkbox-grid">
				<?php foreach ( $locations as $location ) : ?>
					<label>
						<input type="checkbox" name="he_locations[]" value="<?php echo esc_attr( $location->ID ); ?>" <?php checked( in_array( (int) $location->ID, $d['location_ids'], true ) ); ?>>
						<?php echo esc_html( $location->post_title ); ?>
					</label>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</fieldset>
	<p class="description">
		<?php esc_html_e( 'Use the Excerpt box for the short card introduction. The main editor holds the full biography. Only publish profiles of consenting adults aged 18 or over.', 'hollywoods-elite' ); ?>
	</p>
	<?php
}

/**
 * Gallery media picker.
 *
 * @param WP_Post $post Current post.
 */
function hollywoods_profile_gallery_box( $post ) {
	$ids = hollywoods_gallery_ids( $post->ID );
	?>
	<div id="he-gallery" data-ids="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
		<div class="he-gallery-preview">
			<?php foreach ( $ids as $id ) : ?>
				<figure class="he-gallery-item" data-id="<?php echo esc_attr( $id ); ?>">
					<?php echo wp_get_attachment_image( $id, 'thumbnail' ); ?>
					<button type="button" class="button-link he-gallery-remove" aria-label="<?php esc_attr_e( 'Remove image', 'hollywoods-elite' ); ?>">&times;</button>
				</figure>
			<?php endforeach; ?>
		</div>
		<p>
			<button type="button" class="button" id="he-gallery-add"><?php esc_html_e( 'Add gallery images', 'hollywoods-elite' ); ?></button>
			<span class="description"><?php esc_html_e( 'Images open in an accessible lightbox on the profile page.', 'hollywoods-elite' ); ?></span>
		</p>
		<input type="hidden" name="he_gallery" id="he_gallery_input" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
	</div>
	<?php
}

/**
 * Location information fields.
 *
 * @param WP_Post $post Current post.
 */
function hollywoods_location_info_box( $post ) {
	wp_nonce_field( 'he_save_location', 'he_location_nonce' );
	$region = (string) get_post_meta( $post->ID, '_he_region', true );
	$count  = count( hollywoods_location_profile_ids( $post->ID ) );
	?>
	<p>
		<label for="he_region"><strong><?php esc_html_e( 'Region / area note (optional)', 'hollywoods-elite' ); ?></strong></label><br>
		<input type="text" id="he_region" name="he_region" value="<?php echo esc_attr( $region ); ?>" placeholder="<?php esc_attr_e( 'Los Angeles Westside', 'hollywoods-elite' ); ?>" class="regular-text"><br>
		<span class="description"><?php esc_html_e( 'Shown next to the location name, e.g. “Los Angeles Westside”.', 'hollywoods-elite' ); ?></span>
	</p>
	<p class="description">
		<?php
		printf(
			/* translators: %d: number of linked profiles */
			esc_html__( 'Currently linked profiles: %d. Assign profiles to this location from the Profile Details box on each escort.', 'hollywoods-elite' ),
			(int) $count
		);
		?>
	</p>
	<?php
}

/**
 * Repeater FAQ box (question/answer rows).
 *
 * @param WP_Post $post Current post.
 */
function hollywoods_faq_items_box( $post ) {
	wp_nonce_field( 'he_save_faq', 'he_faq_nonce' );
	$items = hollywoods_faq_items( $post->ID );
	?>
	<div id="he-faq-rows">
		<?php foreach ( $items as $index => $item ) : ?>
			<div class="he-faq-row">
				<p>
					<label><?php esc_html_e( 'Question', 'hollywoods-elite' ); ?></label>
					<input type="text" name="he_faq[<?php echo (int) $index; ?>][q]" value="<?php echo esc_attr( $item['q'] ); ?>" class="widefat">
				</p>
				<p>
					<label><?php esc_html_e( 'Answer', 'hollywoods-elite' ); ?></label>
					<textarea name="he_faq[<?php echo (int) $index; ?>][a]" rows="3" class="widefat"><?php echo esc_textarea( $item['a'] ); ?></textarea>
				</p>
				<p><button type="button" class="button-link he-faq-remove"><?php esc_html_e( 'Remove question', 'hollywoods-elite' ); ?></button></p>
				<hr>
			</div>
		<?php endforeach; ?>
	</div>
	<p><button type="button" class="button" id="he-faq-add"><?php esc_html_e( 'Add question', 'hollywoods-elite' ); ?></button></p>
	<script type="text/html" id="he-faq-row-tmpl">
		<div class="he-faq-row">
			<p><label><?php esc_html_e( 'Question', 'hollywoods-elite' ); ?></label><input type="text" name="he_faq[__INDEX__][q]" class="widefat"></p>
			<p><label><?php esc_html_e( 'Answer', 'hollywoods-elite' ); ?></label><textarea name="he_faq[__INDEX__][a]" rows="3" class="widefat"></textarea></p>
			<p><button type="button" class="button-link he-faq-remove"><?php esc_html_e( 'Remove question', 'hollywoods-elite' ); ?></button></p>
			<hr>
		</div>
	</script>
	<?php
}

/**
 * SEO title/description fields (only rendered when no SEO plugin is active).
 *
 * @param WP_Post $post Current post.
 */
function hollywoods_seo_fields_box( $post ) {
	wp_nonce_field( 'he_save_seo', 'he_seo_nonce' );
	$title = (string) get_post_meta( $post->ID, '_he_seo_title', true );
	$desc  = (string) get_post_meta( $post->ID, '_he_seo_desc', true );
	?>
	<p>
		<label for="he_seo_title"><strong><?php esc_html_e( 'SEO title', 'hollywoods-elite' ); ?></strong></label><br>
		<input type="text" id="he_seo_title" name="he_seo_title" value="<?php echo esc_attr( $title ); ?>" class="widefat" maxlength="70">
		<span class="description"><?php esc_html_e( 'Leave empty to use the default title. Recommended length: up to 60 characters.', 'hollywoods-elite' ); ?></span>
	</p>
	<p>
		<label for="he_seo_desc"><strong><?php esc_html_e( 'Meta description', 'hollywoods-elite' ); ?></strong></label><br>
		<textarea id="he_seo_desc" name="he_seo_desc" rows="3" class="widefat" maxlength="180"><?php echo esc_textarea( $desc ); ?></textarea>
		<span class="description"><?php esc_html_e( 'Leave empty to use the excerpt. Recommended length: 120–160 characters.', 'hollywoods-elite' ); ?></span>
	</p>
	<?php
}

/* ==========================================================================
   Save handlers
   ========================================================================== */

/**
 * Saves escort profile meta.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function hollywoods_save_profile_meta( $post_id, $post ) {
	if ( ! isset( $_POST['he_profile_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['he_profile_nonce'] ) ), 'he_save_profile' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'elite_profile' !== $post->post_type ) {
		return;
	}

	$age = isset( $_POST['he_age'] ) ? absint( $_POST['he_age'] ) : 0;
	if ( $age < 18 || $age > 99 ) {
		$age = 0;
	}
	update_post_meta( $post_id, '_he_age', $age );

	$text_fields = array( 'he_height' => '_he_height', 'he_eyes' => '_he_eyes', 'he_hair' => '_he_hair', 'he_nationality' => '_he_nationality', 'he_languages' => '_he_languages' );
	foreach ( $text_fields as $field => $meta ) {
		$value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
		update_post_meta( $post_id, $meta, $value );
	}

	update_post_meta( $post_id, '_he_rate', isset( $_POST['he_rate'] ) ? absint( $_POST['he_rate'] ) : 0 );
	update_post_meta( $post_id, '_he_inquiry_url', isset( $_POST['he_inquiry_url'] ) ? esc_url_raw( wp_unslash( $_POST['he_inquiry_url'] ) ) : '' );
	update_post_meta( $post_id, '_he_featured', isset( $_POST['he_featured'] ) ? '1' : '0' );

	// Associated locations (validated against real elite_location posts).
	$location_ids = array();
	if ( isset( $_POST['he_locations'] ) && is_array( $_POST['he_locations'] ) ) {
		foreach ( $_POST['he_locations'] as $raw_id ) {
			$location_id = absint( $raw_id );
			if ( $location_id && 'elite_location' === get_post_type( $location_id ) ) {
				$location_ids[] = $location_id;
			}
		}
	}
	$location_ids = array_values( array_unique( $location_ids ) );
	update_post_meta( $post_id, '_he_location_ids', $location_ids );
	hollywoods_sync_profile_locations( $post_id, $location_ids );

	// Gallery: keep only existing image attachments.
	$gallery = array();
	if ( isset( $_POST['he_gallery'] ) && is_string( $_POST['he_gallery'] ) ) {
		foreach ( explode( ',', $_POST['he_gallery'] ) as $raw_id ) {
			$attachment_id = absint( $raw_id );
			if ( $attachment_id && 'attachment' === get_post_type( $attachment_id ) && wp_attachment_is_image( $attachment_id ) ) {
				$gallery[] = $attachment_id;
			}
		}
	}
	update_post_meta( $post_id, '_he_gallery', array_values( array_unique( $gallery ) ) );

	hollywoods_save_seo_meta( $post_id );
}
add_action( 'save_post_elite_profile', 'hollywoods_save_profile_meta', 10, 2 );

/**
 * Saves location meta.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function hollywoods_save_location_meta( $post_id, $post ) {
	if ( ! isset( $_POST['he_location_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['he_location_nonce'] ) ), 'he_save_location' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'elite_location' !== $post->post_type ) {
		return;
	}

	update_post_meta( $post_id, '_he_region', isset( $_POST['he_region'] ) ? sanitize_text_field( wp_unslash( $_POST['he_region'] ) ) : '' );
	hollywoods_save_seo_meta( $post_id );
}
add_action( 'save_post_elite_location', 'hollywoods_save_location_meta', 10, 2 );

/**
 * Saves FAQ rows for locations and pages.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function hollywoods_save_faq_meta( $post_id, $post ) {
	if ( ! in_array( $post->post_type, array( 'elite_location', 'page' ), true ) ) {
		return;
	}
	if ( ! isset( $_POST['he_faq_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['he_faq_nonce'] ) ), 'he_save_faq' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$items = array();
	if ( isset( $_POST['he_faq'] ) && is_array( $_POST['he_faq'] ) ) {
		foreach ( array_slice( $_POST['he_faq'], 0, 50 ) as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$q = isset( $row['q'] ) ? sanitize_text_field( wp_unslash( $row['q'] ) ) : '';
			$a = isset( $row['a'] ) ? sanitize_textarea_field( wp_unslash( $row['a'] ) ) : '';
			if ( '' !== $q && '' !== $a ) {
				$items[] = array(
					'q' => $q,
					'a' => $a,
				);
			}
		}
	}
	update_post_meta( $post_id, '_he_faq_items', $items );
}
add_action( 'save_post', 'hollywoods_save_faq_meta', 10, 2 );

/**
 * Saves SEO fields for any supported post type (nonce checked per box type).
 *
 * @param int $post_id Post ID.
 */
function hollywoods_save_seo_meta( $post_id ) {
	if ( ! isset( $_POST['he_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['he_seo_nonce'] ) ), 'he_save_seo' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_he_seo_title', isset( $_POST['he_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['he_seo_title'] ) ) : '' );
	update_post_meta( $post_id, '_he_seo_desc', isset( $_POST['he_seo_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['he_seo_desc'] ) ) : '' );
}

/**
 * Saves SEO fields for standard posts and pages (hooked separately because the
 * profile/location handlers run only for their own types).
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function hollywoods_save_standard_seo_meta( $post_id, $post ) {
	if ( ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	hollywoods_save_seo_meta( $post_id );
}
add_action( 'save_post_page', 'hollywoods_save_standard_seo_meta', 10, 2 );
add_action( 'save_post_post', 'hollywoods_save_standard_seo_meta', 10, 2 );

/**
 * Removes a deleted profile from every location index, and a deleted location
 * from every profile's assignment list.
 *
 * @param int $post_id Post ID being deleted.
 */
function hollywoods_clean_relationships_on_delete( $post_id ) {
	$type = get_post_type( $post_id );
	if ( 'elite_profile' === $type ) {
		$location_ids = hollywoods_profile_location_ids( $post_id );
		foreach ( $location_ids as $location_id ) {
			$indexed = hollywoods_location_profile_ids( $location_id );
			$indexed = array_values( array_diff( $indexed, array( (int) $post_id ) ) );
			update_post_meta( $location_id, '_he_profile_ids', $indexed );
		}
	} elseif ( 'elite_location' === $type ) {
		$profile_ids = get_posts(
			array(
				'post_type'      => 'elite_profile',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_he_location_ids',
				'meta_value'     => (int) $post_id,
				'compare'        => 'LIKE',
			)
		);
		foreach ( $profile_ids as $profile_id ) {
			$assigned = hollywoods_profile_location_ids( $profile_id );
			$assigned = array_values( array_diff( $assigned, array( (int) $post_id ) ) );
			update_post_meta( $profile_id, '_he_location_ids', $assigned );
		}
	}
}
add_action( 'delete_post', 'hollywoods_clean_relationships_on_delete' );

/**
 * Admin-only script for the gallery picker and FAQ repeater.
 *
 * @param string $hook Current admin page.
 */
function hollywoods_admin_meta_scripts( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, array( 'elite_profile', 'elite_location', 'page', 'post' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'hollywoods-admin-meta',
		HOLLYWOODS_URL . 'assets/js/admin-meta.js',
		array( 'jquery' ),
		HOLLYWOODS_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'hollywoods_admin_meta_scripts' );
