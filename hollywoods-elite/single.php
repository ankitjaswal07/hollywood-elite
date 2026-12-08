<?php
/**
 * Single blog post.
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );

	$he_categories = get_the_category();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'he-article he-article--post' ); ?>>
		<header class="he-article-header he-container he-container--narrow">
			<?php if ( ! empty( $he_categories ) ) : ?>
				<p class="he-article-kicker">
					<a href="<?php echo esc_url( get_category_link( $he_categories[0] ) ); ?>"><?php echo esc_html( $he_categories[0]->name ); ?></a>
				</p>
			<?php endif; ?>
			<?php the_title( '<h1 class="he-article-title">', '</h1>' ); ?>
			<p class="he-article-meta">
				<span class="he-article-author"><?php echo esc_html( get_the_author() ); ?></span>
				<span aria-hidden="true">·</span>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span aria-hidden="true">·</span>
				<span><?php echo esc_html( (string) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ); ?> <?php esc_html_e( 'min read', 'hollywoods-elite' ); ?></span>
			</p>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="he-article-media he-container">
				<?php hollywoods_img( get_the_ID(), 'he-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1300px) 100vw, 1200px' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="he-article-content he-container he-container--narrow">
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<nav class="he-pagelinks">' . esc_html__( 'Pages:', 'hollywoods-elite' ),
					'after'  => '</nav>',
				)
			);
			?>
		</div>

		<footer class="he-article-footer he-container he-container--narrow">
			<?php if ( ! empty( $he_categories ) ) : ?>
				<div class="he-tag-row">
					<?php foreach ( $he_categories as $he_category ) : ?>
						<a class="he-chip" href="<?php echo esc_url( get_category_link( $he_category ) ); ?>"><?php echo esc_html( $he_category->name ); ?></a>
					<?php endforeach; ?>
					<?php the_tags( '<span class="he-chip-row-inline">', '</span><span class="he-chip-row-inline">', '</span>' ); ?>
				</div>
			<?php endif; ?>
		</footer>
	</article>

	<?php
	$he_related = hollywoods_related_posts( get_the_ID(), 3 );
	if ( ! empty( $he_related ) ) :
		?>
		<aside class="he-section he-section--alt" aria-labelledby="he-related-title">
			<div class="he-container">
				<header class="he-section-head he-section-head--center">
					<p class="he-kicker"><?php esc_html_e( 'Keep reading', 'hollywoods-elite' ); ?></p>
					<h2 id="he-related-title" class="he-section-title"><?php echo wp_kses_post( __( 'Related <em>Articles</em>', 'hollywoods-elite' ) ); ?></h2>
				</header>
				<div class="he-grid he-grid--articles">
					<?php foreach ( $he_related as $he_related_post ) : ?>
						<?php
						$he_related_backup = $GLOBALS['post'];
						$GLOBALS['post']    = $he_related_post;
						setup_postdata( $he_related_post );
						get_template_part( 'template-parts/content-article-card' );
						$GLOBALS['post'] = $he_related_backup;
						wp_reset_postdata();
						?>
					<?php endforeach; ?>
				</div>
			</div>
		</aside>
	<?php endif; ?>

	<nav class="he-post-nav he-container he-container--narrow" aria-label="<?php esc_attr_e( 'Post navigation', 'hollywoods-elite' ); ?>">
		<div class="he-post-nav-inner">
			<div class="he-post-nav-prev"><?php previous_post_link( '%link', '&laquo; %title' ); ?></div>
			<div class="he-post-nav-next"><?php next_post_link( '%link', '%title &raquo;' ); ?></div>
		</div>
	</nav>

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;

get_footer();
