<?php
/**
 * Term archive for profile_category (e.g. /collection/signature/).
 *
 * @package HollywoodsElite
 */

get_header(); ?>

<main id="he-main" class="he-main" role="main">

	<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

	<header class="he-archive-header">
		<div class="he-container">
			<?php the_archive_title( '<h1 class="he-archive-title">', '</h1>' ); ?>
			<?php
			$he_term_desc = term_description();
			if ( ! empty( $he_term_desc ) ) :
				?>
				<div class="he-archive-description"><?php echo wp_kses_post( $he_term_desc ); ?></div>
			<?php endif; ?>
		</div>
	</header>

	<?php
	$he_term     = get_queried_object();
	$he_term_id  = $he_term ? (int) $he_term->term_id : 0;
	$he_paged    = max( 1, get_query_var( 'paged' ) );
	$he_per_page = 12;

	$he_query = new WP_Query(
		array(
			'post_type'      => 'elite_profile',
			'post_status'    => 'publish',
			'posts_per_page' => $he_per_page,
			'paged'          => $he_paged,
			'tax_query'      => array(
				array(
					'taxonomy' => 'profile_category',
					'field'    => 'term_id',
					'terms'    => $he_term_id,
				),
			),
			'meta_key'  => '_he_featured',
			'orderby'   => array(
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
			),
			'order'     => 'DESC',
		)
	);
	?>

	<section class="he-section" aria-labelledby="he-term-profiles-title">
		<div class="he-container">
			<h2 id="he-term-profiles-title" class="he-screen-reader-text">
				<?php esc_html_e( 'Profiles', 'hollywoods-elite' ); ?>
			</h2>

			<?php
			if ( $he_query->have_posts() ) :
				?>
				<div class="he-grid he-grid--cards">
					<?php
					while ( $he_query->have_posts() ) :
						$he_query->the_post();
						get_template_part( 'template-parts/content-profile-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<?php
				get_template_part(
					'template-parts/pagination',
					null,
					array(
						'total'   => $he_query->max_num_pages,
						'current' => $he_paged,
					)
				);
				?>
			<?php else : ?>
				<div class="he-empty">
					<p><?php esc_html_e( 'No profiles are assigned to this collection yet.', 'hollywoods-elite' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php
get_footer();
