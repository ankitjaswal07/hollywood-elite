<?php
/**
 * Default page template.
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );

	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'he-article he-article--page' ); ?>>
		<header class="he-article-header he-container he-container--narrow">
			<?php the_title( '<h1 class="he-article-title">', '</h1>' ); ?>
		</header>

		<div class="he-article-content he-container he-container--narrow">
			<?php get_template_part( 'template-parts/content-page' ); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
