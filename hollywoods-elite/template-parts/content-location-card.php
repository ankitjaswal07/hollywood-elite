<?php
/**
 * Location card.
 *
 * @package HollywoodsElite
 *
 * @param array $args Optional. post_id => int.
 */

$he_post_id  = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$he_count    = hollywoods_location_profile_count( $he_post_id );
$he_region   = (string) get_post_meta( $he_post_id, '_he_region', true );
$he_has_thumb = has_post_thumbnail( $he_post_id );
?>
<article <?php post_class( 'he-card he-card--location', $he_post_id ); ?>>
	<a class="he-card-media" href="<?php echo esc_url( get_permalink( $he_post_id ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $he_has_thumb ) : ?>
			<?php
			hollywoods_img(
				$he_post_id,
				'he-location',
				array(
					'alt'   => '',
					'sizes' => hollywoods_default_sizes( 'he-location' ),
				)
			);
			?>
		<?php else : ?>
			<span class="he-card-placeholder" aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title( $he_post_id ), 0, 1 ) ); ?></span>
		<?php endif; ?>
		<span class="he-card-scrim" aria-hidden="true"></span>
		<span class="he-card-overlay-text">
			<?php if ( $he_region ) : ?>
				<span class="he-card-loc-region"><?php echo esc_html( $he_region ); ?></span>
			<?php endif; ?>
			<span class="he-card-loc-count">
				<?php
				printf(
					/* translators: %d: number of escorts in this location */
					esc_html( _n( '%d escort', '%d escorts', $he_count, 'hollywoods-elite' ) ),
					$he_count
				);
				?>
			</span>
		</span>
	</a>

	<div class="he-card-body">
		<h3 class="he-card-title">
			<a href="<?php echo esc_url( get_permalink( $he_post_id ) ); ?>"><?php echo esc_html( get_the_title( $he_post_id ) ); ?></a>
		</h3>
		<?php if ( has_excerpt( $he_post_id ) ) : ?>
			<p class="he-card-excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $he_post_id ) ), 20, '…' ) ); ?></p>
		<?php endif; ?>
		<span class="he-card-link" aria-hidden="true"><?php esc_html_e( 'Explore neighborhood', 'hollywoods-elite' ); ?></span>
	</div>
</article>
