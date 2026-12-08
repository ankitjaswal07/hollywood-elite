<?php
/**
 * Escort profile card (used in grids on the homepage, directory, location
 * pages and related sections).
 *
 * @package HollywoodsElite
 *
 * @param array $args Optional. post_id => int.
 */

$he_post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$he_data    = hollywoods_profile_data( $he_post_id );
$he_locs    = hollywoods_profile_locations( $he_post_id );
$he_terms   = get_the_terms( $he_post_id, 'profile_category' );
?>
<article <?php post_class( 'he-card he-card--profile', $he_post_id ); ?>>
	<a class="he-card-media" href="<?php echo esc_url( get_permalink( $he_post_id ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		hollywoods_img(
			$he_post_id,
			'he-card',
			array(
				'alt'    => '',
				'sizes'  => hollywoods_default_sizes( 'he-card' ),
			)
		);
		?>
		<?php if ( $he_data['featured'] ) : ?>
			<span class="he-card-badge"><?php esc_html_e( 'Featured', 'hollywoods-elite' ); ?></span>
		<?php endif; ?>
	</a>

	<div class="he-card-body">
		<h3 class="he-card-title">
			<a href="<?php echo esc_url( get_permalink( $he_post_id ) ); ?>">
				<?php echo esc_html( get_the_title( $he_post_id ) ); ?>
				<?php if ( $he_data['age'] ) : ?>
					<span class="he-card-age"><?php echo esc_html( $he_data['age'] ); ?></span>
				<?php endif; ?>
			</a>
		</h3>

		<p class="he-card-meta">
			<?php if ( ! empty( $he_locs ) ) : ?>
				<span class="he-card-loc"><?php echo esc_html( $he_locs[0]->post_title ); ?></span>
			<?php endif; ?>
			<?php if ( $he_data['rate'] ) : ?>
				<span class="he-card-rate">From $<?php echo esc_html( number_format_i18n( $he_data['rate'] ) ); ?></span>
			<?php endif; ?>
		</p>

		<?php if ( ! empty( $he_terms ) && ! is_wp_error( $he_terms ) ) : ?>
			<p class="he-card-tags">
				<?php foreach ( array_slice( $he_terms, 0, 2 ) as $he_term ) : ?>
					<span class="he-tag"><?php echo esc_html( $he_term->name ); ?></span>
				<?php endforeach; ?>
			</p>
		<?php endif; ?>

		<span class="he-card-link" aria-hidden="true"><?php esc_html_e( 'View profile', 'hollywoods-elite' ); ?></span>
	</div>
</article>
