<?php
/**
 * Locations archive — the neighborhoods index at /locations/.
 *
 * @package HollywoodsElite
 */

get_header();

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
		<h1 class="he-archive-title"><?php echo wp_kses_post( __( 'Neighborhoods <em>We Serve</em>', 'hollywoods-elite' ) ); ?></h1>
		<p class="he-archive-desc"><?php esc_html_e( 'Each neighborhood has its own page with local context and the companions currently available there. Genuine service areas only — no filler cities.', 'hollywoods-elite' ); ?></p>
	</header>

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
		if ( $he_locations->max_num_pages > 1 ) {
			echo '<nav class="he-pagination" aria-label="' . esc_attr__( 'Locations pagination', 'hollywoods-elite' ) . '">';
			echo wp_kses_post(
				paginate_links(
					array(
						'total'     => (int) $he_locations->max_num_pages,
						'current'   => max( 1, (int) get_query_var( 'paged' ) ),
						'prev_text' => __( '&laquo; Previous', 'hollywoods-elite' ),
						'next_text' => __( 'Next &raquo;', 'hollywoods-elite' ),
					)
				)
			);
			echo '</nav>';
		}
		wp_reset_postdata();
		?>
	<?php else : ?>
		<div class="he-empty">
			<p><?php esc_html_e( 'No neighborhoods have been published yet. Add locations in the dashboard under Locations → Add New.', 'hollywoods-elite' ); ?></p>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
