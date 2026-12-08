<?php
/**
 * Single escort profile: breadcrumb, gallery lightbox, structured details,
 * biography, location links, enquiry CTA and related profiles.
 *
 * All personal details come from post meta — nothing is hardcoded here.
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );

	$he_post_id    = get_the_ID();
	$he_data       = hollywoods_profile_data( $he_post_id );
	$he_locations  = hollywoods_profile_locations( $he_post_id );
	$he_categories = get_the_terms( $he_post_id, 'profile_category' );
	$he_gallery    = hollywoods_gallery_ids( $he_post_id );
	$he_inquiry    = $he_data['inquiry_url'] ? $he_data['inquiry_url'] : hollywoods_contact_url();
	$he_related    = hollywoods_related_profiles( $he_post_id, 3 );

	// Detail rows only render when the value exists.
	$he_details = array();
	if ( $he_data['age'] ) {
		$he_details[ __( 'Age', 'hollywoods-elite' ) ] = $he_data['age'];
	}
	if ( $he_data['height'] ) {
		$he_details[ __( 'Height', 'hollywoods-elite' ) ] = $he_data['height'];
	}
	if ( $he_data['eyes'] ) {
		$he_details[ __( 'Eyes', 'hollywoods-elite' ) ] = $he_data['eyes'];
	}
	if ( $he_data['hair'] ) {
		$he_details[ __( 'Hair', 'hollywoods-elite' ) ] = $he_data['hair'];
	}
	if ( $he_data['nationality'] ) {
		$he_details[ __( 'Nationality', 'hollywoods-elite' ) ] = $he_data['nationality'];
	}
	if ( $he_data['languages'] ) {
		$he_details[ __( 'Languages', 'hollywoods-elite' ) ] = $he_data['languages'];
	}
	if ( $he_data['rate'] ) {
		$he_details[ __( 'From', 'hollywoods-elite' ) ] = '$' . number_format_i18n( $he_data['rate'] ) . ' / hour';
	}
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'he-profile' ); ?>>
		<div class="he-container">
			<div class="he-profile-grid">

				<div class="he-profile-media">
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="he-profile-portrait">
							<?php hollywoods_img( $he_post_id, 'he-portrait', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 92vw, 480px' ) ); ?>
						</figure>
					<?php endif; ?>

					<?php if ( count( $he_gallery ) > 1 ) : ?>
						<div class="he-profile-gallery" role="group" aria-label="<?php esc_attr_e( 'Photo gallery', 'hollywoods-elite' ); ?>">
							<?php foreach ( $he_gallery as $he_index => $he_attachment_id ) : ?>
								<?php
								$he_full = wp_get_attachment_image_url( $he_attachment_id, 'full' );
								$he_alt  = get_post_meta( $he_attachment_id, '_wp_attachment_image_alt', true );
								$he_alt  = $he_alt ? $he_alt : sprintf(
									/* translators: 1: profile name, 2: photo number */
									__( '%1$s — photo %2$d', 'hollywoods-elite' ),
									get_the_title(),
									$he_index + 1
								);
								?>
								<a class="he-gallery-thumb" href="<?php echo esc_url( $he_full ); ?>"
									data-he-lightbox
									data-caption="<?php echo esc_attr( $he_alt ); ?>">
									<?php echo wp_get_attachment_image( $he_attachment_id, 'thumbnail', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $he_alt ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span class="screen-reader-text"><?php echo esc_html( $he_alt ); ?></span>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="he-profile-main">
					<header class="he-profile-header">
						<p class="he-kicker">
							<?php if ( ! empty( $he_categories ) && ! is_wp_error( $he_categories ) ) : ?>
								<?php echo esc_html( $he_categories[0]->name ); ?>
							<?php else : ?>
								<?php esc_html_e( 'Verified profile', 'hollywoods-elite' ); ?>
							<?php endif; ?>
						</p>
						<?php the_title( '<h1 class="he-profile-title">', '</h1>' ); ?>

						<ul class="he-profile-quickfacts">
							<?php if ( $he_data['age'] ) : ?>
								<li><span class="he-quickfact-label"><?php esc_html_e( 'Age', 'hollywoods-elite' ); ?></span> <span class="he-quickfact-value"><?php echo esc_html( $he_data['age'] ); ?></span></li>
							<?php endif; ?>
							<?php if ( $he_data['rate'] ) : ?>
								<li><span class="he-quickfact-label"><?php esc_html_e( 'From', 'hollywoods-elite' ); ?></span> <span class="he-quickfact-value">$<?php echo esc_html( number_format_i18n( $he_data['rate'] ) ); ?></span></li>
							<?php endif; ?>
							<?php if ( ! empty( $he_locations ) ) : ?>
								<li><span class="he-quickfact-label"><?php esc_html_e( 'Based in', 'hollywoods-elite' ); ?></span>
									<?php
									$he_location_links = array();
									foreach ( $he_locations as $he_location ) {
										$he_location_links[] = '<a href="' . esc_url( get_permalink( $he_location ) ) . '">' . esc_html( $he_location->post_title ) . '</a>';
									}
									echo '<span class="he-quickfact-value">' . wp_kses_post( implode( ' · ', $he_location_links ) ) . '</span>';
									?>
								</li>
							<?php endif; ?>
						</ul>
					</header>

					<?php if ( has_excerpt() ) : ?>
						<p class="he-profile-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>

					<div class="he-profile-actions">
						<a class="he-btn he-btn--gold he-btn--lg" href="<?php echo esc_url( $he_inquiry ); ?>">
							<?php esc_html_e( 'Enquire about this profile', 'hollywoods-elite' ); ?>
						</a>
						<a class="he-btn he-btn--ghost he-btn--lg" href="<?php echo esc_url( hollywoods_contact_url() ); ?>">
							<?php esc_html_e( 'Speak to the concierge', 'hollywoods-elite' ); ?>
						</a>
					</div>

					<?php if ( ! empty( $he_details ) ) : ?>
						<dl class="he-details">
							<?php foreach ( $he_details as $he_label => $he_value ) : ?>
								<div class="he-details-row">
									<dt><?php echo esc_html( $he_label ); ?></dt>
									<dd><?php echo esc_html( $he_value ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>

					<?php if ( get_the_content() ) : ?>
						<section class="he-profile-bio" aria-labelledby="he-bio-title">
							<h2 id="he-bio-title" class="he-profile-subtitle"><?php esc_html_e( 'About', 'hollywoods-elite' ); ?></h2>
							<div class="he-prose">
								<?php the_content(); ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( ! empty( $he_locations ) ) : ?>
						<section class="he-profile-locations" aria-labelledby="he-profile-locations-title">
							<h2 id="he-profile-locations-title" class="he-profile-subtitle"><?php esc_html_e( 'Where she travels', 'hollywoods-elite' ); ?></h2>
							<ul class="he-chip-row-inline">
								<?php foreach ( $he_locations as $he_location ) : ?>
									<li><a class="he-chip" href="<?php echo esc_url( get_permalink( $he_location ) ); ?>"><?php echo esc_html( $he_location->post_title ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>
				</div>
			</div>

			<nav class="he-post-nav" aria-label="<?php esc_attr_e( 'Profile navigation', 'hollywoods-elite' ); ?>">
				<div class="he-post-nav-inner">
					<div class="he-post-nav-prev"><?php previous_post_link( '%link', '&laquo; %title' ); ?></div>
					<div class="he-post-nav-next"><?php next_post_link( '%link', '%title &raquo;' ); ?></div>
				</div>
			</nav>

			<?php if ( ! empty( $he_related ) ) : ?>
				<section class="he-section" aria-labelledby="he-related-profiles-title">
					<header class="he-section-head he-section-head--left">
						<p class="he-kicker"><?php esc_html_e( 'You may also like', 'hollywoods-elite' ); ?></p>
						<h2 id="he-related-profiles-title" class="he-section-title"><?php echo wp_kses_post( __( 'Related <em>Escorts</em>', 'hollywoods-elite' ) ); ?></h2>
					</header>
					<div class="he-grid he-grid--profiles">
						<?php foreach ( $he_related as $he_related_profile ) : ?>
							<?php
							$he_saved_post  = $GLOBALS['post'];
							$GLOBALS['post'] = $he_related_profile;
							setup_postdata( $he_related_profile );
							get_template_part( 'template-parts/content-profile-card' );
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
	// Accessible lightbox dialog (progressive enhancement over plain links).
	?>
	<div class="he-lightbox" id="he-lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Photo viewer', 'hollywoods-elite' ); ?>" hidden>
		<button type="button" class="he-lightbox-close" aria-label="<?php esc_attr_e( 'Close photo viewer', 'hollywoods-elite' ); ?>">&times;</button>
		<figure class="he-lightbox-figure">
			<img class="he-lightbox-img" src="" alt="">
			<figcaption class="he-lightbox-caption"></figcaption>
		</figure>
	</div>
	<?php
endwhile;

get_footer();
