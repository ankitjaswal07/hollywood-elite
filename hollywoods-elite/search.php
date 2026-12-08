<?php
/**
 * Search results (noindexed by core; results stay server-rendered and
 * crawlable).
 *
 * @package HollywoodsElite
 */

get_header();

$he_search_query = get_search_query();
?>
<div class="he-container he-container--narrow">
	<header class="he-archive-head">
		<p class="he-kicker"><?php esc_html_e( 'Search', 'hollywoods-elite' ); ?></p>
		<h1 class="he-archive-title">
			<?php
			printf(
				/* translators: %s: search terms */
				esc_html__( 'Results for “%s”', 'hollywoods-elite' ),
				esc_html( $he_search_query )
			);
			?>
		</h1>
		<p class="he-archive-desc">
			<?php
			printf(
				/* translators: %d: number of results */
				esc_html( _n( '%d result found.', '%d results found.', (int) $wp_query->found_posts, 'hollywoods-elite' ) ),
				(int) $wp_query->found_posts
			);
			?>
		</p>
		<?php get_search_form(); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<ul class="he-results">
			<?php
			while ( have_posts() ) :
				the_post();
				$he_result_type = get_post_type_object( get_post_type() );
				?>
				<li class="he-result">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="he-result-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php hollywoods_img( get_the_ID(), 'thumbnail', array( 'size' => 'thumbnail' ) ); ?>
						</a>
					<?php endif; ?>
					<div class="he-result-body">
						<p class="he-result-type">
							<?php echo esc_html( $he_result_type ? $he_result_type->labels->singular_name : __( 'Result', 'hollywoods-elite' ) ); ?>
						</p>
						<?php the_title( sprintf( '<h2 class="he-result-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
						<p class="he-result-excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 28, '…' ) ); ?></p>
						<a class="he-result-link" href="<?php the_permalink(); ?>">
							<?php
							printf(
								/* translators: %s: result title */
								esc_html__( 'View %s', 'hollywoods-elite' ),
								esc_html( get_the_title() )
							);
							?>
						</a>
					</div>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php get_template_part( 'template-parts/pagination' ); ?>
	<?php else : ?>
		<div class="he-empty">
			<p><?php esc_html_e( 'Nothing matched your search. Try a different keyword, or browse the directory directly.', 'hollywoods-elite' ); ?></p>
			<p>
				<a class="he-btn he-btn--gold" href="<?php echo esc_url( get_post_type_archive_link( 'elite_profile' ) ); ?>"><?php esc_html_e( 'Browse escorts', 'hollywoods-elite' ); ?></a>
				<a class="he-btn he-btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'elite_location' ) ); ?>"><?php esc_html_e( 'Neighborhoods', 'hollywoods-elite' ); ?></a>
			</p>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
