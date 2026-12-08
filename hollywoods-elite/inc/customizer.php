<?php
/**
 * Customizer: branding, contact details, homepage hero, directory copy,
 * footer text and page assignments.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every theme mod. The demo importer writes these to the
 * database so a fresh install shows the complete design immediately; the
 * Customizer then edits them.
 *
 * @return array
 */
function hollywoods_default_mods() {
	return array(
		// Contact.
		'hollywoods_phone'          => '+13105550186',
		'hollywoods_phone_display'  => '(310) 555-0186',
		'hollywoods_email'          => 'concierge@hollywoodseliteescorts.com',
		'hollywoods_notify_email'   => '',
		'hollywoods_hours'          => __( 'Daily, 10:00 – 02:00 (Pacific)', 'hollywoods-elite' ),
		'hollywoods_response_note'  => __( 'Replies within 30 minutes during service hours.', 'hollywoods-elite' ),

		// Social (empty = hidden).
		'hollywoods_social_instagram' => '',
		'hollywoods_social_x'         => '',
		'hollywoods_social_facebook'  => '',
		'hollywoods_social_telegram'  => '',

		// Hero.
		'hollywoods_hero_eyebrow'  => __( 'Los Angeles · Private Companions', 'hollywoods-elite' ),
		'hollywoods_hero_heading'  => "Hollywood's <em>Elite Escorts</em>",
		'hollywoods_hero_text'     => __( 'A curated directory of verified independent companions for dinners, galas, travel and evenings across Los Angeles — discreet, elegant and effortless to arrange.', 'hollywoods-elite' ),
		'hollywoods_hero_cta'      => __( 'Explore the Roster', 'hollywoods-elite' ),
		'hollywoods_hero_cta_url'  => '',
		'hollywoods_hero_image'    => '',
		'hollywoods_stat1_value'   => '8',
		'hollywoods_stat1_label'   => __( 'Escorts listed', 'hollywoods-elite' ),
		'hollywoods_stat2_value'   => '10',
		'hollywoods_stat2_label'   => __( 'LA neighborhoods', 'hollywoods-elite' ),
		'hollywoods_stat3_value'   => '< 30 min',
		'hollywoods_stat3_label'   => __( 'Average reply', 'hollywoods-elite' ),

		// Directory archive copy.
		'hollywoods_directory_heading' => __( 'Browse the <em>Directory</em>', 'hollywoods-elite' ),
		'hollywoods_directory_intro'   => __( 'Filter by neighborhood and collection, or search by name. Every profile is managed by its companion and updated regularly.', 'hollywoods-elite' ),

		// Homepage extras.
		'hollywoods_featured_heading' => __( 'This Season\'s <em>Standouts</em>', 'hollywoods-elite' ),
		'hollywoods_faq_page'         => 0,

		// Footer.
		'hollywoods_footer_blurb'   => __( 'A curated Los Angeles companion directory. Independent companions, verified profiles, complete discretion. Adults only — 18+.', 'hollywoods-elite' ),
		'hollywoods_copyright'      => '',
		'hollywoods_privacy_page'   => 0,
		'hollywoods_terms_page'     => 0,
	);
}

/**
 * Sanitizers.
 *
 * @param string $value Raw value.
 * @return string
 */
function hollywoods_sanitize_phone( $value ) {
	return preg_replace( '/[^0-9+\-().\s]/', '', (string) $value );
}
function hollywoods_sanitize_checkbox_text( $value ) {
	return sanitize_text_field( (string) $value );
}
function hollywoods_sanitize_int( $value ) {
	return absint( $value );
}
function hollywoods_sanitize_html( $value ) {
	return wp_kses(
		(string) $value,
		array(
			'em'     => array(),
			'strong' => array(),
			'span'   => array( 'class' => true ),
			'br'     => array(),
		)
	);
}

/**
 * Registers the Customizer panel, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function hollywoods_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'hollywoods_panel',
		array(
			'title'       => __( 'Hollywood Settings', 'hollywoods-elite' ),
			'description' => __( 'Branding, contact details, homepage hero and footer.', 'hollywoods-elite' ),
			'priority'    => 10,
		)
	);

	$defaults = hollywoods_default_mods();

	$add_setting = function ( $id, $default, $sanitize ) use ( $wp_customize ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'sanitize_callback' => $sanitize,
			)
		);
	};

	/* -------------------------------------------------- Contact -------- */
	$wp_customize->add_section(
		'hollywoods_sec_contact',
		array(
			'title' => __( 'Contact & Concierge', 'hollywoods-elite' ),
			'panel' => 'hollywoods_panel',
		)
	);

	$contact_fields = array(
		'hollywoods_phone'          => array( __( 'Phone (E.164)', 'hollywoods-elite' ), 'hollywoods_sanitize_phone' ),
		'hollywoods_phone_display'  => array( __( 'Phone (display)', 'hollywoods-elite' ), 'hollywoods_sanitize_phone' ),
		'hollywoods_email'          => array( __( 'Public email', 'hollywoods-elite' ), 'sanitize_email' ),
		'hollywoods_notify_email'   => array( __( 'Enquiry notification email (blank = admin email)', 'hollywoods-elite' ), 'sanitize_email' ),
		'hollywoods_hours'          => array( __( 'Service hours', 'hollywoods-elite' ), 'sanitize_text_field' ),
		'hollywoods_response_note'  => array( __( 'Response note', 'hollywoods-elite' ), 'sanitize_text_field' ),
	);
	foreach ( $contact_fields as $id => $field ) {
		$add_setting( $id, $defaults[ $id ], $field[1] );
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'hollywoods_sec_contact',
				'type'    => 'text',
			)
		);
	}

	/* -------------------------------------------------- Social --------- */
	$wp_customize->add_section(
		'hollywoods_sec_social',
		array(
			'title' => __( 'Social Links', 'hollywoods-elite' ),
			'panel' => 'hollywoods_panel',
		)
	);
	foreach ( array( 'instagram', 'x', 'facebook', 'telegram' ) as $network ) {
		$id = 'hollywoods_social_' . $network;
		$add_setting( $id, $defaults[ $id ], 'esc_url_raw' );
		$wp_customize->add_control(
			$id,
			array(
				'label'       => sprintf( __( '%s URL (blank to hide)', 'hollywoods-elite' ), ucfirst( $network ) ),
				'section'     => 'hollywoods_sec_social',
				'type'        => 'url',
				'placeholder' => 'https://',
			)
		);
	}

	/* -------------------------------------------------- Hero ----------- */
	$wp_customize->add_section(
		'hollywoods_sec_hero',
		array(
			'title'       => __( 'Homepage Hero', 'hollywoods-elite' ),
			'panel'       => 'hollywoods_panel',
			'description' => __( 'The cinematic opening section of the homepage.', 'hollywoods-elite' ),
		)
	);

	$hero_fields = array(
		'hollywoods_hero_eyebrow' => array( __( 'Eyebrow', 'hollywoods-elite' ), 'sanitize_text_field', 'text' ),
		'hollywoods_hero_heading' => array( __( 'Heading (use <em> for the gold accent)', 'hollywoods-elite' ), 'hollywoods_sanitize_html', 'textarea' ),
		'hollywoods_hero_text'    => array( __( 'Introduction', 'hollywoods-elite' ), 'sanitize_textarea_field', 'textarea' ),
		'hollywoods_hero_cta'     => array( __( 'CTA label', 'hollywoods-elite' ), 'sanitize_text_field', 'text' ),
		'hollywoods_hero_cta_url' => array( __( 'CTA URL (blank = contact page)', 'hollywoods-elite' ), 'esc_url_raw', 'url' ),
	);
	foreach ( $hero_fields as $id => $field ) {
		$add_setting( $id, $defaults[ $id ], $field[1] );
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field[0],
				'section' => 'hollywoods_sec_hero',
				'type'    => $field[2],
			)
		);
	}

	$add_setting( 'hollywoods_hero_image', $defaults['hollywoods_hero_image'], 'absint' );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'hollywoods_hero_image',
			array(
				'label'     => __( 'Hero image (blank = bundled LA night image)', 'hollywoods-elite' ),
				'section'   => 'hollywoods_sec_hero',
				'mime_type' => 'image',
			)
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		foreach ( array( 'value', 'label' ) as $part ) {
			$id      = "hollywoods_stat{$i}_{$part}";
			$add_setting( $id, $defaults[ $id ], 'value' === $part ? 'sanitize_text_field' : 'sanitize_text_field' );
			$wp_customize->add_control(
				$id,
				array(
					'label'   => sprintf(
						/* translators: 1: stat number, 2: field name */
						__( 'Stat %1$d — %2$s', 'hollywoods-elite' ),
						$i,
						'value' === $part ? __( 'value', 'hollywoods-elite' ) : __( 'label', 'hollywoods-elite' )
					),
					'section' => 'hollywoods_sec_hero',
					'type'    => 'text',
				)
			);
		}
	}

	/* -------------------------------------------------- Directory ------ */
	$wp_customize->add_section(
		'hollywoods_sec_directory',
		array(
			'title' => __( 'Directory Copy', 'hollywoods-elite' ),
			'panel' => 'hollywoods_panel',
		)
	);
	foreach ( array( 'hollywoods_directory_heading', 'hollywoods_featured_heading' ) as $id ) {
		$add_setting( $id, $defaults[ $id ], 'hollywoods_sanitize_html' );
		$wp_customize->add_control(
			$id,
			array(
				'label'   => __( 'Heading (use <em> for the gold accent)', 'hollywoods-elite' ),
				'section' => 'hollywoods_sec_directory',
				'type'    => 'textarea',
			)
		);
	}
	$add_setting( 'hollywoods_directory_intro', $defaults['hollywoods_directory_intro'], 'sanitize_textarea_field' );
	$wp_customize->add_control(
		'hollywoods_directory_intro',
		array(
			'label'   => __( 'Directory introduction', 'hollywoods-elite' ),
			'section' => 'hollywoods_sec_directory',
			'type'    => 'textarea',
		)
	);

	$faq_pages = wp_list_pluck(
		get_pages( array( 'post_status' => 'publish' ) ),
		'post_title',
		'ID'
	);
	$add_setting( 'hollywoods_faq_page', $defaults['hollywoods_faq_page'], 'hollywoods_sanitize_int' );
	$wp_customize->add_control(
		'hollywoods_faq_page',
		array(
			'label'       => __( 'FAQ page (homepage FAQ section)', 'hollywoods-elite' ),
			'section'     => 'hollywoods_sec_directory',
			'type'        => 'select',
			'choices'     => array( 0 => __( '— none —', 'hollywoods-elite' ) ) + $faq_pages,
		)
	);

	/* -------------------------------------------------- Footer --------- */
	$wp_customize->add_section(
		'hollywoods_sec_footer',
		array(
			'title' => __( 'Footer', 'hollywoods-elite' ),
			'panel' => 'hollywoods_panel',
		)
	);
	$add_setting( 'hollywoods_footer_blurb', $defaults['hollywoods_footer_blurb'], 'sanitize_textarea_field' );
	$wp_customize->add_control(
		'hollywoods_footer_blurb',
		array(
			'label'   => __( 'Footer blurb', 'hollywoods-elite' ),
			'section' => 'hollywoods_sec_footer',
			'type'    => 'textarea',
		)
	);
	$add_setting( 'hollywoods_copyright', $defaults['hollywoods_copyright'], 'sanitize_text_field' );
	$wp_customize->add_control(
		'hollywoods_copyright',
		array(
			'label'       => __( 'Copyright line (blank = auto-generated)', 'hollywoods-elite' ),
			'section'     => 'hollywoods_sec_footer',
			'type'        => 'text',
			'description' => __( 'Use %year% as a placeholder for the current year.', 'hollywoods-elite' ),
		)
	);

	$privacy_pages = wp_list_pluck( get_pages( array( 'post_status' => 'publish' ) ), 'post_title', 'ID' );
	foreach ( array(
		'hollywoods_privacy_page' => __( 'Privacy policy page', 'hollywoods-elite' ),
		'hollywoods_terms_page'   => __( 'Terms page', 'hollywoods-elite' ),
	) as $id => $label ) {
		$add_setting( $id, $defaults[ $id ], 'hollywoods_sanitize_int' );
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => 'hollywoods_sec_footer',
				'type'    => 'select',
				'choices' => array( 0 => __( '— none —', 'hollywoods-elite' ) ) + $privacy_pages,
			)
		);
	}
}
add_action( 'customize_register', 'hollywoods_customize_register' );
