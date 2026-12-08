<?php
/**
 * Template Name: Locations Directory
 *
 * Embeds the neighborhoods grid on any page. The canonical archive lives at
 * /locations/ — avoid publishing both to prevent duplicate content.
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );

	$he_locations = new WP_Query(
		array(
			'post_type'      => 'elite_location',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'paged'          => max( 1, (int) get_query_var( 'paged' ) ),
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	?>
	<div class="he-container">
		<header class="he-archive-head">
			<p class="he-kicker"><?php esc_html_e( 'Around Los Angeles', 'hollywoods-elite' ); ?></p>
			<?php the_title( '<h1 class="he-archive-title">', '</h1>' ); ?>
			<?php if ( has_excerpt() ) : ?>
				<p class="he-archive-desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( get_the_content() ) : ?>
			<div class="he-article-content he-container--narrow">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>

		<?php if ( $he_locations->have_posts() ) : ?>
			<div class="he-grid he-grid--locations">
				<?php
				while ( $he_locations->have_posts() ) :
					$he_locations->the_post();
					get_template_part( 'template-parts/content-location-card' );
				endwhile;
				?>
			</div>
			<?php
			get_template_part(
				'template-parts/pagination',
				null,
				array(
					'total'   => (int) $he_locations->max_num_pages,
					'current' => max( 1, (int) get_query_var( 'paged' ) ),
				)
			);
			wp_reset_postdata();
			?>
		<?php else : ?>
			<div class="he-empty">
				<p><?php esc_html_e( 'No neighborhoods published yet — add them under Locations → Add New.', 'hollywoods-elite' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
