<?php
/**
 * Directory: filter form + profile grid + empty state + pagination.
 * Used by archive-elite_profile.php and the Profiles Directory page template.
 * All parameters are validated by hollywoods_directory_request().
 *
 * @package HollywoodsElite
 */

$he_request  = hollywoods_directory_request();
$he_paged    = max( 1, (int) get_query_var( 'paged' ) );
$he_archive  = get_post_type_archive_link( 'elite_profile' );
$he_categories = get_terms(
	array(
		'taxonomy'   => 'profile_category',
		'hide_empty' => false,
	)
);
$he_locations = hollywoods_location_options();

$he_query = hollywoods_profile_query(
	array(
		's'        => $he_request['s'],
		'location' => $he_request['location'],
		'category' => $he_request['category'],
		'orderby'  => $he_request['orderby'],
		'paged'    => $he_paged,
		'per_page' => 12,
	)
);
?>
<form class="he-filters" role="search" method="get" action="<?php echo esc_url( $he_archive ); ?>">
	<div class="he-filters-row">
		<div class="he-field">
			<label class="he-field-label" for="he-filter-s"><?php esc_html_e( 'Search', 'hollywoods-elite' ); ?></label>
			<input class="he-input" type="search" id="he-filter-s" name="s" value="<?php echo esc_attr( $he_request['s'] ); ?>" placeholder="<?php esc_attr_e( 'Name or keyword…', 'hollywoods-elite' ); ?>">
		</div>

		<div class="he-field">
			<label class="he-field-label" for="he-filter-location"><?php esc_html_e( 'Neighborhood', 'hollywoods-elite' ); ?></label>
			<select class="he-input he-select" id="he-filter-location" name="location">
				<option value=""><?php esc_html_e( 'All neighborhoods', 'hollywoods-elite' ); ?></option>
				<?php foreach ( $he_locations as $he_option ) : ?>
					<option value="<?php echo esc_attr( sanitize_title( $he_option['title'] ) ); ?>" <?php selected( $he_request['location_slug'], sanitize_title( $he_option['title'] ) ); ?>>
						<?php echo esc_html( $he_option['title'] ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<?php if ( ! is_wp_error( $he_categories ) && ! empty( $he_categories ) ) : ?>
			<div class="he-field">
				<label class="he-field-label" for="he-filter-category"><?php esc_html_e( 'Collection', 'hollywoods-elite' ); ?></label>
				<select class="he-input he-select" id="he-filter-category" name="category">
					<option value=""><?php esc_html_e( 'All collections', 'hollywoods-elite' ); ?></option>
					<?php foreach ( $he_categories as $he_category ) : ?>
						<option value="<?php echo esc_attr( $he_category->slug ); ?>" <?php selected( $he_request['category'], $he_category->slug ); ?>>
							<?php echo esc_html( $he_category->name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		<?php endif; ?>

		<div class="he-field">
			<label class="he-field-label" for="he-filter-orderby"><?php esc_html_e( 'Sort by', 'hollywoods-elite' ); ?></label>
			<select class="he-input he-select" id="he-filter-orderby" name="orderby">
				<option value="featured" <?php selected( $he_request['orderby'], 'featured' ); ?>><?php esc_html_e( 'Featured first', 'hollywoods-elite' ); ?></option>
				<option value="newest" <?php selected( $he_request['orderby'], 'newest' ); ?>><?php esc_html_e( 'Newest', 'hollywoods-elite' ); ?></option>
				<option value="name" <?php selected( $he_request['orderby'], 'name' ); ?>><?php esc_html_e( 'Name A–Z', 'hollywoods-elite' ); ?></option>
				<option value="rate" <?php selected( $he_request['orderby'], 'rate' ); ?>><?php esc_html_e( 'Rate: low to high', 'hollywoods-elite' ); ?></option>
			</select>
		</div>

		<div class="he-field he-field--submit">
			<button class="he-btn he-btn--gold" type="submit"><?php esc_html_e( 'Apply filters', 'hollywoods-elite' ); ?></button>
		</div>
	</div>

	<?php if ( $he_request['is_filtered'] ) : ?>
		<p class="he-filters-clear">
			<a href="<?php echo esc_url( $he_archive ); ?>"><?php esc_html_e( 'Clear all filters', 'hollywoods-elite' ); ?></a>
		</p>
	<?php endif; ?>
</form>

<p class="he-results-count" role="status">
	<?php
	printf(
		/* translators: %d: number of profiles found */
		esc_html( _n( '%d profile found.', '%d profiles found.', (int) $he_query->found_posts, 'hollywoods-elite' ) ),
		(int) $he_query->found_posts
	);
	?>
</p>

<?php if ( $he_query->have_posts() ) : ?>
	<div class="he-grid he-grid--profiles">
		<?php
		while ( $he_query->have_posts() ) :
			$he_query->the_post();
			get_template_part( 'template-parts/content-profile-card' );
		endwhile;
		?>
	</div>
	<?php
	get_template_part(
		'template-parts/pagination',
		null,
		array(
			'total'   => (int) $he_query->max_num_pages,
			'current' => $he_paged,
		)
	);
	wp_reset_postdata();
	?>
<?php else : ?>
	<div class="he-empty">
		<p class="he-empty-title"><?php esc_html_e( 'No profiles match those filters.', 'hollywoods-elite' ); ?></p>
		<p><?php esc_html_e( 'Try a different neighborhood or collection, clear the search field, or browse the complete roster.', 'hollywoods-elite' ); ?></p>
		<p>
			<a class="he-btn he-btn--gold" href="<?php echo esc_url( $he_archive ); ?>"><?php esc_html_e( 'Clear filters & browse all', 'hollywoods-elite' ); ?></a>
		</p>
	</div>
<?php endif; ?>
