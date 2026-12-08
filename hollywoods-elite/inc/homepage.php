<?php
/**
 * Homepage sections. Rendered by front-page.php and by the assignable
 * Homepage page template so both stay in sync.
 *
 * Sections:
 * 1. Cinematic hero (LCP image loaded eagerly, never lazy).
 * 2. Neighborhood quick links.
 * 3. Featured profiles spotlight.
 * 4. Directory preview with filters.
 * 5. How it works (4 steps).
 * 6. Location discovery grid.
 * 7. Trust / agency introduction.
 * 8. Testimonials (only when real, published testimonials exist).
 * 9. FAQ accordion (from the FAQ page).
 * 10. Contact CTA with form.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the whole homepage.
 */
function hollywoods_render_homepage() {
	hollywoods_home_hero();
	hollywoods_home_location_strip();
	hollywoods_home_featured();
	hollywoods_home_directory_preview();
	hollywoods_home_how_it_works();
	hollywoods_home_locations();
	hollywoods_home_trust();
	hollywoods_home_testimonials();
	hollywoods_home_faq();
	hollywoods_home_contact();
}

/**
 * 1. Hero.
 */
function hollywoods_home_hero() {
	$heading = (string) hollywoods_mod( 'hollywoods_hero_heading' );
	$cta_url = (string) hollywoods_mod( 'hollywoods_hero_cta_url' );
	$cta_url = $cta_url ? $cta_url : hollywoods_contact_url();
	$custom_image_id = absint( hollywoods_mod( 'hollywoods_hero_image' ) );

	echo '<section class="he-hero" aria-labelledby="he-hero-title">';
	echo '<div class="he-hero-media">';

	if ( $custom_image_id && has_post_thumbnail( $custom_image_id ) ) {
		echo get_the_post_thumbnail(
			$custom_image_id,
			'he-hero',
			array(
				'class'            => 'he-hero-img',
				'alt'              => '',
				'loading'          => 'eager',
				'fetchpriority'    => 'high',
				'decoding'         => 'async',
				'sizes'            => '100vw',
			)
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		printf(
			'<img class="he-hero-img" src="%1$s" alt="" width="1408" height="768" loading="eager" fetchpriority="high" decoding="async" sizes="100vw">',
			esc_url( HOLLYWOODS_URL . 'assets/images/hero-la-night.jpg' )
		);
	}

	echo '</div>';
	echo '<div class="he-hero-scrim" aria-hidden="true"></div>';
	echo '<div class="he-container he-hero-content">';

	if ( hollywoods_mod( 'hollywoods_hero_eyebrow' ) ) {
		echo '<p class="he-kicker he-kicker--light">' . esc_html( hollywoods_mod( 'hollywoods_hero_eyebrow' ) ) . '</p>';
	}
	printf( '<h1 id="he-hero-title" class="he-hero-title">%s</h1>', wp_kses_post( $heading ) );
	if ( hollywoods_mod( 'hollywoods_hero_text' ) ) {
		echo '<p class="he-hero-text">' . esc_html( hollywoods_mod( 'hollywoods_hero_text' ) ) . '</p>';
	}

	echo '<div class="he-hero-actions">';
	printf(
		'<a class="he-btn he-btn--gold he-btn--lg" href="%s">%s</a>',
		esc_url( $cta_url ),
		esc_html( hollywoods_mod( 'hollywoods_hero_cta' ) )
	);
	printf(
		'<a class="he-btn he-btn--ghost he-btn--lg" href="#he-how">%s</a>',
		esc_html__( 'How it works', 'hollywoods-elite' )
	);
	echo '</div>';

	echo '<ul class="he-stats">';
	for ( $i = 1; $i <= 3; $i++ ) {
		$value = (string) hollywoods_mod( "hollywoods_stat{$i}_value" );
		$label = (string) hollywoods_mod( "hollywoods_stat{$i}_label" );
		if ( '' === $value && '' === $label ) {
			continue;
		}
		printf(
			'<li class="he-stat"><span class="he-stat-value">%s</span><span class="he-stat-label">%s</span></li>',
			esc_html( $value ),
			esc_html( $label )
		);
	}
	echo '</ul>';

	echo '</div></section>';
}

/**
 * 2. Neighborhood quick links.
 */
function hollywoods_home_location_strip() {
	$locations = get_posts(
		array(
			'post_type'      => 'elite_location',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	if ( empty( $locations ) ) {
		return;
	}
	echo '<nav class="he-locstrip" aria-label="' . esc_attr__( 'Neighborhoods', 'hollywoods-elite' ) . '">';
	echo '<div class="he-container"><ul class="he-locstrip-list">';
	foreach ( $locations as $location ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( get_permalink( $location ) ),
			esc_html( $location->post_title )
		);
	}
	echo '</ul></div></nav>';
}

/**
 * 3. Featured profiles.
 */
function hollywoods_home_featured() {
	$profiles = hollywoods_featured_profiles( 6 );
	if ( empty( $profiles ) ) {
		return;
	}
	echo '<section class="he-section" id="he-featured" aria-labelledby="he-featured-title">';
	echo '<div class="he-container">';
	hollywoods_section_head(
		__( 'Handpicked', 'hollywoods-elite' ),
		hollywoods_mod( 'hollywoods_featured_heading' ),
		__( 'A rotating selection our concierge team rates highly this season — elegance, conversation and reliability, guaranteed.', 'hollywoods-elite' ),
		'center',
		'he-featured-title'
	);
	echo '<div class="he-grid he-grid--profiles">';
	foreach ( $profiles as $profile ) {
		get_template_part( 'template-parts/content-profile-card', null, array( 'post_id' => $profile->ID ) );
	}
	echo '</div>';
	printf(
		'<p class="he-section-more"><a class="he-btn he-btn--outline" href="%s">%s</a></p>',
		esc_url( get_post_type_archive_link( 'elite_profile' ) ),
		esc_html__( 'View all escorts', 'hollywoods-elite' )
	);
	echo '</div></section>';
}

/**
 * 4. Directory preview with the filter form.
 */
function hollywoods_home_directory_preview() {
	$profiles = hollywoods_profile_query(
		array(
			'per_page' => 8,
			'orderby'  => 'featured',
		)
	);
	$archive_url = get_post_type_archive_link( 'elite_profile' );
	$categories  = get_terms(
		array(
			'taxonomy'   => 'profile_category',
			'hide_empty' => false,
		)
	);

	echo '<section class="he-section he-section--alt" id="he-directory" aria-labelledby="he-directory-title">';
	echo '<div class="he-container">';
	hollywoods_section_head(
		__( 'Find your match', 'hollywoods-elite' ),
		(string) hollywoods_mod( 'hollywoods_directory_heading' ),
		(string) hollywoods_mod( 'hollywoods_directory_intro' ),
		'center',
		'he-directory-title'
	);

	echo '<form class="he-filters" role="search" method="get" action="' . esc_url( $archive_url ) . '">';
	echo '<div class="he-filters-row">';
	echo '<div class="he-field"><label class="he-field-label" for="he-home-s">' . esc_html__( 'Search', 'hollywoods-elite' ) . '</label>';
	echo '<input class="he-input" type="search" id="he-home-s" name="s" placeholder="' . esc_attr__( 'Name or keyword…', 'hollywoods-elite' ) . '"></div>';

	echo '<div class="he-field"><label class="he-field-label" for="he-home-location">' . esc_html__( 'Neighborhood', 'hollywoods-elite' ) . '</label>';
	echo '<select class="he-input he-select" id="he-home-location" name="location"><option value="">' . esc_html__( 'All neighborhoods', 'hollywoods-elite' ) . '</option>';
	foreach ( hollywoods_location_options() as $option ) {
		printf(
			'<option value="%s">%s</option>',
			esc_attr( sanitize_title( $option['title'] ) ),
			esc_html( $option['title'] )
		);
	}
	echo '</select></div>';

	if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) {
		echo '<div class="he-field"><label class="he-field-label" for="he-home-category">' . esc_html__( 'Collection', 'hollywoods-elite' ) . '</label>';
		echo '<select class="he-input he-select" id="he-home-category" name="category"><option value="">' . esc_html__( 'All collections', 'hollywoods-elite' ) . '</option>';
		foreach ( $categories as $category ) {
			printf(
				'<option value="%s">%s</option>',
				esc_attr( $category->slug ),
				esc_html( $category->name )
			);
		}
		echo '</select></div>';
	}

	echo '<div class="he-field he-field--submit"><button class="he-btn he-btn--gold" type="submit">' . esc_html__( 'Search', 'hollywoods-elite' ) . '</button></div>';
	echo '</div></form>';

	if ( $profiles->have_posts() ) {
		echo '<div class="he-grid he-grid--profiles">';
		while ( $profiles->have_posts() ) {
			$profiles->the_post();
			get_template_part( 'template-parts/content-profile-card' );
		}
		echo '</div>';
		wp_reset_postdata();
	}

	printf(
		'<p class="he-section-more"><a class="he-btn he-btn--outline" href="%s">%s</a></p>',
		esc_url( $archive_url ),
		esc_html__( 'Browse the full directory', 'hollywoods-elite' )
	);
	echo '</div></section>';
}

/**
 * 5. How it works.
 */
function hollywoods_home_how_it_works() {
	$steps = array(
		array(
			'title' => __( 'Send an enquiry', 'hollywoods-elite' ),
			'text'  => __( 'Tell us the date, neighborhood and the kind of evening you have in mind. A short message is enough.', 'hollywoods-elite' ),
		),
		array(
			'title' => __( 'Get a personal match', 'hollywoods-elite' ),
			'text'  => __( 'Our concierge replies within thirty minutes during service hours with availability and details.', 'hollywoods-elite' ),
		),
		array(
			'title' => __( 'Confirm the details', 'hollywoods-elite' ),
			'text'  => __( 'Agree on time, place and duration directly. Everything is confirmed in writing before you meet.', 'hollywoods-elite' ),
		),
		array(
			'title' => __( 'Enjoy the evening', 'hollywoods-elite' ),
			'text'  => __( 'Meet in public first, relax, and enjoy a genuinely elegant companion for the night.', 'hollywoods-elite' ),
		),
	);

	echo '<section class="he-section" id="he-how" aria-labelledby="he-how-title">';
	echo '<div class="he-container">';
	hollywoods_section_head(
		__( 'Simple & discreet', 'hollywoods-elite' ),
		__( 'How the <em>Night Works</em>', 'hollywoods-elite' ),
		__( 'Four unhurried steps from first message to a confirmed evening — no accounts, no subscriptions, no pressure.', 'hollywoods-elite' ),
		'center',
		'he-how-title'
	);
	echo '<ol class="he-steps">';
	foreach ( $steps as $index => $step ) {
		printf(
			'<li class="he-step"><span class="he-step-number" aria-hidden="true">%02d</span><h3 class="he-step-title">%s</h3><p class="he-step-text">%s</p></li>',
			$index + 1,
			esc_html( $step['title'] ),
			esc_html( $step['text'] )
		);
	}
	echo '</ol>';
	echo '</div></section>';
}

/**
 * 6. Location discovery grid.
 */
function hollywoods_home_locations() {
	$locations = get_posts(
		array(
			'post_type'      => 'elite_location',
			'post_status'    => 'publish',
			'posts_per_page' => 6,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	if ( empty( $locations ) ) {
		return;
	}
	echo '<section class="he-section he-section--alt" id="he-locations" aria-labelledby="he-locations-title">';
	echo '<div class="he-container">';
	hollywoods_section_head(
		__( 'Around the city', 'hollywoods-elite' ),
		__( 'Where the Evening <em>Takes You</em>', 'hollywoods-elite' ),
		__( 'From canyon dinners to ocean-side lunches — explore companions by the neighborhood you are spending the night in.', 'hollywoods-elite' ),
		'center',
		'he-locations-title'
	);
	echo '<div class="he-grid he-grid--locations">';
	foreach ( $locations as $location ) {
		get_template_part( 'template-parts/content-location-card', null, array( 'post_id' => $location->ID ) );
	}
	echo '</div>';
	printf(
		'<p class="he-section-more"><a class="he-btn he-btn--outline" href="%s">%s</a></p>',
		esc_url( get_post_type_archive_link( 'elite_location' ) ),
		esc_html__( 'All neighborhoods', 'hollywoods-elite' )
	);
	echo '</div></section>';
}

/**
 * 7. Trust / agency introduction.
 */
function hollywoods_home_trust() {
	$points = array(
		array(
			'title' => __( 'Verified profiles', 'hollywoods-elite' ),
			'text'  => __( 'Every listing is confirmed with the companion directly — photos, details and availability are authentic.', 'hollywoods-elite' ),
		),
		array(
			'title' => __( 'Complete discretion', 'hollywoods-elite' ),
			'text'  => __( 'No public accounts, no data selling. Enquiries are handled by a small concierge team over encrypted channels.', 'hollywoods-elite' ),
		),
		array(
			'title' => __( 'Independent companions', 'hollywoods-elite' ),
			'text'  => __( 'Each escort runs her own schedule and sets her own terms. We simply introduce you, elegantly.', 'hollywoods-elite' ),
		),
		array(
			'title' => __( 'Fast, human replies', 'hollywoods-elite' ),
			'text'  => __( 'Real people answer, day and night — an average response time under thirty minutes.', 'hollywoods-elite' ),
		),
	);

	echo '<section class="he-section" id="he-trust" aria-labelledby="he-trust-title">';
	echo '<div class="he-container">';
	hollywoods_section_head(
		__( 'Why Hollywood\'s Elite', 'hollywoods-elite' ),
		__( 'Effortless, From <em>First Call</em>', 'hollywoods-elite' ),
		__( 'A referral service built on reputation: careful curation, honest communication and absolute privacy.', 'hollywoods-elite' ),
		'center',
		'he-trust-title'
	);
	echo '<div class="he-trust-grid">';
	foreach ( $points as $point ) {
		printf(
			'<div class="he-trust-item"><h3 class="he-trust-title">%s</h3><p class="he-trust-text">%s</p></div>',
			esc_html( $point['title'] ),
			esc_html( $point['text'] )
		);
	}
	echo '</div>';
	echo '<aside class="he-note"><p>' . esc_html__( 'All companions on this directory are independent adults, 18 or older, who appear voluntarily and manage their own engagements. A percentage of every arrangement supports verified-interview and safety programmes across Los Angeles.', 'hollywoods-elite' ) . '</p></aside>';
	echo '</div></section>';
}

/**
 * 8. Testimonials — rendered only when published testimonials exist.
 * Add only real, verified reviews; fabricated testimonials violate Google's
 * guidelines and the theme never invents any.
 */
function hollywoods_home_testimonials() {
	$testimonials = get_posts(
		array(
			'post_type'      => 'elite_testimonial',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	if ( empty( $testimonials ) ) {
		return;
	}

	echo '<section class="he-section he-section--alt" id="he-testimonials" aria-labelledby="he-testimonials-title">';
	echo '<div class="he-container">';
	hollywoods_section_head(
		__( 'In their own words', 'hollywoods-elite' ),
		__( 'What Clients <em>Say</em>', 'hollywoods-elite' ),
		__( 'Published with permission. We never fabricate or buy reviews.', 'hollywoods-elite' ),
		'center',
		'he-testimonials-title'
	);
	echo '<div class="he-quotes">';
	foreach ( $testimonials as $testimonial ) {
		echo '<figure class="he-quote">';
		echo '<blockquote><p>' . esc_html( wp_trim_words( wp_strip_all_tags( $testimonial->post_content ), 60, '…' ) ) . '</p></blockquote>';
		echo '<figcaption class="he-quote-cite">&mdash; ' . esc_html( $testimonial->post_title ) . '</figcaption>';
		echo '</figure>';
	}
	echo '</div>';
	echo '</div></section>';
}

/**
 * 9. FAQ accordion (first five items from the configured FAQ page).
 */
function hollywoods_home_faq() {
	$page_id = (int) hollywoods_mod( 'hollywoods_faq_page' );
	if ( ! $page_id ) {
		$page_id = hollywoods_page_id( 'page-templates/template-faq.php', 'faq' );
	}
	$items = $page_id ? hollywoods_faq_items( $page_id ) : array();
	if ( empty( $items ) ) {
		return;
	}

	echo '<section class="he-section" id="he-faq" aria-labelledby="he-faq-title">';
	echo '<div class="he-container he-container--narrow">';
	hollywoods_section_head(
		__( 'Before you ask', 'hollywoods-elite' ),
		__( 'Frequently Asked <em>Questions</em>', 'hollywoods-elite' ),
		'',
		'center',
		'he-faq-title'
	);
	echo '<div class="he-accordion">';
	foreach ( array_slice( $items, 0, 5 ) as $index => $item ) {
		printf(
			'<details class="he-accordion-item"%s><summary class="he-accordion-summary"><span>%s</span><span class="he-accordion-icon" aria-hidden="true"></span></summary><div class="he-accordion-panel"><p>%s</p></div></details>',
			0 === $index ? ' open' : '',
			esc_html( $item['q'] ),
			esc_html( $item['a'] )
		);
	}
	echo '</div>';
	if ( $page_id ) {
		printf(
			'<p class="he-section-more"><a class="he-btn he-btn--outline" href="%s">%s</a></p>',
			esc_url( get_permalink( $page_id ) ),
			esc_html__( 'All questions', 'hollywoods-elite' )
		);
	}
	echo '</div></section>';
}

/**
 * 10. Contact CTA with the compact enquiry form.
 */
function hollywoods_home_contact() {
	$contact = hollywoods_contact();
	echo '<section class="he-section he-contact" id="he-contact" aria-labelledby="he-contact-title">';
	echo '<div class="he-container he-contact-grid">';

	echo '<div class="he-contact-info">';
	hollywoods_section_head(
		__( 'Speak to the concierge', 'hollywoods-elite' ),
		__( 'Book Your <em>Evening</em>', 'hollywoods-elite' ),
		__( 'Send a short enquiry and we will reply with availability, rates and everything you need to know.', 'hollywoods-elite' ),
		'left',
		'he-contact-title'
	);
	echo '<ul class="he-contact-list">';
	if ( $contact['phone'] ) {
		printf(
			'<li><strong>%1$s</strong> <a href="%2$s">%3$s</a></li>',
			esc_html__( 'Phone:', 'hollywoods-elite' ),
			esc_url( 'tel:' . str_replace( array( ' ', '(', ')', '-' ), '', $contact['phone'] ) ),
			esc_html( $contact['phone_display'] )
		);
	}
	if ( $contact['email'] ) {
		printf(
			'<li><strong>%1$s</strong> <a href="%2$s">%3$s</a></li>',
			esc_html__( 'Email:', 'hollywoods-elite' ),
			esc_url( 'mailto:' . antispambot( $contact['email'] ) ),
			esc_html( antispambot( $contact['email'] ) )
		);
	}
	if ( $contact['hours'] ) {
		printf(
			'<li><strong>%1$s</strong> %2$s</li>',
			esc_html__( 'Hours:', 'hollywoods-elite' ),
			esc_html( $contact['hours'] )
		);
	}
	if ( $contact['response_note'] ) {
		printf(
			'<li><strong>%1$s</strong> %2$s</li>',
			esc_html__( 'Reply:', 'hollywoods-elite' ),
			esc_html( $contact['response_note'] )
		);
	}
	echo '</ul></div>';

	echo '<div class="he-contact-form-wrap">';
	hollywoods_render_contact_form( array( 'compact' => true ) );
	echo '</div>';

	echo '</div></section>';
}
