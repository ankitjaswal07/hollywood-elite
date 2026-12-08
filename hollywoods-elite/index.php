<?php
/**
 * Fallback template (template hierarchy catch-all).
 *
 * @package HollywoodsElite
 */

get_header();
?>
<div class="he-container">
	<header class="he-archive-head">
		<?php if ( is_archive() ) : ?>
			<?php the_archive_title( '<h1 class="he-archive-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="he-archive-desc">', '</div>' ); ?>
		<?php else : ?>
			<h1 class="he-archive-title"><?php esc_html_e( 'Latest', 'hollywoods-elite' ); ?></h1>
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
		<p class="he-empty"><?php esc_html_e( 'Nothing found here yet.', 'hollywoods-elite' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
