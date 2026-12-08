<?php
/**
 * Single location page: introduction, editor content, FAQ and the profile
 * grid filtered to this location (via the maintained reverse index).
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );

	$he_location_id  = get_the_ID();
	$he_profile_ids  = hollywoods_location_profile_ids( $he_location_id );
	$he_profile_count = hollywoods_location_profile_count( $he_location_id );
	$he_faq_items    = hollywoods_faq_items( $he_location_id );
	$he_region       = (string) get_post_meta( $he_location_id, '_he_region', true );
	$he_related_locs = get_posts(
		array(
			'post_type'      => 'elite_location',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'post__not_in'   => array( $he_location_id ),
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'he-location' ); ?>>
		<header class="he-location-hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="he-location-hero-media">
					<?php hollywoods_img( $he_location_id, 'he-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw', 'alt' => '' ) ); ?>
				</div>
				<div class="he-hero-scrim" aria-hidden="true"></div>
			<?php endif; ?>
			<div class="he-container he-location-hero-content">
				<p class="he-kicker he-kicker--light"><?php echo esc_html( $he_region ? $he_region : __( 'Los Angeles', 'hollywoods-elite' ) ); ?></p>
				<?php the_title( '<h1 class="he-location-title">', '</h1>' ); ?>
				<?php if ( has_excerpt() ) : ?>
					<p class="he-location-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<p class="he-location-count">
					<?php
					printf(
						/* translators: %d: number of escorts available in this location */
						esc_html( _n( '%d escort available here', '%d escorts available here', $he_profile_count, 'hollywoods-elite' ) ),
						$he_profile_count
					);
					?>
				</p>
			</div>
		</header>

		<div class="he-container he-location-body">
			<?php
			$he_content = get_the_content();
			if ( trim( $he_content ) !== '' ) :
				?>
				<div class="he-article-content he-container--narrow">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<section class="he-section" aria-labelledby="he-location-profiles-title">
				<header class="he-section-head he-section-head--left">
					<p class="he-kicker"><?php esc_html_e( 'Available here', 'hollywoods-elite' ); ?></p>
					<h2 id="he-location-profiles-title" class="he-section-title">
						<?php
						printf(
							/* translators: %s: location name */
							wp_kses_post( __( 'Escorts in <em>%s</em>', 'hollywoods-elite' ) ),
							esc_html( get_the_title() )
						);
						?>
					</h2>
				</header>

				<?php
				if ( $he_profile_count > 0 ) {
					$he_profiles = hollywoods_profile_query(
						array(
							'post__in' => $he_profile_ids,
							'orderby'  => 'featured',
							'per_page' => 12,
						)
					);
					if ( $he_profiles->have_posts() ) {
						echo '<div class="he-grid he-grid--profiles">';
						while ( $he_profiles->have_posts() ) {
							$he_profiles->the_post();
							get_template_part( 'template-parts/content-profile-card' );
						}
						echo '</div>';
						wp_reset_postdata();
					} else {
						echo '<div class="he-empty"><p>' . esc_html__( 'No published escorts match this location right now — check back soon or ask the concierge directly.', 'hollywoods-elite' ) . '</p></div>';
					}
				} else {
					echo '<div class="he-empty">';
					printf(
						'<p>%s</p><p><a class="he-btn he-btn--gold" href="%s">%s</a></p>',
						esc_html__( 'No escorts are currently listed for this neighborhood. Browse the full roster instead.', 'hollywoods-elite' ),
						esc_url( get_post_type_archive_link( 'elite_profile' ) ),
						esc_html__( 'Browse all escorts', 'hollywoods-elite' )
					);
					echo '</div>';
				}
				?>
			</section>

			<?php if ( ! empty( $he_faq_items ) ) : ?>
				<section class="he-section he-section--alt" aria-labelledby="he-location-faq-title">
					<header class="he-section-head he-section-head--left">
						<p class="he-kicker"><?php esc_html_e( 'Good to know', 'hollywoods-elite' ); ?></p>
						<h2 id="he-location-faq-title" class="he-section-title"><?php echo wp_kses_post( __( 'About this <em>Neighborhood</em>', 'hollywoods-elite' ) ); ?></h2>
					</header>
					<div class="he-accordion">
						<?php foreach ( $he_faq_items as $he_item ) : ?>
							<details class="he-accordion-item">
								<summary class="he-accordion-summary"><span><?php echo esc_html( $he_item['q'] ); ?></span><span class="he-accordion-icon" aria-hidden="true"></span></summary>
								<div class="he-accordion-panel"><p><?php echo esc_html( $he_item['a'] ); ?></p></div>
							</details>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>

			<nav class="he-inline-cta" aria-label="<?php esc_attr_e( 'Enquiry', 'hollywoods-elite' ); ?>">
				<p><?php esc_html_e( 'Planning an evening in this neighborhood?', 'hollywoods-elite' ); ?></p>
				<a class="he-btn he-btn--gold" href="<?php echo esc_url( hollywoods_contact_url() ); ?>"><?php esc_html_e( 'Ask the concierge', 'hollywoods-elite' ); ?></a>
			</nav>

			<?php if ( ! empty( $he_related_locs ) ) : ?>
				<section class="he-section" aria-labelledby="he-related-locations-title">
					<header class="he-section-head he-section-head--left">
						<h2 id="he-related-locations-title" class="he-section-title"><?php echo wp_kses_post( __( 'Other <em>Neighborhoods</em>', 'hollywoods-elite' ) ); ?></h2>
					</header>
					<div class="he-grid he-grid--locations">
						<?php foreach ( $he_related_locs as $he_related_location ) : ?>
							<?php
							$he_saved_post    = $GLOBALS['post'];
							$GLOBALS['post']   = $he_related_location;
							setup_postdata( $he_related_location );
							get_template_part( 'template-parts/content-location-card' );
							$GLOBALS['post'] = $he_saved_post;
							wp_reset_postdata();
							?>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
