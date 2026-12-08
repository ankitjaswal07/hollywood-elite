<?php
/**
 * One-click demo content importer (Appearance → Hollywood Setup).
 *
 * Creates the complete site in a single run:
 * - 10 genuine Los Angeles locations (with intro copy, content, images, FAQ)
 * - 5 profile categories
 * - 12 escort profiles (meta, gallery, locations, categories, images)
 * - 10 pages, each assigned its correct page template
 * - 6 journal articles across 3 categories
 * - Primary + footer navigation menus, assigned to their locations
 * - Reading settings (static front page + posts page), privacy page
 * - Customizer defaults (contact details, hero, footer copy)
 *
 * Safe to run repeatedly: every item is looked up by slug first and existing
 * content is left untouched. Imported items are tagged with the
 * `_hollywoods_demo` meta key so they can be removed in one click.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ==========================================================================
   Admin UI
   ========================================================================== */

add_action(
	'admin_menu',
	function () {
		add_theme_page(
			__( 'Hollywood Setup', 'hollywoods-elite' ),
			__( 'Hollywood Setup', 'hollywoods-elite' ),
			'manage_options',
			'hollywoods-setup',
			'hollywoods_setup_page'
		);
	}
);

/**
 * Setup screen markup.
 */
function hollywoods_setup_page() {
	$imported = isset( $_GET['imported'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$removed  = isset( $_GET['removed'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$counts   = get_option( 'hollywoods_demo_counts', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hollywood Setup', 'hollywoods-elite' ); ?></h1>

		<?php if ( $imported ) : ?>
			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					printf(
						/* translators: 1: locations, 2: profiles, 3: pages, 4: articles */
						esc_html__( 'Demo content imported: %1$d locations, %2$d escorts, %3$d pages, %4$d articles.', 'hollywoods-elite' ),
						isset( $counts['locations'] ) ? (int) $counts['locations'] : 0,
						isset( $counts['profiles'] ) ? (int) $counts['profiles'] : 0,
						isset( $counts['pages'] ) ? (int) $counts['pages'] : 0,
						isset( $counts['posts'] ) ? (int) $counts['posts'] : 0
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( $removed ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Demo content removed. Menus, categories and media were kept.', 'hollywoods-elite' ); ?></p></div>
		<?php endif; ?>

		<p>
			<?php esc_html_e( 'Builds the complete site: 10 Los Angeles locations, 12 sample escorts, all page templates, the journal, navigation menus, reading settings and Customizer defaults. Existing items with the same slug are never overwritten.', 'hollywoods-elite' ); ?>
		</p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="hollywoods_demo_import">
			<?php wp_nonce_field( 'hollywoods_demo_import' ); ?>
			<?php submit_button( __( 'Import demo content', 'hollywoods-elite' ), 'primary', 'submit', true ); ?>
		</form>

		<h2><?php esc_html_e( 'Remove demo content', 'hollywoods-elite' ); ?></h2>
		<p><?php esc_html_e( 'Deletes only the items created by this importer (tagged “demo”). Your own content, menus and media are untouched.', 'hollywoods-elite' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all imported demo content? This cannot be undone.', 'hollywoods-elite' ) ); ?>');">
			<input type="hidden" name="action" value="hollywoods_demo_remove">
			<?php wp_nonce_field( 'hollywoods_demo_remove' ); ?>
			<?php submit_button( __( 'Remove demo content', 'hollywoods-elite' ), 'secondary', 'submit', true ); ?>
		</form>

		<h2><?php esc_html_e( 'After importing', 'hollywoods-elite' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'Settings → Permalinks → Save Changes once (refreshes rewrite rules for /escorts/ and /locations/).', 'hollywoods-elite' ); ?></li>
			<li><?php esc_html_e( 'Appearance → Customize → Hollywood Settings: review phone, email, hero and footer copy.', 'hollywoods-elite' ); ?></li>
			<li><?php esc_html_e( 'Replace the sample escorts and photos with real, consented 18+ content before going live.', 'hollywoods-elite' ); ?></li>
			<li><?php esc_html_e( 'Add only verified testimonials under Testimonials — never fabricated reviews.', 'hollywoods-elite' ); ?></li>
		</ol>
	</div>
	<?php
}

/* ==========================================================================
   Handlers
   ========================================================================== */

add_action( 'admin_post_hollywoods_demo_import', 'hollywoods_run_demo_import' );

/**
 * Runs the import (capability + nonce checked).
 */
function hollywoods_run_demo_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'hollywoods-elite' ) );
	}
	check_admin_referer( 'hollywoods_demo_import' );

	$counts = array(
		'locations' => hollywoods_import_locations(),
		'categories'=> hollywoods_import_categories(),
		'profiles'  => 0,
		'pages'     => 0,
		'posts'     => 0,
	);

	$locations = hollywoods_location_id_map();
	$counts['profiles'] = hollywoods_import_profiles( $locations );
	$counts['pages']    = hollywoods_import_pages();
	$counts['posts']    = hollywoods_import_posts();

	hollywoods_import_menus();
	hollywoods_import_reading_settings();
	hollywoods_import_theme_mods();

	update_option( 'hollywoods_demo_counts', $counts );

	flush_rewrite_rules();

	wp_safe_redirect( add_query_arg( 'imported', '1', admin_url( 'themes.php?page=hollywoods-setup' ) ) );
	exit;
}

add_action( 'admin_post_hollywoods_demo_remove', 'hollywoods_run_demo_remove' );

/**
 * Removes content created by this importer.
 */
function hollywoods_run_demo_remove() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'hollywoods-elite' ) );
	}
	check_admin_referer( 'hollywoods_demo_remove' );

	$ids = get_posts(
		array(
			'post_type'      => array( 'elite_profile', 'elite_location', 'page', 'post' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_hollywoods_demo',
			'meta_value'     => '1',
		)
	);

	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}

	delete_option( 'hollywoods_demo_counts' );

	wp_safe_redirect( add_query_arg( 'removed', '1', admin_url( 'themes.php?page=hollywoods-setup' ) ) );
	exit;
}

/* ==========================================================================
   Shared helpers
   ========================================================================== */

/**
 * Sideloads an image bundled with the theme and caches the attachment ID.
 *
 * @param string $relative Path relative to assets/images.
 * @param string $title    Attachment title.
 * @return int Attachment ID (0 on failure).
 */
function hollywoods_attach_theme_image( $relative, $title ) {
	$source = HOLLYWOODS_DIR . 'assets/images/' . $relative;
	if ( ! is_readable( $source ) ) {
		return 0;
	}

	$map = get_option( 'hollywoods_demo_images', array() );
	if ( isset( $map[ $relative ] ) && 'attachment' === get_post_type( $map[ $relative ] ) ) {
		return (int) $map[ $relative ];
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$tmp = wp_tempnam( basename( $relative ) );
	if ( ! $tmp || ! copy( $source, $tmp ) ) {
		return 0;
	}

	$file_array = array(
		'name'     => basename( $relative ),
		'tmp_name' => $tmp,
	);

	$attachment_id = media_handle_sideload( $file_array, 0, $title );
	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		return 0;
	}

	$map[ $relative ] = (int) $attachment_id;
	update_option( 'hollywoods_demo_images', $map );
	return (int) $attachment_id;
}

/**
 * Inserts a post unless a post with the same slug already exists.
 *
 * @param array $args wp_insert_post arguments.
 * @return int Post ID (0 when skipped/failed).
 */
function hollywoods_insert_post_once( $args ) {
	$existing = get_page_by_path( $args['post_name'], OBJECT, $args['post_type'] );
	if ( $existing ) {
		return (int) $existing->ID;
	}
	$args['meta_input'] = array_merge(
		isset( $args['meta_input'] ) ? $args['meta_input'] : array(),
		array( '_hollywoods_demo' => '1' )
	);
	$id = wp_insert_post( $args, true );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Slug → ID map of all published locations.
 *
 * @return array
 */
function hollywoods_location_id_map() {
	$posts = get_posts(
		array(
			'post_type'      => 'elite_location',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
		)
	);
	$map = array();
	foreach ( $posts as $post ) {
		$map[ $post->post_name ] = (int) $post->ID;
	}
	return $map;
}

/* ==========================================================================
   Locations
   ========================================================================== */

/**
 * Imports the 10 genuine LA service locations.
 *
 * @return int Imported/updated count.
 */
function hollywoods_import_locations() {
	$locations = array(
		array(
			'slug'     => 'beverly-hills',
			'title'    => 'Beverly Hills',
			'region'   => 'Beverly Hills & The Hills',
			'image'    => 'loc-beverly-hills.jpg',
			'excerpt'  => 'Tree-lined avenues, five-star dining and the discreet glamour of the Hills — our most requested neighborhood for evening arrangements.',
			'content'  => "<p>Beverly Hills remains the benchmark for a classic Los Angeles evening. Dinner reservations along Wilshire and Camden, cocktails at a members-only lounge, or a quiet evening at a private residence — companions listed here know the neighborhood inside out.</p>\n<p>Arrangements in the Hills usually start with a public meeting point, so everyone feels comfortable. Tell your concierge the occasion and we will match you with a companion who is at home in exactly this setting.</p>",
			'faq'      => array(
				array( 'q' => 'Which areas of Beverly Hills do you cover?', 'a' => 'All of 90210 and 90212, including the Golden Triangle, Trousdale Estates and the streets north of Sunset. We also arrange meetings at hotels in the area.' ),
				array( 'q' => 'Is a hotel required for meetings here?', 'a' => 'No — dinner reservations, gallery evenings and public meet-ups are all common. Private residences are arranged directly between you and your companion.' ),
			),
		),
		array(
			'slug'     => 'west-hollywood',
			'title'    => 'West Hollywood',
			'region'   => 'West Hollywood',
			'image'    => 'loc-west-hollywood.jpg',
			'excerpt'  => 'Sunset Strip nights, design-district dinners and the liveliest nightlife on the west side.',
			'content'  => "<p>West Hollywood moves quickly and so does this neighborhood page: rooftop bars on the Strip, late-night tables on Santa Monica Boulevard, openings in the design district. Companions who list West Hollywood tend to be outgoing, fashion-forward and comfortable in a crowd.</p>\n<p>Evenings here often run long — plan for a dinner, a show and a nightcap, and let your companion set the pace.</p>",
			'faq'      => array(),
		),
		array(
			'slug'     => 'hollywood',
			'title'    => 'Hollywood',
			'region'   => 'Hollywood & Los Feliz',
			'image'    => 'loc-hollywood.jpg',
			'excerpt'  => 'Premieres, historic theaters and the electric energy of the original film capital.',
			'content'  => "<p>Premiere nights, the Chinese Theatre, a table at a storied Sunset institution — Hollywood is where the city's mythology happens. Our Hollywood-based companions enjoy the spectacle and know how to move through a red carpet crowd gracefully.</p>\n<p>This is also one of the best neighborhoods for a cultural evening: live music, historic bars and late dinners in Los Feliz just north of the hill.</p>",
			'faq'      => array(),
		),
		array(
			'slug'     => 'bel-air',
			'title'    => 'Bel Air',
			'region'   => 'Bel Air & Holmby Hills',
			'image'    => 'loc-bel-air.jpg',
			'excerpt'  => 'Gated estates, canyon roads and the quietest kind of luxury in the city.',
			'content'  => "<p>Bel Air is Los Angeles at its most private: gated drives, estate parties and candlelit dinners that never appear on a public list. Companions comfortable here are polished, well-travelled and equally at ease at a formal gathering or a quiet estate evening.</p>\n<p>Because the neighborhood is residential, most arrangements begin with a meet-up elsewhere in the Westside before moving on.</p>",
			'faq'      => array(),
		),
		array(
			'slug'     => 'santa-monica',
			'title'    => 'Santa Monica',
			'region'   => 'Santa Monica & Venice',
			'image'    => 'loc-santa-monica.jpg',
			'excerpt'  => 'Ocean views, pier sunsets and refined coastal dining on the Westside.',
			'content'  => "<p>Santa Monica offers the easy side of Los Angeles: a walk on the pier at golden hour, dinner on Main Street, then drinks with an ocean breeze. Companions who list Santa Monica love the outdoors and keep their plans relaxed and natural.</p>\n<p>Great for daytime meetings too — brunches, beach walks and gallery visits in nearby Venice.</p>",
			'faq'      => array(
				array( 'q' => 'Can I arrange a daytime meeting in Santa Monica?', 'a' => 'Absolutely. Brunch, beach walks and matinees are common requests — mention your preferred time when you enquire.' ),
				array( 'q' => 'Where do meetings usually start?', 'a' => 'Most companions suggest a public spot on the Third Street Promenade or near the pier for the first hello.' ),
			),
		),
		array(
			'slug'     => 'malibu',
			'title'    => 'Malibu',
			'region'   => 'Malibu Coast',
			'image'    => 'loc-malibu.jpg',
			'excerpt'  => 'Clifftop sunsets, beach-house dinners and the slow luxury of the Pacific Coast Highway.',
			'content'  => "<p>Malibu is the city's escape valve: PCH drives, sushi with a water view, beach picnics at dusk. Arrangements here usually run longer — an afternoon that turns into an evening, or a full weekend plans list built around the coast.</p>\n<p>Plan transport in advance; your concierge can advise on car services that know the coast road well.</p>",
			'faq'      => array(),
		),
		array(
			'slug'     => 'downtown-los-angeles',
			'title'    => 'Downtown Los Angeles',
			'region'   => 'DTLA',
			'image'    => 'loc-downtown-la.jpg',
			'excerpt'  => 'Rooftop bars, the arts district and skyline views from the center of it all.',
			'content'  => "<p>Downtown has become the city's night-time core: cocktails with a skyline view, openings in the Arts District, tasting menus in the Historic Core. Companions listed for DTLA are often art-minded and enjoy a faster, more urban evening.</p>\n<p>Many hotel meetings start here — the concierge team knows which lobbies are calm and which rooftops are worth the elevator ride.</p>",
			'faq'      => array(
				array( 'q' => 'Are there hotels you work with downtown?', 'a' => 'We do not take commissions from hotels, but our concierge will happily suggest lobby bars and public meeting points that our clients enjoy.' ),
			),
		),
		array(
			'slug'     => 'pasadena',
			'title'    => 'Pasadena',
			'region'   => 'Pasadena & The Foothills',
			'image'    => '',
			'excerpt'  => 'Historic architecture, cultural nights and refined dining in the foothills.',
			'content'  => "<p>Pasadena trades beach light for something older: the Norton Simon, the Huntington, dinner under the arcade on Colorado Boulevard. Companions here enjoy a cultured, unhurried evening and are happy to play tourist in their own city.</p>\n<p>A natural choice for theater nights, charity galas and weekend afternoons at the gardens.</p>",
			'faq'      => array(),
		),
		array(
			'slug'     => 'manhattan-beach',
			'title'    => 'Manhattan Beach',
			'region'   => 'South Bay',
			'image'    => 'loc-manhattan-beach.jpg',
			'excerpt'  => 'Sand-level sunsets, seafood tables and the relaxed charm of the South Bay.',
			'content'  => "<p>The South Bay keeps things unpretentious: a pier walk, oysters with a sunset, a bike ride along The Strand. Companions who cover Manhattan Beach bring an easy, athletic energy and are just as happy with a casual plan as a formal one.</p>",
			'faq'      => array(),
		),
		array(
			'slug'     => 'culver-city',
			'title'    => 'Culver City',
			'region'   => 'Culver City & Westside',
			'image'    => 'loc-culver-city.jpg',
			'excerpt'  => 'Studio history, chef-driven restaurants and a creative, walkable downtown.',
			'content'  => "<p>Culver City mixes studio heritage with one of the Westside's best dining strips. Evenings here tend to be about the table: a tasting menu, a wine bar, a conversation that runs late. Companions who list Culver City are often creative professionals themselves.</p>",
			'faq'      => array(),
		),
	);

	$count = 0;
	foreach ( $locations as $index => $location ) {
		$args = array(
			'post_type'    => 'elite_location',
			'post_status'  => 'publish',
			'post_title'   => $location['title'],
			'post_name'    => $location['slug'],
			'post_excerpt' => $location['excerpt'],
			'post_content' => $location['content'],
			'menu_order'   => $index,
		);

		$id = hollywoods_insert_post_once( $args );
		if ( ! $id ) {
			continue;
		}
		$count++;

		// First run extras for newly created posts.
		if ( ! get_post_meta( $id, '_he_region', true ) ) {
			update_post_meta( $id, '_he_region', $location['region'] );
		}
		if ( ! get_post_meta( $id, '_he_faq_items', true ) && ! empty( $location['faq'] ) ) {
			update_post_meta( $id, '_he_faq_items', hollywoods_sanitize_faq_array( $location['faq'] ) );
		}
		if ( ! has_post_thumbnail( $id ) ) {
			$image_id = hollywoods_attach_theme_image( $location['image'], $location['title'] );
			if ( $image_id ) {
				set_post_thumbnail( $id, $image_id );
			}
		}
	}

	return $count;
}

/* ==========================================================================
   Categories
   ========================================================================== */

/**
 * Imports profile categories.
 *
 * @return int Count.
 */
function hollywoods_import_categories() {
	$categories = array(
		'signature'         => array( 'Signature Collection', 'Our most requested companions — proven favourites with the concierge team.' ),
		'new-arrivals'      => array( 'New Arrivals', 'Recently verified profiles, new to the directory this season.' ),
		'travel-companions' => array( 'Travel Companions', 'Experienced travellers available for trips, weekends and destination evenings.' ),
		'gala-events'       => array( 'Gala & Events', 'Companions who shine at premieres, charity balls and formal gatherings.' ),
		'bilingual'         => array( 'Bilingual', 'Fluent in two or more languages — ideal for international guests.' ),
	);

	$count = 0;
	foreach ( $categories as $slug => $data ) {
		if ( term_exists( $slug, 'profile_category' ) ) {
			continue;
		}
		$result = wp_insert_term( $data[0], 'profile_category', array( 'slug' => $slug, 'description' => $data[1] ) );
		if ( ! is_wp_error( $result ) ) {
			$count++;
		}
	}
	return $count;
}

/* ==========================================================================
   Profiles
   ========================================================================== */

/**
 * Imports the 12 sample escort profiles.
 *
 * @param array $locations Slug → location ID map.
 * @return int Count.
 */
function hollywoods_import_profiles( $locations ) {
	$profiles = array(
		array(
			'name'        => 'Valentina',
			'slug'        => 'valentina',
			'age'         => 24,
			'height'      => '5\'7" / 170 cm',
			'eyes'        => 'Brown',
			'hair'        => 'Dark brown',
			'nationality' => 'Italian',
			'languages'   => 'English, French, Italian',
			'rate'        => 900,
			'featured'    => true,
			'image'       => 'profile-01.jpg',
			'locations'   => array( 'beverly-hills' ),
			'category'    => 'signature',
			'excerpt'     => 'A Milanese poise with old-Hollywood warmth — effortless at galas, equally good at a quiet dinner in the Hills.',
			'bio'         => "<p>Valentina grew up between Milan and Lake Como and arrived in Los Angeles five years ago with a philosophy degree and an instinct for good conversation. She is the companion our clients request for formal evenings: she understands a seating plan, a dress code and the art of not dominating a table.</p>\n<p>Off duty she collects mid-century furniture and can talk you through every trattoria worth knowing from the Valley to the coast. Fluent in Italian, French and English.</p>",
		),
		array(
			'name'        => 'Scarlett',
			'slug'        => 'scarlett',
			'age'         => 26,
			'height'      => '5\'6" / 168 cm',
			'eyes'        => 'Green',
			'hair'        => 'Auburn',
			'nationality' => 'American',
			'languages'   => 'English',
			'rate'        => 800,
			'featured'    => true,
			'image'       => 'profile-02.jpg',
			'locations'   => array( 'west-hollywood' ),
			'category'    => 'gala-events',
			'excerpt'     => 'Sunset Strip regular with playful, magnetic energy — rooftop cocktails and late premieres are her natural habitat.',
			'bio'         => "<p>Scarlett is a Los Angeles native who has been on the guest list of every worthwhile rooftop west of La Brea. She is quick, funny and completely unflappable — the companion you want when the evening is improvisational.</p>\n<p>She dances, she knows every opening act at the Troubadour, and she will absolutely beat you at pool. Best paired with a plan that starts early and refuses to end.</p>",
		),
		array(
			'name'        => 'Vivienne',
			'slug'        => 'vivienne',
			'age'         => 25,
			'height'      => '5\'8" / 173 cm',
			'eyes'        => 'Hazel',
			'hair'        => 'Honey blonde',
			'nationality' => 'French',
			'languages'   => 'English, French',
			'rate'        => 850,
			'featured'    => true,
			'image'       => 'profile-03.jpg',
			'locations'   => array( 'downtown-los-angeles' ),
			'category'    => 'signature',
			'excerpt'     => 'Former art student with a gallery-eye and a talent for long conversations over champagne.',
			'bio'         => "<p>Vivienne moved to Los Angeles from Lyon to finish an MFA and never quite left. Her ideal evening starts at a downtown opening, moves to a natural-wine bar in the Arts District and ends wherever the conversation is still going.</p>\n<p>Clients describe her as calm, curious and genuinely interested — the rare companion who remembers what you told her last time.</p>",
		),
		array(
			'name'        => 'Isabella',
			'slug'        => 'isabella',
			'age'         => 23,
			'height'      => '5\'5" / 165 cm',
			'eyes'        => 'Brown',
			'hair'        => 'Black',
			'nationality' => 'Spanish',
			'languages'   => 'English, Spanish',
			'rate'        => 700,
			'featured'    => true,
			'image'       => 'profile-04.jpg',
			'locations'   => array( 'santa-monica' ),
			'category'    => 'new-arrivals',
			'excerpt'     => 'Golden-hour energy and a warm laugh — beachside dinners and pier walks are her idea of perfection.',
			'bio'         => "<p>Isabella joined the directory this season and has already become one of the most requested names in Santa Monica. She grew up in Seville, teaches flamenco on weekends and approaches an evening the way she approaches a dance: relaxed, present, a little playful.</p>\n<p>Perfect for a casual first meeting — sunset walk, oysters, and no awkward silences.</p>",
		),
		array(
			'name'        => 'Alexandra',
			'slug'        => 'alexandra',
			'age'         => 27,
			'height'      => '5\'9" / 175 cm',
			'eyes'        => 'Blue',
			'hair'        => 'Ash blonde',
			'nationality' => 'Russian',
			'languages'   => 'English, Russian, German',
			'rate'        => 950,
			'featured'    => true,
			'image'       => 'profile-05.jpg',
			'locations'   => array( 'bel-air' ),
			'category'    => 'travel-companions',
			'excerpt'     => 'A seasoned traveller with a sharp mind and a striking presence — at home at harbour and yacht evenings.',
			'bio'         => "<p>Alexandra spent a decade in international relations before deciding that dinner parties were more interesting than summits. She speaks three languages, has visited sixty countries and packs carry-on only, always.</p>\n<p>Requested for multi-day arrangements, destination weekends and any event where conversation has to carry its weight.</p>",
		),
		array(
			'name'        => 'Bianca',
			'slug'        => 'bianca',
			'age'         => 24,
			'height'      => '5\'6" / 167 cm',
			'eyes'        => 'Brown',
			'hair'        => 'Dark brown',
			'nationality' => 'Italian',
			'languages'   => 'English, Italian',
			'rate'        => 750,
			'featured'    => false,
			'image'       => 'profile-06.jpg',
			'locations'   => array( 'hollywood' ),
			'category'    => 'bilingual',
			'excerpt'     => 'Classic Italian charm with a modern edge and a passion for food, film and late-night music.',
			'bio'         => "<p>Bianca divides her time between a film-production day job and the kind of evenings that start with a premiere and end at a 24-hour diner. She is charmingly direct, laughs easily and knows the Hollywood Historic District better than most tour guides.</p>\n<p>Ask her about neo-realism; warn her you may lose the argument.</p>",
		),
		array(
			'name'        => 'Celeste',
			'slug'        => 'celeste',
			'age'         => 25,
			'height'      => '5\'7" / 170 cm',
			'eyes'        => 'Blue',
			'hair'        => 'Strawberry blonde',
			'nationality' => 'American',
			'languages'   => 'English, Spanish',
			'rate'        => 850,
			'featured'    => false,
			'image'       => 'profile-07.jpg',
			'locations'   => array( 'malibu' ),
			'category'    => 'signature',
			'excerpt'     => 'Coastal luxury personified — ocean-view dinners and private beach picnics are her signature.',
			'bio'         => "<p>Celeste grew up surfacing in Ventura and never lost the coastline habit. She is happiest with sand underfoot and a slow plan: a drive up PCH, a bottle that breathes, a conversation with no clock.</p>\n<p>Clients who request her for Malibu evenings tend to re-request her for everything else.</p>",
		),
		array(
			'name'        => 'Dominique',
			'slug'        => 'dominique',
			'age'         => 28,
			'height'      => '5\'7" / 169 cm',
			'eyes'        => 'Hazel',
			'hair'        => 'Black',
			'nationality' => 'French',
			'languages'   => 'English, French, Italian',
			'rate'        => 900,
			'featured'    => false,
			'image'       => 'profile-08.jpg',
			'locations'   => array( 'beverly-hills', 'west-hollywood' ),
			'category'    => 'gala-events',
			'excerpt'     => 'Composed and self-assured — a natural companion for business dinners and high-profile events.',
			'bio'         => "<p>Dominique ran luxury client relations for a Paris maison before transferring to Los Angeles. She is the companion clients call when the evening has stakeholders: a board dinner, a charity auction, an opening where names are being noticed.</p>\n<p>Poise first, warmth immediately after.</p>",
		),
	);

	$count = 0;
	foreach ( $profiles as $profile ) {
		$args = array(
			'post_type'    => 'elite_profile',
			'post_status'  => 'publish',
			'post_title'   => $profile['name'],
			'post_name'    => $profile['slug'],
			'post_excerpt' => $profile['excerpt'],
			'post_content' => $profile['bio'],
		);

		$id = hollywoods_insert_post_once( $args );
		if ( ! $id ) {
			continue;
		}
		$count++;

		// Meta (only fill what is not already set — never overwrite edits).
		$meta_map = array(
			'_he_age'         => $profile['age'],
			'_he_height'      => $profile['height'],
			'_he_eyes'        => $profile['eyes'],
			'_he_hair'        => $profile['hair'],
			'_he_nationality' => $profile['nationality'],
			'_he_languages'   => $profile['languages'],
			'_he_rate'        => $profile['rate'],
			'_he_featured'    => $profile['featured'] ? '1' : '0',
		);
		foreach ( $meta_map as $key => $value ) {
			if ( '' === (string) get_post_meta( $id, $key, true ) ) {
				update_post_meta( $id, $key, $value );
			}
		}

		// Locations.
		if ( empty( hollywoods_profile_location_ids( $id ) ) && ! empty( $profile['locations'] ) ) {
			$location_ids = array();
			foreach ( $profile['locations'] as $loc_slug ) {
				if ( isset( $locations[ $loc_slug ] ) ) {
					$location_ids[] = $locations[ $loc_slug ];
				}
			}
			update_post_meta( $id, '_he_location_ids', array() );
			hollywoods_sync_profile_locations( $id, $location_ids );
		}

		// Category.
		if ( ! has_term( '', 'profile_category', $id ) && ! empty( $profile['category'] ) ) {
			wp_set_object_terms( $id, $profile['category'], 'profile_category' );
		}

		// Featured image + gallery (portrait plus two other images).
		if ( ! has_post_thumbnail( $id ) ) {
			$image_id = hollywoods_attach_theme_image( $profile['image'], $profile['name'] );
			if ( $image_id ) {
				set_post_thumbnail( $id, $image_id );
			}
		}
		if ( empty( hollywoods_gallery_ids( $id ) ) ) {
			$gallery    = array();
			$portrait   = hollywoods_attach_theme_image( $profile['image'], $profile['name'] );
			$loc_images = array(
				'beverly-hills'           => 'loc-beverly-hills.jpg',
				'west-hollywood'          => 'loc-west-hollywood.jpg',
				'hollywood'               => 'loc-hollywood.jpg',
				'bel-air'                 => 'loc-bel-air.jpg',
				'santa-monica'            => 'loc-santa-monica.jpg',
				'malibu'                  => 'loc-malibu.jpg',
				'downtown-los-angeles'    => 'loc-downtown-la.jpg',
				'pasadena'                => 'loc-pasadena.jpg',
				'manhattan-beach'         => 'loc-manhattan-beach.jpg',
				'culver-city'             => 'loc-culver-city.jpg',
			);
			if ( $portrait ) {
				$gallery[] = $portrait;
			}
			$first_loc = isset( $profile['locations'][0] ) ? $profile['locations'][0] : '';
			if ( $first_loc && isset( $loc_images[ $first_loc ] ) ) {
				$loc_image_id = hollywoods_attach_theme_image( $loc_images[ $first_loc ], __( 'Gallery', 'hollywoods-elite' ) );
				if ( $loc_image_id ) {
					$gallery[] = $loc_image_id;
				}
			}
			$city_image_id = hollywoods_attach_theme_image( 'hero-la-night.jpg', __( 'Los Angeles at night', 'hollywoods-elite' ) );
			if ( $city_image_id ) {
				$gallery[] = $city_image_id;
			}
			update_post_meta( $id, '_he_gallery', array_values( array_unique( $gallery ) ) );
		}
	}

	return $count;
}

/* ==========================================================================
   Pages
   ========================================================================== */

/**
 * Imports all pages with their templates.
 *
 * @return int Count.
 */
function hollywoods_import_pages() {
	$pages = array(
		array(
			'title'    => 'Home',
			'slug'     => 'home',
			'template' => 'page-templates/template-home.php',
			'excerpt'  => 'Los Angeles\'s most discreet luxury companion directory. Verified independent escorts across the city\'s best neighborhoods.',
			'content'  => '',
		),
		array(
			'title'    => 'About Us',
			'slug'     => 'about',
			'template' => 'page-templates/template-about.php',
			'image'    => 'hero-la-night.jpg',
			'excerpt'  => 'The story behind Hollywood\'s Elite Escorts — a small concierge team, a carefully curated roster and one obsession: discretion.',
			'content'  => "<p>Hollywood's Elite Escorts began as a referral circle between friends — a handful of genuinely elegant people who enjoyed good company and a well-planned evening. Word travelled the way it does in Los Angeles: quietly, and to the right ears.</p>\n<h2>What we believe</h2>\n<p>We believe an evening out should feel effortless. That means honest profiles, verified details, replies that arrive when we say they will, and introductions made with taste rather than volume. We are not a marketplace; we are a short list we are proud to put our name behind.</p>\n<h2>How we curate</h2>\n<p>Every companion on this directory is interviewed in person, references are checked, and photos are confirmed as genuine and current. Profiles that stop meeting our standards come down — reputation is the only asset a referral service truly owns.</p>\n<h2>Discretion, by design</h2>\n<p>We do not sell data, run public accounts of our clients, or keep elaborate records. Enquiries are handled by a three-person concierge team over encrypted channels, and what you tell us stays between us.</p>\n<p>Ready to begin? <a href=\"{{contact}}\">Speak to the concierge</a> — we reply within thirty minutes during service hours.</p>",
		),
		array(
			'title'    => 'Services',
			'slug'     => 'services',
			'template' => 'page-templates/template-services.php',
			'image'    => 'loc-west-hollywood.jpg',
			'excerpt'  => 'Dinner companionship, galas, travel weekends and private evenings — what we arrange and how it works.',
			'content'  => "<p>Every arrangement is bespoke, but these are the evenings our clients ask for most. Rates vary by companion and duration; your concierge will confirm everything in writing before anything is booked.</p>\n<h2>Dinner &amp; Cocktails</h2>\n<p>The classic: a reservation at the restaurant you have been meaning to try, excellent conversation across the table, and nowhere else you need to be. Two to three hours is the usual format.</p>\n<h2>Galas, Premieres &amp; Red Carpets</h2>\n<p>Formal events with a companion who understands the dress code, the seating plan and when to talk and when to listen. Advance notice helps — these evenings are planned, not improvised.</p>\n<h2>Travel &amp; Weekends</h2>\n<p>Multi-day arrangements for destination weekends, business trips and celebrations. Travel companions set their own terms; the concierge handles logistics so neither of you has to.</p>\n<h2>Private Evenings</h2>\n<p>Dinner at home, a private box at the theatre, a quiet night with a view. Share the occasion and we will match the companion to the mood.</p>\n<h2>What is always included</h2>\n<ul><li>Verified, current profiles — what you see is who you meet</li><li>Clear rates confirmed before booking, no surprises</li><li>Complete confidentiality on both sides</li><li>A concierge available throughout your arrangement</li></ul>",
		),
		array(
			'title'    => 'Contact',
			'slug'     => 'contact',
			'template' => 'page-templates/template-contact.php',
			'excerpt'  => 'Send a private enquiry — the concierge replies within thirty minutes during service hours.',
			'content'  => "<p>Tell us the date, the neighborhood and anything that matters — occasion, duration, preferences. The more context you give us, the better the match. We reply to every serious enquiry within thirty minutes during service hours.</p>\n<p>Prefer the phone? Call the concierge line at the top of the page.</p>",
		),
		array(
			'title'    => 'Frequently Asked Questions',
			'slug'     => 'faq',
			'template' => 'page-templates/template-faq.php',
			'excerpt'  => 'Booking, verification, rates, privacy and everything else clients ask before their first arrangement.',
			'content'  => "<p>The questions we hear most often, answered honestly. If yours is not here, ask the concierge directly — no question is too small.</p>",
			'faq'      => array(
				array( 'q' => 'How do I book an evening?', 'a' => 'Send an enquiry through the contact form or call the concierge line. Share the date, neighborhood and the kind of evening you have in mind; we reply with availability, rates and next steps — usually within thirty minutes.' ),
				array( 'q' => 'Are the profiles genuine?', 'a' => 'Yes. Every profile is interviewed in person, photos are confirmed current, and details are verified before publication. If a profile stops meeting our standards, it comes down.' ),
				array( 'q' => 'How do rates work?', 'a' => 'Each companion sets her own rate, shown as a starting figure on her profile. The final figure depends on duration, travel and occasion, and is confirmed in writing before anything is booked — no surprises.' ),
				array( 'q' => 'What is your cancellation policy?', 'a' => 'Plans change. Cancellations more than twenty-four hours ahead are free; inside twenty-four hours a partial fee may apply as confirmed at booking. Repeated no-shows end the arrangement politely.' ),
				array( 'q' => 'How private is this?', 'a' => 'Completely. We do not sell data, publish client information or keep elaborate records. Enquiries are handled by a small concierge team over encrypted channels.' ),
				array( 'q' => 'Do you travel to hotels or other cities?', 'a' => 'Hotel meetings across Los Angeles are routine, and many companions accept travel arrangements with notice. Destination trips are arranged case by case — mention your plans in the enquiry.' ),
				array( 'q' => 'Which areas do you cover?', 'a' => 'The greater Los Angeles area — Beverly Hills, West Hollywood, Hollywood, Bel Air, Santa Monica, Malibu, Downtown, Pasadena, the South Bay and Culver City, with other neighborhoods on request.' ),
				array( 'q' => 'Is there an age requirement?', 'a' => 'Strictly eighteen or over, on both sides. We verify age for every companion and expect the same of every client.' ),
				array( 'q' => 'How do I pay?', 'a' => 'Payment is arranged directly with your companion at the meeting — her terms are confirmed when you book. The concierge can advise on etiquette but never handles funds.' ),
				array( 'q' => 'Can I request same-day availability?', 'a' => 'Often, yes — send an enquiry and we will check the roster in real time. Popular companions and evenings fill quickly, so earlier notice always helps.' ),
			),
		),
		array(
			'title'    => 'Journal',
			'slug'     => 'journal',
			'template' => '',
			'excerpt'  => 'Notes on discretion, etiquette and neighborhoods — the Hollywood\'s Elite Escorts journal.',
			'content'  => '',
		),
		array(
			'title'    => 'Privacy Policy',
			'slug'     => 'privacy-policy',
			'template' => '',
			'excerpt'  => 'How we handle the information you share with Hollywood\'s Elite Escorts.',
			'content'  => "<p>Last updated: December 2026. This policy explains what information Hollywood's Elite Escorts collects, why, and the choices you have. Replace this draft with wording reviewed by your legal counsel before launch.</p>\n<h2>Information we collect</h2>\n<p>We collect only what you choose to send us: the name, email address, phone number and message you include in an enquiry, plus standard anonymous server logs used for security.</p>\n<h2>How we use it</h2>\n<p>Your details are used solely to answer your enquiry and arrange the evening you requested. We do not sell, rent or publish personal information, and we do not use your enquiry for marketing without explicit consent.</p>\n<h2>Retention</h2>\n<p>Enquiry records are deleted when they are no longer needed to complete or support your arrangement, and at latest within twelve months.</p>\n<h2>Your rights</h2>\n<p>You may request access to, correction of, or deletion of your information at any time by contacting us through the contact page.</p>\n<h2>Cookies</h2>\n<p>This site uses only the cookies WordPress requires to function. No advertising or cross-site tracking cookies are set by the theme.</p>",
		),
		array(
			'title'    => 'Terms & Conditions',
			'slug'     => 'terms',
			'template' => '',
			'excerpt'  => 'The terms of using this website and arranging services through our concierge.',
			'content'  => "<p>This draft outlines the terms of use for hollywoodseliteescorts.com. Have your legal counsel review it before launch; nothing here replaces professional advice.</p>\n<h2>Eligibility</h2>\n<p>This website and our concierge service are strictly for adults aged 18 or over. By enquiring you confirm you meet this requirement.</p>\n<h2>Independent companions</h2>\n<p>Every companion on this directory is an independent adult who sets her own terms, availability and pricing. Hollywood's Elite Escorts introduces clients and companions; no employment, agency or joint-service relationship is created by using this site.</p>\n<h2>Lawful use</h2>\n<p>The service arranges lawful social companionship between consenting adults. Any request that would involve coercion, exploitation, or activity unlawful in the jurisdiction of the arrangement will be refused.</p>\n<h2>Website use</h2>\n<p>Content, photography and design belong to the site or its licensors and may not be republished without permission. Profiles must not be scraped, harvested or used to build competing databases.</p>\n<h2>Liability</h2>\n<p>Details are verified at publication; availability and arrangements are ultimately agreed directly between client and companion. To the extent permitted by law, the site is not liable for arrangements made between independent parties.</p>",
		),
		array(
			'title'    => 'Accessibility Statement',
			'slug'     => 'accessibility',
			'template' => '',
			'excerpt'  => 'Our commitment to a website that works for everyone, including keyboard and screen-reader users.',
			'content'  => "<p>Hollywood's Elite Escorts is built to meet WCAG 2.2 Level AA wherever practical, and we treat accessibility as an ongoing practice rather than a one-time checklist.</p>\n<h2>What we build in</h2>\n<ul><li>Semantic landmarks, headings and server-rendered content</li><li>Full keyboard operability with visible focus indicators</li><li>Accessible labels and error messages on every form</li><li>Respect for reduced-motion preferences</li><li>Colour contrast checked against WCAG thresholds</li></ul>\n<h2>Known limitations</h2>\n<p>Third-party content embedded by administrators (videos, maps) may not fully conform. Profile photography carries descriptive alternative text where it conveys information; purely decorative images use empty alt attributes.</p>\n<h2>Feedback</h2>\n<p>If any part of this site creates a barrier for you, tell us through the contact page and we will fix it as a priority.</p>",
		),
		array(
			'title'    => 'Cookie Information',
			'slug'     => 'cookies',
			'template' => '',
			'excerpt'  => 'The tiny amount of cookie data this site uses, and what it is for.',
			'content'  => "<p>We keep cookies to the minimum WordPress itself needs to function — session and login cookies for administrators, and comment convenience cookies if enabled. No advertising, fingerprinting or cross-site tracking cookies are set by this theme.</p>\n<h2>Managing cookies</h2>\n<p>You can delete or block cookies through your browser settings at any time; the public pages of this site remain fully usable either way.</p>\n<h2>Changes</h2>\n<p>If we ever add a tool that sets additional cookies (for example an optional analytics plugin), this page will be updated before it goes live.</p>",
		),
	);

	$count = 0;
	foreach ( $pages as $page ) {
		$content = str_replace( '{{contact}}', esc_url( home_url( '/contact/' ) ), $page['content'] );

		$id = hollywoods_insert_post_once(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page['title'],
				'post_name'    => $page['slug'],
				'post_excerpt' => $page['excerpt'],
				'post_content' => $content,
			)
		);
		if ( ! $id ) {
			continue;
		}
		$count++;

		if ( ! empty( $page['template'] ) && ! get_page_template_slug( $id ) ) {
			update_post_meta( $id, '_wp_page_template', $page['template'] );
		}
		if ( ! empty( $page['image'] ) && ! has_post_thumbnail( $id ) ) {
			$image_id = hollywoods_attach_theme_image( $page['image'], $page['title'] );
			if ( $image_id ) {
				set_post_thumbnail( $id, $image_id );
			}
		}
		if ( ! empty( $page['faq'] ) && ! get_post_meta( $id, '_he_faq_items', true ) ) {
			update_post_meta( $id, '_he_faq_items', hollywoods_sanitize_faq_array( $page['faq'] ) );
		}
	}

	return $count;
}

/* ==========================================================================
   Journal articles
   ========================================================================== */

/**
 * Imports journal categories and articles.
 *
 * @return int Article count.
 */
function hollywoods_import_posts() {
	$categories = array(
		'guides'       => 'Guides',
		'neighborhoods'=> 'Neighborhoods',
		'etiquette'    => 'Etiquette',
	);
	foreach ( $categories as $slug => $name ) {
		if ( ! term_exists( $slug, 'category' ) ) {
			wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
		}
	}

	$posts = array(
		array(
			'title'    => 'The Art of the LA Dinner Date',
			'slug'     => 'art-of-the-la-dinner-date',
			'category' => 'guides',
			'image'    => 'loc-beverly-hills.jpg',
			'excerpt'  => 'Reservations, rhythm and reading the table — how to plan a dinner evening that actually flows.',
			'content'  => "<p>A great dinner date in Los Angeles is a logistics problem wearing a beautiful dress. The reservation matters, but the rhythm matters more: arriving together, ordering without hovering, and knowing when the evening wants to move on.</p>\n<h2>Pick a room that can hold a conversation</h2>\n<p>Acoustics decide more evenings than menus. Ask for a banquette, avoid the pass, and choose a table you would still enjoy if the food were merely good — because on a first evening, the company is the point.</p>\n<h2>Let the concierge know the shape</h2>\n<p>Two hours, three courses, somewhere in the Hills — tell us and we will match a companion who thrives in exactly that format. Some shine at tasting menus; others would rather be at a dim corner table talking for four hours.</p>\n<h2>End on a high note</h2>\n<p>Leave before it dips. A nightcap elsewhere, a walk under the palms, an easy goodnight — the evening should end while it is still the best part of both your weeks.</p>",
		),
		array(
			'title'    => 'Neighborhood Guide: An Evening in Beverly Hills',
			'slug'     => 'evening-in-beverly-hills',
			'category' => 'neighborhoods',
			'image'    => 'editorial-la-palms.jpg',
			'excerpt'  => 'From the Golden Triangle to a quiet drive through the canyons — a concierge-built itinerary.',
			'content'  => "<p>Beverly Hills rewards a plan with just enough structure. Here is the itinerary our concierge team builds most often.</p>\n<h2>7:00 — Meet on Camden</h2>\n<p>A public first hello keeps everyone comfortable. Golden-hour light, short walk, easy conversation before the evening commits.</p>\n<h2>8:00 — Dinner in the Golden Triangle</h2>\n<p>Book the table in advance — the good rooms fill by Wednesday. Ask your companion for input; most have a favourite two blocks from wherever you are standing.</p>\n<h2>10:00 — A drink with a view</h2>\n<p>Members-only lounges are possible with notice; rooftop hotel bars are not. Either way, this is the part of the evening people remember.</p>\n<h2>Late — The canyons</h2>\n<p>A slow drive up into the hills, city lights below, no agenda. End whenever the evening says so.</p>",
		),
		array(
			'title'    => 'Etiquette: How to Book Like a Gentleman',
			'slug'     => 'how-to-book-like-a-gentleman',
			'category' => 'etiquette',
			'image'    => 'loc-west-hollywood.jpg',
			'excerpt'  => 'Clear requests, honest details and a little patience — the unwritten rules of a good arrangement.',
			'content'  => "<p>Good etiquette is not about impressing anyone; it is about making the evening easy for the person you are meeting. A few principles cover most situations.</p>\n<h2>Be specific in the first message</h2>\n<p>Date, duration, neighborhood, occasion. Specificity reads as respect — it tells us you have actually thought about the evening.</p>\n<h2>Confirm, then honour the plan</h2>\n<p>Everything agreed in writing is what happens. If plans change, say so early; twenty-four hours' notice is the difference between an inconvenience and a wasted evening.</p>\n<h2>Discretion is reciprocal</h2>\n<p>What happens between you stays between you. Our companions hold the same line for you — that is the whole arrangement.</p>\n<h2>Gratitude goes a long way</h2>\n<p>A thank-you message the next morning costs nothing and is remembered. The clients our companions enjoy most are simply kind.</p>",
		),
		array(
			'title'    => 'Weekend Plans: Malibu from Sunrise to Supper',
			'slug'     => 'malibu-weekend-plans',
			'category' => 'neighborhoods',
			'image'    => 'loc-malibu.jpg',
			'excerpt'  => 'A slow coastal day with nowhere to be — the concierge itinerary for a Malibu afternoon.',
			'content'  => "<p>Malibu is best experienced at the speed of the coast road: slowly, with the windows down and no second booking.</p>\n<h2>Midday — The drive</h2>\n<p>Start at Latigo and let PCH do the work. Coffee in Trancas, a stop at a beach access you would never find alone.</p>\n<h2>Afternoon — Salt air</h2>\n<p>A picnic from a market in the morning, a stretch of sand that is public without feeling public, and the particular Los Angeles luxury of doing nothing efficiently.</p>\n<h2>Evening — Dinner with water in sight</h2>\n<p>Sunset bookings matter here; ask the concierge to time it. Afterward, the drive back with the marine layer rolling in is part of the evening.</p>",
		),
		array(
			'title'    => 'Your First Arrangement: What to Expect',
			'slug'     => 'your-first-arrangement',
			'category' => 'guides',
			'image'    => 'loc-santa-monica.jpg',
			'excerpt'  => 'From first message to goodnight — a plain-language walkthrough for first-time clients.',
			'content'  => "<p>First times are simpler than people imagine. Here is exactly what happens, step by step.</p>\n<h2>1. You send an enquiry</h2>\n<p>A few sentences: when, where, what kind of evening. We reply with availability and clear rates — usually inside thirty minutes.</p>\n<h2>2. You choose and confirm</h2>\n<p>Pick the companion whose profile feels right. Everything — time, place, duration, terms — is confirmed in writing before you meet.</p>\n<h2>3. You meet in public first</h2>\n<p>Every first meeting starts somewhere comfortable: a hotel lobby bar, a restaurant entrance. No surprises is the rule on both sides.</p>\n<h2>4. The evening runs at your pace</h2>\n<p>Dinner, an event, conversation — whatever the plan was. If something is not working, say so; good companions adjust.</p>\n<h2>5. Afterwards</h2>\n<p>A confirmation message, feedback if you wish to share it, and the option to request the same companion next time.</p>",
		),
		array(
			'title'    => 'Galas and Premieres: Dressing for the Season',
			'slug'     => 'dressing-for-the-season',
			'category' => 'etiquette',
			'image'    => 'loc-downtown-la.jpg',
			'excerpt'  => 'Black tie, creative black tie, and the LA variation nobody explains — a short field guide.',
			'content'  => "<p>Los Angeles formalwear has its own grammar. A short guide, learned the hard way by our concierge team.</p>\n<h2>Black tie, properly</h2>\n<p>Suit or tuxedo, dark, clean lines, shoes that have been polished this decade. The city notices understatement more than flash.</p>\n<h2>Creative black tie</h2>\n<p>The LA wildcard: one interesting choice is enough. A statement accessory, an unexpected fabric, a colour that is not black — singular, not simultaneous.</p>\n<h2>Premieres and after-parties</h2>\n<p>Dress for two rooms. The carpet is photographed; the after-party is not, and comfort wins there every time.</p>\n<h2>When in doubt</h2>\n<p>Ask your companion — most have walked this carpet before and will happily save you from the one mistake everyone remembers.</p>",
		),
	);

	$count = 0;
	foreach ( $posts as $post ) {
		$id = hollywoods_insert_post_once(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $post['title'],
				'post_name'    => $post['slug'],
				'post_excerpt' => $post['excerpt'],
				'post_content' => $post['content'],
				'post_category' => array( $post['category'] ),
			)
		);
		if ( ! $id ) {
			continue;
		}
		$count++;

		if ( ! has_post_thumbnail( $id ) ) {
			$image_id = hollywoods_attach_theme_image( $post['image'], $post['title'] );
			if ( $image_id ) {
				set_post_thumbnail( $id, $image_id );
			}
		}
	}

	return $count;
}

/* ==========================================================================
   Menus, reading settings, theme mods
   ========================================================================== */

/**
 * Creates and assigns the primary and footer menus.
 */
function hollywoods_import_menus() {
	$pages = array();
	foreach ( get_pages( array( 'post_status' => 'publish' ) ) as $page ) {
		$pages[ $page->post_name ] = (int) $page->ID;
	}

	$menus = array(
		'Primary Menu' => array(
			'location' => 'primary',
			'items'    => array(
				array( 'label' => 'Home', 'type' => 'custom', 'url' => home_url( '/' ) ),
				array( 'label' => 'Escorts', 'type' => 'custom', 'url' => get_post_type_archive_link( 'elite_profile' ) ),
				array( 'label' => 'Neighborhoods', 'type' => 'custom', 'url' => get_post_type_archive_link( 'elite_location' ) ),
				array( 'label' => 'Services', 'type' => 'page', 'slug' => 'services' ),
				array( 'label' => 'About', 'type' => 'page', 'slug' => 'about' ),
				array( 'label' => 'Journal', 'type' => 'page', 'slug' => 'journal' ),
				array( 'label' => 'FAQ', 'type' => 'page', 'slug' => 'faq' ),
				array( 'label' => 'Contact', 'type' => 'page', 'slug' => 'contact' ),
			),
		),
		'Footer Menu'  => array(
			'location' => 'footer',
			'items'    => array(
				array( 'label' => 'About', 'type' => 'page', 'slug' => 'about' ),
				array( 'label' => 'Services', 'type' => 'page', 'slug' => 'services' ),
				array( 'label' => 'Journal', 'type' => 'page', 'slug' => 'journal' ),
				array( 'label' => 'FAQ', 'type' => 'page', 'slug' => 'faq' ),
				array( 'label' => 'Contact', 'type' => 'page', 'slug' => 'contact' ),
			),
		),
	);

	$locations = array();
	foreach ( $menus as $menu_name => $config ) {
		$menu = wp_get_nav_menu_object( $menu_name );
		$menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu( $menu_name );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			continue;
		}

		if ( ! wp_get_nav_menu_items( $menu_id ) ) {
			$position = 1;
			foreach ( $config['items'] as $item ) {
				if ( 'page' === $item['type'] ) {
					if ( empty( $pages[ $item['slug'] ] ) ) {
						continue;
					}
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-object-id' => $pages[ $item['slug'] ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
							'menu-item-title'     => $item['label'],
							'menu-item-position'  => $position++,
						)
					);
				} else {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => $item['label'],
							'menu-item-url'       => $item['url'],
							'menu-item-type'      => 'custom',
							'menu-item-status'    => 'publish',
							'menu-item-position'  => $position++,
						)
					);
				}
			}
		}

		$locations[ $config['location'] ] = $menu_id;
	}

	$assigned          = get_theme_mod( 'nav_menu_locations', array() );
	$assigned          = array_merge( $assigned, $locations );
	set_theme_mod( 'nav_menu_locations', $assigned );
}

/**
 * Sets front page, posts page and privacy page.
 */
function hollywoods_import_reading_settings() {
	$front = get_page_by_path( 'home', OBJECT, 'page' );
	if ( $front ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $front->ID );
	}

	$blog = get_page_by_path( 'journal', OBJECT, 'page' );
	if ( $blog ) {
		update_option( 'page_for_posts', (int) $blog->ID );
	}

	$privacy = get_page_by_path( 'privacy-policy', OBJECT, 'page' );
	if ( $privacy ) {
		update_option( 'wp_page_for_privacy_policy', (int) $privacy->ID );
	}
}

/**
 * Writes Customizer defaults (contact details, hero, footer, page links).
 */
function hollywoods_import_theme_mods() {
	$defaults = hollywoods_default_mods();
	foreach ( $defaults as $key => $value ) {
		if ( null === get_theme_mod( $key, null ) ) {
			set_theme_mod( $key, $value );
		}
	}

	$faq     = get_page_by_path( 'faq', OBJECT, 'page' );
	$privacy = get_page_by_path( 'privacy-policy', OBJECT, 'page' );
	$terms   = get_page_by_path( 'terms', OBJECT, 'page' );

	if ( $faq && ! get_theme_mod( 'hollywoods_faq_page' ) ) {
		set_theme_mod( 'hollywoods_faq_page', (int) $faq->ID );
	}
	if ( $privacy && ! get_theme_mod( 'hollywoods_privacy_page' ) ) {
		set_theme_mod( 'hollywoods_privacy_page', (int) $privacy->ID );
	}
	if ( $terms && ! get_theme_mod( 'hollywoods_terms_page' ) ) {
		set_theme_mod( 'hollywoods_terms_page', (int) $terms->ID );
	}
}
