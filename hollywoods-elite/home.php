<?php
/**
 * Blog posts index (Settings → Reading → "Posts page" or the latest posts
 * front page).
 *
 * @package HollywoodsElite
 */

get_header();
?>
<div class="he-container">
	<header class="he-archive-head he-archive-head--blog">
		<p class="he-kicker"><?php esc_html_e( 'The Journal', 'hollywoods-elite' ); ?></p>
		<?php
		if ( is_home() && get_option( 'page_for_posts' ) ) {
			the_title( '<h1 class="he-archive-title">', '</h1>' );
		} else {
			echo '<h1 class="he-archive-title">' . esc_html__( 'Journal', 'hollywoods-elite' ) . '</h1>';
		}
		?>
		<p class="he-archive-desc"><?php esc_html_e( 'Notes on discretion, etiquette, neighborhoods and the art of a well-spent evening in Los Angeles.', 'hollywoods-elite' ); ?></p>

		<?php
		$he_categories = get_categories(
			array(
				'orderby'  => 'count',
				'order'    => 'DESC',
				'number'   => 8,
				'exclude'  => array( (int) get_option( 'default_category' ) ),
			)
		);
		if ( ! empty( $he_categories ) ) :
			?>
			<nav class="he-chip-row" aria-label="<?php esc_attr_e( 'Article categories', 'hollywoods-elite' ); ?>">
				<ul>
					<?php foreach ( $he_categories as $he_category ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $he_category ) ); ?>"><?php echo esc_html( $he_category->name ); ?> <span class="he-chip-count"><?php echo (int) $he_category->count; ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="he-grid he-grid--articles">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content-article-card' );
			endwhile;
			?>
		</div>
		<?php get_template_part( 'template-parts/pagination' ); ?>
	<?php else : ?>
		<p class="he-empty"><?php esc_html_e( 'No articles published yet — check back soon.', 'hollywoods-elite' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
